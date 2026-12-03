<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuruRequest;
use App\Models\Guru;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Facades\Excel;

/**
 * CRUD data guru (admin) + unduhan Excel/PDF.
 */
class GuruController extends Controller
{
    /**
     * Ambil kata kunci (q) dan filter mapel dari URL.
     *
     * @return array{0: string, 1: string}
     */
    private function parameter(Request $request): array
    {
        return [
            trim((string) $request->query('q', '')),
            (string) $request->query('mapel', ''),
        ];
    }

    /**
     * Query guru dengan pencarian & filter mapel.
     * Dipakai bersama oleh halaman daftar dan unduhan, supaya isinya selalu sama.
     */
    private function filter(Request $request): Builder
    {
        [$q, $mapel] = $this->parameter($request);

        return Guru::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('mapel', 'like', "%{$q}%");
                });
            })
            ->when($mapel !== '', fn ($query) => $query->where('mapel', $mapel))
            ->orderBy('id');
    }

    // Halaman daftar guru: pencarian, filter mapel, pagination 8 data
    public function index(Request $request)
    {
        [$q, $mapel] = $this->parameter($request);

        $guru = $this->filter($request)
            ->paginate(8)
            ->appends($request->query());

        $daftarMapel = Guru::DAFTAR_MAPEL;

        return view('admin.guru.index', compact('guru', 'q', 'mapel', 'daftarMapel'));
    }

    /**
     * Unduh data guru sebagai Excel (.xlsx) atau PDF.
     * Mengikuti pencarian dan filter mapel yang sedang aktif.
     */
    public function unduh(Request $request, string $format)
    {
        $berkas = 'data-guru-' . now('Asia/Jakarta')->format('Ymd-His');

        // Excel: export dari query, kolom No / Nama / Mapel
        if ($format === 'excel') {
            $export = new class($this->filter($request)) implements FromQuery, WithHeadings, WithMapping {
                private int $no = 0;

                public function __construct(private Builder $query)
                {
                }

                public function query()
                {
                    return $this->query;
                }

                public function headings(): array
                {
                    return ['No', 'Nama', 'Mapel'];
                }

                public function map($guru): array
                {
                    return [++$this->no, $guru->nama, $guru->mapel];
                }
            };

            return Excel::download($export, $berkas . '.xlsx');
        }

        // Selain 'excel' diproses sebagai PDF (semua data terfilter, tanpa pagination)
        [$q, $mapel] = $this->parameter($request);
        $guru = $this->filter($request)->get();

        return Pdf::loadHTML($this->htmlPdf($guru, $q, $mapel))
            ->setPaper('a4', 'portrait')
            ->download($berkas . '.pdf');
    }

    // Susun HTML untuk PDF: judul, info cetak/filter, dan tabel guru
    private function htmlPdf($guru, string $q, string $mapel): string
    {
        $info = 'Dicetak: ' . now('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';
        if ($q !== '') {
            $info .= ' | Pencarian: "' . e($q) . '"';
        }
        if ($mapel !== '') {
            $info .= ' | Mapel: ' . e($mapel);
        }

        $baris = '';
        foreach ($guru as $i => $g) {
            $baris .= '<tr>'
                . '<td class="center">' . ($i + 1) . '</td>'
                . '<td>' . e($g->nama) . '</td>'
                . '<td>' . e($g->mapel) . '</td>'
                . '</tr>';
        }
        if ($baris === '') {
            $baris = '<tr><td colspan="3" class="center">Tidak ada data.</td></tr>';
        }

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
                h1 { font-size: 18px; margin-bottom: 4px; }
                .info { font-size: 11px; color: #555; margin-bottom: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
                th { background: #eee; }
                .center { text-align: center; }
            </style>
        </head>
        <body>
            <h1>Data Guru</h1>
            <div class="info">{$info}</div>
            <table>
                <thead>
                    <tr>
                        <th class="center" style="width:40px;">No</th>
                        <th>Nama</th>
                        <th>Mapel</th>
                    </tr>
                </thead>
                <tbody>{$baris}</tbody>
            </table>
        </body>
        </html>
        HTML;
    }

    // Form tambah guru
    public function create()
    {
        return view('admin.guru.create', [
            'daftarMapel' => Guru::DAFTAR_MAPEL,
        ]);
    }

    // Simpan guru baru (nama & mapel; foto disimpan terpisah)
    public function store(GuruRequest $request)
    {
        $data = $request->safe()->only(['nama', 'mapel']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        Guru::create($data);

        return redirect()
            ->route('admin.guru.index')
            ->with('sukses', 'Data guru berhasil disimpan.');
    }

    // Form edit guru
    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', [
            'guru'        => $guru,
            'daftarMapel' => Guru::DAFTAR_MAPEL,
        ]);
    }

    // Perbarui guru; jika ada foto baru, foto lama dihapus agar storage tidak menumpuk
    public function update(GuruRequest $request, Guru $guru)
    {
        $data = $request->safe()->only(['nama', 'mapel']);

        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }
            $data['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($data);

        return redirect()
            ->route('admin.guru.index')
            ->with('sukses', 'Data guru berhasil diperbarui.');
    }

    // Hapus guru beserta file fotonya
    public function destroy(Guru $guru)
    {
        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        $guru->delete();

        return redirect()
            ->route('admin.guru.index')
            ->with('sukses', 'Data guru berhasil dihapus.');
    }
}