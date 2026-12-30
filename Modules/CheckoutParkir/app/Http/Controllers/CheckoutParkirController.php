<?php

namespace Modules\CheckoutParkir\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Modules\CheckoutParkir\Models\PembayaranParkir;
use Modules\CheckoutParkir\Models\TiketParkir;

class CheckoutParkirController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();
        $kodeTiket = trim((string) $request->query('kode_tiket', ''));

        $tiketAktif = TiketParkir::with('slotParkir')
            ->where('user_id', $user->id)
            ->aktif()
            ->belumLunas()
            ->orderByDesc('waktu_masuk')
            ->get()
            ->map(fn (TiketParkir $tiket) => $this->formatTiket($tiket))
            ->all();

        $tiketTerpilih = null;
        $pembayaranTerakhir = null;
        $pesanTiket = null;

        if ($kodeTiket !== '') {
            $tiket = TiketParkir::with('slotParkir')
                ->where('user_id', $user->id)
                ->whereRaw('LOWER(kode_tiket) = ?', [mb_strtolower($kodeTiket)])
                ->first();

            if ($tiket === null) {
                $pesanTiket = 'Tiket tidak ditemukan pada akun Anda. Periksa kembali kode tiket.';
            } else {
                $tiketTerpilih = $this->formatTiket($tiket);
                $pembayaran = $tiket->pembayaran()->latest('id')->first();
                $pembayaranTerakhir = $pembayaran ? [
                    'kode_transaksi' => $pembayaran->kode_transaksi,
                    'jumlah' => $pembayaran->jumlah,
                    'status' => $pembayaran->status,
                    'waktu_dibayar' => $pembayaran->waktu_dibayar?->format('d M Y H:i'),
                ] : null;
            }
        }

        return Inertia::render('CheckoutParkir::Index', [
            'tiketAktif' => $tiketAktif,
            'tiketTerpilih' => $tiketTerpilih,
            'kodeTiketDicari' => $kodeTiket,
            'pesanTiket' => $pesanTiket,
            'pembayaranTerakhir' => $pembayaranTerakhir,
            'simulasiAktif' => app()->environment('local', 'testing'),
        ]);
    }

    public function bayar(Request $request, TiketParkir $tiketParkir): RedirectResponse
    {
        abort_unless(app()->environment('local', 'testing'), 403, 'Simulasi pembayaran hanya tersedia di lingkungan lokal.');

        $data = $request->validate([
            'hasil_simulasi' => ['required', Rule::in([
                PembayaranParkir::STATUS_BERHASIL,
                PembayaranParkir::STATUS_GAGAL,
            ])],
        ]);

        $hasil = DB::transaction(function () use ($request, $tiketParkir, $data) {
            $tiket = TiketParkir::with('slotParkir.sensor')
                ->whereKey($tiketParkir->id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($tiket->status !== TiketParkir::STATUS_AKTIF
                || $tiket->status_pembayaran !== TiketParkir::PEMBAYARAN_BELUM_LUNAS) {
                throw ValidationException::withMessages([
                    'tiket' => 'Tiket ini tidak lagi dapat dibayar.',
                ]);
            }

            $waktuTransaksi = now();
            $jumlah = $tiket->hitungBiaya($waktuTransaksi);
            $berhasil = $data['hasil_simulasi'] === PembayaranParkir::STATUS_BERHASIL;
            $kodeTransaksi = 'TRX-PARKIR-'.Str::upper(Str::random(12));

            $tiket->pembayaran()->create([
                'kode_transaksi' => $kodeTransaksi,
                'user_id' => $request->user()->id,
                'jumlah' => $jumlah,
                'metode_pembayaran' => 'Simulasi Lokal',
                'status' => $berhasil
                    ? PembayaranParkir::STATUS_BERHASIL
                    : PembayaranParkir::STATUS_GAGAL,
                'waktu_dibayar' => $berhasil ? $waktuTransaksi : null,
            ]);

            $tiket->update(['total_biaya' => $jumlah]);

            if ($berhasil) {
                $tiket->update([
                    'status' => TiketParkir::STATUS_SELESAI,
                    'status_pembayaran' => TiketParkir::PEMBAYARAN_LUNAS,
                    'waktu_keluar' => $waktuTransaksi,
                ]);

                if ($slot = $tiket->slotParkir) {
                    $slot->update(['status_slot' => 'Tersedia']);
                    $slot->sensor?->update([
                        'status_deteksi' => false,
                        'waktu_update' => $waktuTransaksi,
                    ]);
                }
            }

            return [
                'berhasil' => $berhasil,
                'kode_tiket' => $tiket->kode_tiket,
                'kode_transaksi' => $kodeTransaksi,
                'kode_slot' => $tiket->slotParkir?->kode_slot,
            ];
        });

        if ($hasil['berhasil']) {
            $pesan = "Pembayaran berhasil. Tiket {$hasil['kode_tiket']} lunas.";
            if ($hasil['kode_slot'] !== null) {
                $pesan .= " Slot {$hasil['kode_slot']} kembali tersedia.";
            }
            $pesan .= " Bukti transaksi: {$hasil['kode_transaksi']}.";

            return redirect()
                ->route('checkout-parkir.index', ['kode_tiket' => $hasil['kode_tiket']])
                ->with('success', $pesan);
        }

        return redirect()
            ->route('checkout-parkir.index', ['kode_tiket' => $hasil['kode_tiket']])
            ->with('error', "Simulasi pembayaran gagal ({$hasil['kode_transaksi']}). Tiket belum lunas dan slot tetap terisi.");
    }

    private function formatTiket(TiketParkir $tiket): array
    {
        $dapatDibayar = $tiket->status === TiketParkir::STATUS_AKTIF
            && $tiket->status_pembayaran === TiketParkir::PEMBAYARAN_BELUM_LUNAS;

        return [
            'id' => $tiket->id,
            'kode_tiket' => $tiket->kode_tiket,
            'plat_kendaraan' => $tiket->plat_kendaraan,
            'waktu_masuk' => $tiket->waktu_masuk->format('d M Y H:i'),
            'waktu_keluar' => $tiket->waktu_keluar?->format('d M Y H:i'),
            'tarif_per_jam' => $tiket->tarif_per_jam,
            'total_biaya' => $dapatDibayar ? $tiket->hitungBiaya() : $tiket->total_biaya,
            'status' => $tiket->status,
            'status_pembayaran' => $tiket->status_pembayaran,
            'dapat_dibayar' => $dapatDibayar,
            'slot' => $tiket->slotParkir ? [
                'kode_slot' => $tiket->slotParkir->kode_slot,
                'lokasi_zona' => $tiket->slotParkir->lokasi_zona,
            ] : null,
        ];
    }
}
