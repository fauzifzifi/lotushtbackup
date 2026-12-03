<?php

namespace App\Http\Requests\Admin;

use App\Models\Guru;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi input form tambah & ubah guru.
 */
class GuruRequest extends FormRequest
{
    // Route sudah dikunci middleware 'auth', jadi selalu diizinkan di sini
    public function authorize(): bool
    {
        return true;
    }

    // Aturan validasi: nama & mapel wajib, foto opsional (JPG/PNG, maks 2 MB)
    public function rules(): array
    {
        return [
            'nama'  => ['required', 'string', 'max:150'],
            'mapel' => ['required', Rule::in(Guru::DAFTAR_MAPEL)],
            'foto'  => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    // Pesan error kustom dalam bahasa Indonesia
    public function messages(): array
    {
        return [
            'nama.required'  => 'Nama lengkap dan gelar belum diisi.',
            'nama.max'       => 'Nama maksimal 150 karakter.',
            'mapel.required' => 'Mata pelajaran belum dipilih.',
            'mapel.in'       => 'Mata pelajaran yang dipilih tidak valid.',
            'foto.image'     => 'File harus berupa gambar.',
            'foto.mimes'     => 'Format foto harus JPG atau PNG.',
            'foto.max'       => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded'  => 'Foto gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
        ];
    }
}