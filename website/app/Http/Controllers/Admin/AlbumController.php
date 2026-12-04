<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumRequest;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $tipe = (string) $request->query('tipe', '');

        $albums = Album::query()
            ->when($q !== '', fn($query) => $query->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', fn($query) => $query->where('kategori', $kategori))
            ->when($tipe !== '', fn($query) => $query->where('tipe', $tipe))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(6)
            ->appends($request->query());

        return view('admin.galeri.index', [
            'albums' => $albums,
            'q' => $q,
            'kategori' => $kategori,
            'tipe' => $tipe,
            'daftarKategori' => Album::DAFTAR_KATEGORI,
        ]);
    }

    public function create()
    {
        return view('admin.galeri.create', [
            'album' => new Album(),
            'daftarKategori' => Album::DAFTAR_KATEGORI,
            'daftarTipe' => Album::TIPE,
        ]);
    }

    public function store(AlbumRequest $request)
    {
        $data = $request->safe()->only([
            'judul',
            'kategori',
            'tipe',
            'tanggal',
            'deskripsi',
            'url_video',
        ]);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('galeri', 'public');
        }

        if ($data['tipe'] === 'foto') {
            $data['url_video'] = null;
        }

        Album::create($data);

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', 'Album berhasil disimpan.');
    }

    public function edit(Album $album)
    {
        return view('admin.galeri.edit', [
            'album' => $album,
            'daftarKategori' => Album::DAFTAR_KATEGORI,
            'daftarTipe' => Album::TIPE,
        ]);
    }

    public function update(AlbumRequest $request, Album $album)
    {
        $data = $request->safe()->only([
            'judul',
            'kategori',
            'tipe',
            'tanggal',
            'deskripsi',
            'url_video',
        ]);
        $coverLama = $album->cover;

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('galeri', 'public');
        }

        if ($data['tipe'] === 'foto') {
            $data['url_video'] = null;
        }

        $album->update($data);

        if (isset($data['cover']) && $coverLama) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album)
    {
        if ($album->cover) {
            Storage::disk('public')->delete($album->cover);
        }

        $album->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('sukses', 'Album berhasil dihapus.');
    }
}