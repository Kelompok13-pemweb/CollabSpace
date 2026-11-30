<?php

namespace App\Http\Requests;

use App\Rules\MaxPlainTextLength;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrganizationProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('ormawa') ?? false;
    }

    public function rules(): array
    {
        return [
            // Identitas dasar diperlukan agar admin dapat mengenali organisasi.
            'legal_name' => ['required', 'string', 'max:255'],
            'organization_type' => ['required', 'string', 'max:100'],
            'campus_unit' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'max:100'],
            // Data pendukung boleh kosong, tetapi tetap dibatasi panjangnya.
            'supporting_data' => ['nullable', 'string', 'max:15000', new MaxPlainTextLength(5000, 'Data pendukung')],
        ];
    }

    public function messages(): array
    {
        return [
            'legal_name.required' => 'Nama legal organisasi wajib diisi.',
            'organization_type.required' => 'Jenis organisasi wajib dipilih.',
            'campus_unit.required' => 'Unit kampus wajib diisi.',
            'contact.required' => 'Informasi kontak wajib diisi.',
        ];
    }
}
