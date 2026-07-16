<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterMekanikRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->isMethod('PUT') ? $this->route('masterMekanik') : null;

        return [
            'KodeMekanik'  => 'required|string|max:20|unique:master_mekaniks,KodeMekanik,' . $id,
            'NamaMekanik'  => 'required|string|max:255',
            'NoTelp'       => 'required|string|max:20',
            'Spesialisasi' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'KodeMekanik.required' => 'Kode Mekanik wajib diisi.',
            'KodeMekanik.unique'   => 'Kode Mekanik sudah ada.',
            'NamaMekanik.required' => 'Nama Mekanik wajib diisi.',
            'NoTelp.required'      => 'No Telp wajib diisi.',
        ];
    }
}
