<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterCustomerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->isMethod('PUT') ? $this->route('masterCustomer') : null;

        return [
            'KodeCustomer'   => 'required|string|max:20|unique:master_customers,KodeCustomer,' . $id,
            'NamaCustomer'   => 'required|string|max:255',
            'NoTelp'         => 'required|string|max:20',
            'NoPolisi'       => 'required|string|max:20',
            'TipeKendaraan'  => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'KodeCustomer.required' => 'Kode Customer wajib diisi.',
            'KodeCustomer.unique'   => 'Kode Customer sudah ada.',
            'NamaCustomer.required' => 'Nama Customer wajib diisi.',
            'NoTelp.required'       => 'No Telp wajib diisi.',
            'NoPolisi.required'     => 'No Polisi wajib diisi.',
        ];
    }
}
