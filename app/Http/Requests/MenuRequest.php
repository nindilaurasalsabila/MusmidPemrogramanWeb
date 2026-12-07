<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $imageRule = $this->isMethod('post')
            ? ['required', 'image', 'max:2048']
            : ['nullable', 'image', 'max:2048'];

        return [
            'title' => ['required', 'string', 'max:100'],
            'stand' => ['required', 'string', 'max:100'],
            'price_num' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'in:makanan-berat,camilan,minuman'],
            'image' => $imageRule,
            'is_available' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nama menu wajib diisi.',
            'title.max' => 'Nama menu maksimal 100 karakter.',
            'stand.required' => 'Nama stand wajib diisi.',
            'stand.max' => 'Nama stand maksimal 100 karakter.',
            'price_num.required' => 'Harga wajib diisi.',
            'price_num.integer' => 'Harga harus berupa angka.',
            'stock.required' => 'Stok wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.in' => 'Kategori harus makanan-berat, camilan, atau minuman.',
            'image.required' => 'File gambar wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ];
    }
}
