<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMasterPartRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->isMethod('PUT') ? $this->route('masterPart') : null;

        return [
            'PartNumber' => 'required|string|max:30|unique:master_parts,PartNumber,' . $id . ',PartNumber',
            'NamaPart'   => 'required|string|max:255',
            'Harga'      => 'required|integer|min:0',
            'QtyStock'   => 'required|integer|min:0',
            'QtyRFS'     => 'required|integer|min:0',
            'QtyBook'    => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'PartNumber.required' => 'Part Number wajib diisi.',
            'PartNumber.unique'   => 'Part Number sudah ada.',
            'NamaPart.required'   => 'Nama Part wajib diisi.',
            'Harga.required'      => 'Harga wajib diisi.',
            'QtyStock.required'   => 'Qty Stock wajib diisi.',
            'QtyRFS.required'     => 'Qty RFS wajib diisi.',
            'QtyBook.required'    => 'Qty Book wajib diisi.',
        ];
    }
}
