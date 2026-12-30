<?php

namespace Modules\KelolaDenda\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JenisPelanggaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPetugas() ?? false;
    }

    public function rules(): array
    {
        $jenisPelanggaran = $this->route('jenisPelanggaran');

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jenis_pelanggaran', 'nama')->ignore($jenisPelanggaran?->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'nominal_denda' => ['required', 'integer', 'min:1', 'max:9007199254740991'],
            'status_aktif' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama jenis pelanggaran wajib diisi.',
            'nama.unique' => 'Nama jenis pelanggaran sudah terdaftar.',
            'nominal_denda.required' => 'Nominal denda wajib diisi.',
            'nominal_denda.integer' => 'Nominal denda harus berupa bilangan bulat.',
            'nominal_denda.min' => 'Nominal denda minimal Rp 1.',
            'status_aktif.required' => 'Status jenis pelanggaran wajib dipilih.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama' => trim((string) $this->input('nama')),
            'deskripsi' => $this->filled('deskripsi')
                ? trim((string) $this->input('deskripsi'))
                : null,
        ]);
    }
}
