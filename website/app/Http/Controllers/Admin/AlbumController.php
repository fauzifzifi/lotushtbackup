<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AlbumRequest;
use App\Models\Album;
use App\Models\Dokumentasi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $tipe = (string) $request->query('tipe', '');

        $albumsQuery = Album::query()
            ->select([
                'id',
                'judul',
                'kategori',
                'tipe',
                'tanggal',
                'deskripsi',
                'cover',
                'url_video',
            ])
            ->selectRaw("'album' as sumber")
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($tipe !== '', fn ($query) => $query->where('tipe', $tipe))
            ;

        $dokumentasiQuery = DB::table('dokumentasi')
            ->select([
                'id',
                'judul',
                'kategori',
                DB::raw("'foto' as tipe"),
                'tanggal',
                'deskripsi',
                DB::raw('foto as cover'),
                DB::raw('NULL as url_video'),
            ])
            ->selectRaw("'dokumentasi' as sumber")
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', function ($query) use ($kategori) {
                $slug = Str::slug($kategori);
                if ($slug === 'lainnya') {
                    $query->whereIn('kategori', ['lainnya', 'kegiatan-siswa', 'kegiatan-sekolah']);
                    return;
                }

                $query->where('kategori', $slug);
            });

        if ($tipe !== 'video') {
            $galeriQuery = $albumsQuery->unionAll($dokumentasiQuery);
        } else {
            $galeriQuery = $albumsQuery;
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $albums */
        $albums = DB::query()
            ->fromSub($galeriQuery, 'galeri')
            ->select('*')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(6);

        $albums->appends($request->query());
        foreach ($albums->items() as $item) {
            /** @var \stdClass $item */
            $item->tanggal = Carbon::parse($item->tanggal);
            $kategoriItem = $item->kategori;
            if ($item->sumber === 'dokumentasi') {
                $slug = in_array($kategoriItem, ['kegiatan-siswa', 'kegiatan-sekolah'], true)
                    ? 'lainnya'
                    : $kategoriItem;
                $item->badge = Dokumentasi::KATEGORI[$slug]['badge'] ?? ucfirst($slug);
                $item->kategori = Dokumentasi::KATEGORI[$slug]['label'] ?? ucfirst($slug);
            } else {
                $item->badge = $kategoriItem;
            }
            $item->cover_url = $item->cover
                ? asset('storage/' . $item->cover)
                : ($item->tipe === 'video' && ($videoId = Album::idYoutube($item->url_video))
                    ? "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg"
                    : null);
        }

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
            'judul', 'kategori', 'tipe', 'tanggal', 'deskripsi', 'url_video',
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
            'judul', 'kategori', 'tipe', 'tanggal', 'deskripsi', 'url_video',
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
