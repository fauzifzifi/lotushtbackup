<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DokumentasiRequest;
use App\Models\Dokumentasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DokumentasiController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', '');
        $tahunTersedia = Dokumentasi::query()
            ->pluck('tanggal')
            ->map(fn ($tanggal) => substr((string) $tanggal, 0, 4))
            ->unique()
            ->sortDesc()
            ->values();
        $tahunDiminta = (string) $request->query('tahun', '');
        $tahun = $tahunTersedia->contains($tahunDiminta) ? $tahunDiminta : '';

        $dokumentasi = Dokumentasi::query()
            ->when($q !== '', fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->when($kategori !== '', function ($query) use ($kategori) {
                if ($kategori === 'lainnya') {
                    $query->whereIn('kategori', ['lainnya', 'kegiatan-siswa', 'kegiatan-sekolah']);
                    return;
                }

                $query->where('kategori', $kategori);
            })
            ->when($tahun !== '', fn ($query) => $query->whereYear('tanggal', $tahun))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(6)
            ->appends($request->query());

        return view('admin.dokumentasi.index', [
            'dokumentasi' => $dokumentasi,
            'q' => $q,
            'kategori' => $kategori,
            'tahun' => $tahun,
            'tahunTersedia' => $tahunTersedia,
            'daftarKategori' => Dokumentasi::KATEGORI,
        ]);
    }

    public function create()
    {
        return view('admin.dokumentasi.create', [
            'kategori' => Dokumentasi::KATEGORI,
        ]);
    }

    public function store(DokumentasiRequest $request)
    {
        $data = $request->safe()->only(['judul', 'tanggal', 'kategori', 'deskripsi']);
        $data['foto'] = $request->file('foto')->store('dokumentasi', 'public');

        Dokumentasi::create($data);

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi kegiatan berhasil disimpan.');
    }

    public function edit(Dokumentasi $dokumentasi)
    {
        return view('admin.dokumentasi.edit', [
            'dokumentasi' => $dokumentasi,
            'kategori' => Dokumentasi::KATEGORI,
        ]);
    }

    public function update(DokumentasiRequest $request, Dokumentasi $dokumentasi)
    {
        $data = $request->safe()->only(['judul', 'tanggal', 'kategori', 'deskripsi']);

        if ($request->hasFile('foto')) {
            $fotoLama = $dokumentasi->foto;
            $data['foto'] = $request->file('foto')->store('dokumentasi', 'public');
            $dokumentasi->update($data);
            Storage::disk('public')->delete($fotoLama);
        } else {
            $dokumentasi->update($data);
        }

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi kegiatan berhasil diperbarui.');
    }

    public function destroy(Dokumentasi $dokumentasi)
    {
        Storage::disk('public')->delete($dokumentasi->foto);
        $dokumentasi->delete();

        return redirect()
            ->route('admin.dokumentasi.index')
            ->with('sukses', 'Dokumentasi kegiatan berhasil dihapus.');
    }
}