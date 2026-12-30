<?php

namespace Modules\KelolaDenda\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\KelolaDenda\Http\Requests\JenisPelanggaranRequest;
use Modules\KelolaDenda\Models\JenisPelanggaran;

class JenisPelanggaranController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->trim()->toString();
        $query = JenisPelanggaran::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            }))
            ->when($status === 'aktif', fn ($query) => $query->where('status_aktif', true))
            ->when($status === 'nonaktif', fn ($query) => $query->where('status_aktif', false));

        $jenisPelanggaran = (clone $query)
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (JenisPelanggaran $jenis) => [
                'id' => $jenis->id,
                'nama' => $jenis->nama,
                'deskripsi' => $jenis->deskripsi,
                'nominal_denda' => $jenis->nominal_denda,
                'status_aktif' => $jenis->status_aktif,
                'dibuat_pada' => $jenis->created_at?->format('d M Y'),
            ]);

        return Inertia::render('KelolaDenda::Index', [
            'jenisPelanggaran' => $jenisPelanggaran,
            'filters' => ['search' => $search, 'status' => $status],
            'summary' => [
                'total' => JenisPelanggaran::count(),
                'aktif' => JenisPelanggaran::aktif()->count(),
                'nonaktif' => JenisPelanggaran::where('status_aktif', false)->count(),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('KelolaDenda::Form', [
            'jenisPelanggaran' => null,
        ]);
    }

    public function store(JenisPelanggaranRequest $request): RedirectResponse
    {
        JenisPelanggaran::create([
            ...$request->validated(),
            'dibuat_oleh_id' => $request->user()->id,
        ]);

        return redirect()
            ->route('kelola-denda.index')
            ->with('success', 'Jenis pelanggaran berhasil ditambahkan.');
    }

    public function edit(JenisPelanggaran $jenisPelanggaran): Response
    {
        return Inertia::render('KelolaDenda::Form', [
            'jenisPelanggaran' => [
                'id' => $jenisPelanggaran->id,
                'nama' => $jenisPelanggaran->nama,
                'deskripsi' => $jenisPelanggaran->deskripsi,
                'nominal_denda' => $jenisPelanggaran->nominal_denda,
                'status_aktif' => $jenisPelanggaran->status_aktif,
            ],
        ]);
    }

    public function update(
        JenisPelanggaranRequest $request,
        JenisPelanggaran $jenisPelanggaran
    ): RedirectResponse {
        $jenisPelanggaran->update($request->validated());

        return redirect()
            ->route('kelola-denda.index')
            ->with('success', "Jenis pelanggaran {$jenisPelanggaran->nama} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, JenisPelanggaran $jenisPelanggaran): RedirectResponse
    {
        $validated = $request->validate([
            'status_aktif' => ['required', 'boolean'],
        ]);

        $jenisPelanggaran->update($validated);

        $pesan = $jenisPelanggaran->status_aktif
            ? 'Jenis pelanggaran diaktifkan.'
            : 'Jenis pelanggaran dinonaktifkan.';

        return back()->with('success', $pesan);
    }
}
