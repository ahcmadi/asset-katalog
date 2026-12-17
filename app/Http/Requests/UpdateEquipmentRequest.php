<?php

namespace App\Http\Requests;

use App\Models\Equipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => is_string($this->code) ? trim($this->code) : $this->code,
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
        ]);
    }

    public function rules(): array
    {
        $equipment = $this->route('equipment');

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('equipments', 'code')->ignore($equipment),
            ],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'status' => ['required', 'string', Rule::in(Equipment::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode peralatan wajib diisi.',
            'code.string' => 'Kode peralatan harus berupa teks.',
            'code.max' => 'Kode peralatan maksimal 50 karakter.',
            'code.unique' => 'Kode peralatan sudah digunakan oleh peralatan lain.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'name.string' => 'Nama peralatan harus berupa teks.',
            'name.max' => 'Nama peralatan maksimal 150 karakter.',
            'category_id.required' => 'Kategori peralatan wajib dipilih.',
            'category_id.integer' => 'Kategori peralatan tidak valid.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'status.required' => 'Status peralatan wajib dipilih.',
            'status.in' => 'Status peralatan harus aktif atau nonaktif.',
        ];
    }
}
