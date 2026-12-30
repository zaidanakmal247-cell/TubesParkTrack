<?php

namespace Modules\CekDenda\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\CekDenda\Models\Denda;

class CekDendaController extends Controller
{
    public function index(Request $request): Response
    {
        $dendaPengendara = Denda::untukPengendara($request->user()->id);

        $ringkasan = [
            'total' => (clone $dendaPengendara)->count(),
            'belum_lunas' => (clone $dendaPengendara)->belumLunas()->count(),
            'lunas' => (clone $dendaPengendara)
                ->where('status_pembayaran', Denda::STATUS_LUNAS)
                ->count(),
            'nominal_belum_lunas' => (clone $dendaPengendara)
                ->belumLunas()
                ->sum('nominal'),
        ];

        $dendas = (clone $dendaPengendara)
            ->with(['jenisPelanggaran', 'tiketParkir'])
            ->orderByDesc('waktu_dikeluarkan')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Denda $denda) => [
                'id' => $denda->id,
                'nama_pelanggaran' => $denda->nama_pelanggaran,
                'keterangan' => $denda->keterangan,
                'nominal' => $denda->nominal,
                'status_pembayaran' => $denda->status_pembayaran,
                'waktu_dikeluarkan' => $denda->waktu_dikeluarkan?->format('d M Y H:i'),
                'jatuh_tempo' => $denda->jatuh_tempo?->format('d M Y H:i'),
                'waktu_dibayar' => $denda->waktu_dibayar?->format('d M Y H:i'),
                'kode_tiket' => $denda->tiketParkir?->kode_tiket,
                'jenis_pelanggaran' => $denda->jenisPelanggaran?->nama,
            ]);

        return Inertia::render('CekDenda::Index', [
            'dendas' => $dendas,
            'ringkasan' => $ringkasan,
        ]);
    }
}
