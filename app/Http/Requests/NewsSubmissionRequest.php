<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsSubmissionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|min:10|max:100',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'reporter_name' => 'required|string|max:100',
            'contact' => 'required|string|regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/',
            'email' => 'nullable|email|max:100',
            'sources' => 'nullable|string|max:255',
            'media.*' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:15360', // 15MB max
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.min' => 'Judul berita minimal 10 karakter.',
            'title.max' => 'Judul berita maksimal 100 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'description.required' => 'Deskripsi kejadian wajib diisi.',
            'description.min' => 'Deskripsi kejadian minimal 100 karakter.',
            'reporter_name.required' => 'Nama pelapor wajib diisi.',
            'contact.required' => 'Nomor WhatsApp wajib diisi.',
            'contact.regex' => 'Format nomor WhatsApp tidak valid. Contoh: 08123456789',
            'email.email' => 'Format email tidak valid.',
            'media.*.mimes' => 'File harus berformat JPG, PNG, MP4, MOV, atau AVI.',
            'media.*.max' => 'Ukuran file maksimal 15MB.',
        ];
    }

    public function attributes()
    {
        return [
            'title' => 'judul berita',
            'category_id' => 'kategori',
            'location' => 'lokasi',
            'description' => 'deskripsi',
            'reporter_name' => 'nama pelapor',
            'contact' => 'nomor WhatsApp',
            'email' => 'email',
            'sources' => 'narasumber',
            'media.*' => 'file media',
        ];
    }
}
