<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterJasaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->isMethod('PUT') ? $this->route('masterJasa') : null;

        return [
            'IDJob'       => 'required|string|max:20|unique:master_jasas,IDJob,' . $id . ',IDJob',
            'KodeMotor'   => 'required|string|max:20',
            'Keterangan'  => 'required|string|max:255',
            'Harga'       => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'IDJob.required'       => 'ID Job wajib diisi.',
            'IDJob.unique'         => 'ID Job sudah ada.',
            'KodeMotor.required'   => 'Kode Motor wajib diisi.',
            'Keterangan.required'  => 'Keterangan wajib diisi.',
            'Harga.required'       => 'Harga wajib diisi.',
            'Harga.integer'        => 'Harga harus berupa angka.',
            'Harga.min'            => 'Harga minimal 0.',
        ];
    }
}
