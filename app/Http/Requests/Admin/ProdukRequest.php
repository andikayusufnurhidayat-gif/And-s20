<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi_singkat' => ['required', 'string', 'max:200'],
            'deskripsi' => ['required', 'string'],
            'versi' => ['nullable', 'string', 'max:20'],
            'engine' => ['nullable', 'string', 'max:50'],
            'platform' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:rilis,segera'],
            'tanggal_rilis' => ['nullable', 'date'],
            'link_itch' => ['nullable', 'url', 'max:255'],
            'link_github' => ['nullable', 'url', 'max:255'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'galeri' => ['nullable', 'array'],
            'galeri.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute terlalu panjang (maksimal :max).',
            'url' => ':attribute harus berupa link yang benar (diawali https://).',
            'date' => ':attribute bukan tanggal yang benar.',
            'exists' => ':attribute tidak valid.',
            'in' => ':attribute tidak valid.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'galeri.*.max' => 'Setiap gambar galeri maksimal 4 MB.',
            'sampul.max' => 'Gambar sampul maksimal 4 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_id' => 'Kategori',
            'judul' => 'Judul',
            'deskripsi_singkat' => 'Deskripsi singkat',
            'deskripsi' => 'Deskripsi',
            'versi' => 'Versi',
            'engine' => 'Engine',
            'platform' => 'Platform',
            'status' => 'Status',
            'tanggal_rilis' => 'Tanggal rilis',
            'link_itch' => 'Link itch.io',
            'link_github' => 'Link GitHub',
            'sampul' => 'Gambar sampul',
            'galeri' => 'Galeri',
            'galeri.*' => 'Gambar galeri',
        ];
    }
}
