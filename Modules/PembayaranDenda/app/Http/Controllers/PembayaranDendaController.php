<?php

namespace Modules\PembayaranDenda\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Modules\CekDenda\Models\Denda;
use Modules\PembayaranDenda\Models\PembayaranDenda;

class PembayaranDendaController extends Controller
{
    public function show(Request $request, Denda $denda): Response
    {
        $denda = $this->dendaMilikPengendara($request, $denda);
        $pembayaran = $denda->pembayaran()
            ->where('user_id', $request->user()->id)
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(fn (PembayaranDenda $transaksi) => [
                'kode_transaksi' => $transaksi->kode_transaksi,
                'jumlah' => $transaksi->jumlah,
                'status' => $transaksi->status,
                'metode_pembayaran' => $transaksi->metode_pembayaran,
                'waktu_dibayar' => $transaksi->waktu_dibayar?->format('d M Y H:i'),
                'dibuat_pada' => $transaksi->created_at?->format('d M Y H:i'),
            ])
            ->values();

        $buktiLunas = $pembayaran->firstWhere('status', PembayaranDenda::STATUS_BERHASIL);

        return Inertia::render('PembayaranDenda::Show', [
            'denda' => [
                'id' => $denda->id,
                'nama_pelanggaran' => $denda->nama_pelanggaran,
                'keterangan' => $denda->keterangan,
                'nominal' => $denda->nominal,
                'status_pembayaran' => $denda->status_pembayaran,
                'waktu_dikeluarkan' => $denda->waktu_dikeluarkan?->format('d M Y H:i'),
                'jatuh_tempo' => $denda->jatuh_tempo?->format('d M Y H:i'),
                'kode_tiket' => $denda->tiketParkir?->kode_tiket,
            ],
            'pembayaran' => $pembayaran,
            'buktiLunas' => $buktiLunas,
            'simulasiAktif' => app()->environment('local', 'testing'),
        ]);
    }

    public function bayar(Request $request, Denda $denda): RedirectResponse
    {
        abort_unless(app()->environment('local', 'testing'), 403, 'Simulasi pembayaran hanya tersedia di lingkungan lokal.');

        $data = $request->validate([
            'hasil_simulasi' => ['required', Rule::in([
                PembayaranDenda::STATUS_BERHASIL,
                PembayaranDenda::STATUS_GAGAL,
            ])],
        ]);

        $hasil = DB::transaction(function () use ($request, $denda, $data) {
            $denda = Denda::whereKey($denda->id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($denda->status_pembayaran !== Denda::STATUS_BELUM_LUNAS) {
                throw ValidationException::withMessages([
                    'denda' => 'Tagihan ini sudah lunas atau tidak dapat dibayar.',
                ]);
            }

            $waktuTransaksi = now();
            $berhasil = $data['hasil_simulasi'] === PembayaranDenda::STATUS_BERHASIL;
            $kodeTransaksi = 'TRX-DENDA-'.Str::upper(Str::random(12));

            $denda->pembayaran()->create([
                'user_id' => $request->user()->id,
                'kode_transaksi' => $kodeTransaksi,
                'jumlah' => $denda->nominal,
                'metode_pembayaran' => 'Simulasi Lokal',
                'status' => $berhasil
                    ? PembayaranDenda::STATUS_BERHASIL
                    : PembayaranDenda::STATUS_GAGAL,
                'waktu_dibayar' => $berhasil ? $waktuTransaksi : null,
            ]);

            if ($berhasil) {
                $denda->update([
                    'status_pembayaran' => Denda::STATUS_LUNAS,
                    'waktu_dibayar' => $waktuTransaksi,
                ]);
            }

            return [
                'berhasil' => $berhasil,
                'denda_id' => $denda->id,
                'kode_transaksi' => $kodeTransaksi,
            ];
        });

        if ($hasil['berhasil']) {
            return redirect()
                ->route('pembayaran-denda.show', $hasil['denda_id'])
                ->with('success', "Denda berhasil dilunasi. Bukti transaksi: {$hasil['kode_transaksi']}.");
        }

        return redirect()
            ->route('pembayaran-denda.show', $hasil['denda_id'])
            ->with('error', "Simulasi pembayaran gagal ({$hasil['kode_transaksi']}). Status denda tetap belum lunas.");
    }

    private function dendaMilikPengendara(Request $request, Denda $denda): Denda
    {
        return Denda::with(['jenisPelanggaran', 'tiketParkir'])
            ->where('user_id', $request->user()->id)
            ->whereKey($denda->id)
            ->firstOrFail();
    }
}
