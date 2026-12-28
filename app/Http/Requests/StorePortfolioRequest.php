<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:150',
            'client_name' => 'required|string|max:100',
            'project_date' => 'required|date',
            'description' => 'required|string',
            'project_url' => 'nullable|url',
            'thumbnail' => $isUpdate
                ? 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
                : 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_featured' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori proyek wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'title.required' => 'Judul proyek wajib diisi.',
            'client_name.required' => 'Nama klien wajib diisi.',
            'project_date.required' => 'Tanggal proyek wajib diisi.',
            'description.required' => 'Deskripsi proyek wajib diisi.',
            'thumbnail.required' => 'Thumbnail proyek wajib diunggah.',
            'thumbnail.image' => 'File harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar harus jpeg, png, jpg, atau webp.',
            'thumbnail.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
