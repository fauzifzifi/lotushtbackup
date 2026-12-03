<?php

namespace App\Http\Requests\Admin;

use App\Models\Album;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $baru = $this->isMethod('post');

        return [
            'judul'     => ['required', 'string', 'max:150'],
            'kategori'  => ['required', Rule::in(Album::DAFTAR_KATEGORI)],
            'tipe'      => ['required', Rule::in(array_keys(Album::TIPE))],
            'tanggal'   => ['required', 'date'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            // Album foto baru wajib punya sampul; saat edit boleh dikosongkan (sampul lama dipertahankan)
            'cover'     => array_merge(
                $baru ? ['required_if:tipe,foto'] : [],
                ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']
            ),
            'url_video' => ['required_if:tipe,video', 'nullable', 'url', 'max:255', 'regex:~(youtu\.be/|youtube\.com/)~i'],
        ];
    }

    public function messages(): array
    {
        return [
            'judul.required'       => 'Judul album wajib diisi.',
            'judul.max'            => 'Judul album maksimal 150 karakter.',
            'kategori.required'    => 'Pilih kategori album.',
            'kategori.in'          => 'Kategori yang dipilih tidak valid.',
            'tipe.required'        => 'Pilih jenis album.',
            'tipe.in'              => 'Jenis album tidak valid.',
            'tanggal.required'     => 'Tanggal kegiatan wajib diisi.',
            'tanggal.date'         => 'Format tanggal tidak valid.',
            'deskripsi.max'        => 'Deskripsi maksimal 1000 karakter.',
            'cover.required_if'    => 'Foto sampul wajib diunggah untuk album foto.',
            'cover.image'          => 'Sampul harus berupa gambar.',
            'cover.mimes'          => 'Format sampul harus JPG, PNG, atau WEBP.',
            'cover.max'            => 'Ukuran sampul maksimal 4 MB.',
            'cover.uploaded'       => 'Sampul gagal diunggah. Ukuran terlalu besar atau koneksi terputus.',
            'url_video.required_if' => 'Tautan video YouTube wajib diisi untuk koleksi video.',
            'url_video.url'        => 'Tautan video tidak valid.',
            'url_video.regex'      => 'Gunakan tautan YouTube (youtube.com atau youtu.be).',
        ];
    }
}