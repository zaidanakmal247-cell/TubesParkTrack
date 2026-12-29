<?php

namespace Modules\SensorParkir\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class SensorSignalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_sensor' => ['required', 'string', 'max:50'],
            'kendaraan_terdeteksi' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_sensor.required' => 'Field kode_sensor wajib dikirim.',
            'kendaraan_terdeteksi.required' => 'Field kendaraan_terdeteksi wajib dikirim.',
            'kendaraan_terdeteksi.boolean' => 'Field kendaraan_terdeteksi harus bernilai true atau false.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'sukses' => false,
                'pesan' => 'Payload sinyal sensor tidak valid.',
                'errors' => $validator->errors(),
            ], 422),
        );
    }
}
