<?php

namespace Modules\SlotParkir\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SlotParkirRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPetugas() ?? false;
    }

    public function rules(): array
    {
        $slot = $this->route('slotParkir');
        $sensorId = $slot?->sensor?->id;

        return [
            'kode_slot' => [
                'required',
                'string',
                'max:20',
                Rule::unique('slot_parkir', 'kode_slot')->ignore($slot?->id),
            ],
            'kode_sensor' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('sensor_parkir', 'kode_sensor')->ignore($sensorId),
            ],
            'tipe_slot' => ['required', Rule::in(['Reguler', 'VIP'])],
            'lantai' => ['required', 'string', 'max:30'],
            'lokasi_zona' => ['required', 'string', 'max:60'],
            'tarif_per_jam' => ['required', 'integer', 'min:1000', 'max:100000'],
            'status_slot' => ['required', Rule::in(['Tersedia', 'Terisi', 'Direservasi'])],
            'perlu_cek_sensor' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_slot.required' => 'Kode slot wajib diisi.',
            'kode_slot.unique' => 'Kode slot ini sudah terdaftar.',
            'kode_sensor.unique' => 'Kode sensor ini sudah dipakai slot lain.',
            'tipe_slot.required' => 'Tipe slot wajib dipilih.',
            'tipe_slot.in' => 'Tipe slot harus Reguler atau VIP.',
            'lantai.required' => 'Lantai wajib dipilih.',
            'lokasi_zona.required' => 'Lokasi zona wajib diisi.',
            'tarif_per_jam.required' => 'Tarif per jam wajib diisi.',
            'tarif_per_jam.integer' => 'Tarif per jam harus berupa angka bulat.',
            'tarif_per_jam.min' => 'Tarif per jam minimal Rp 1.000.',
            'status_slot.required' => 'Status slot wajib dipilih.',
            'status_slot.in' => 'Status slot tidak valid.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'kode_slot' => strtoupper(trim((string) $this->input('kode_slot'))),
            'kode_sensor' => $this->filled('kode_sensor')
                ? strtoupper(trim((string) $this->input('kode_sensor')))
                : null,
            'perlu_cek_sensor' => $this->boolean('perlu_cek_sensor'),
        ]);
    }
}
