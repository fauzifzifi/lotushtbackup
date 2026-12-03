<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ekstrakurikuler;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class EkstrakurikulerController extends Controller
{
    private function filter(Request $request): Builder
    {
        $q = trim((string) $request->query('q', ''));

        return Ekstrakurikuler::query()
            ->when($q !== '', fn ($query) => $query->where('nama', 'like', "%{$q}%"))
            ->orderByDesc('total_siswa')
            ->orderBy('nama');
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $items = $this->filter($request)
            ->paginate(10)
            ->withQueryString();

        $totalPartisipan = Ekstrakurikuler::sum('total_siswa');
        $totalEkskul = Ekstrakurikuler::count();

        return view('admin.ekstrakurikuler.index', compact('items', 'q', 'totalPartisipan', 'totalEkskul'));
    }

    public function create()
    {
        return view('admin.ekstrakurikuler.create');
    }

    public function store(Request $request)
    {
        Ekstrakurikuler::create($this->validated($request));

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function edit(Ekstrakurikuler $ekstrakurikuler)
    {
        return view('admin.ekstrakurikuler.edit', ['item' => $ekstrakurikuler]);
    }

    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->update($this->validated($request));

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Perubahan berhasil disimpan.');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler)
    {
        $ekstrakurikuler->delete();

        return redirect()->route('admin.ekstrakurikuler.index')
            ->with('success', 'Ekstrakurikuler berhasil dihapus.');
    }

    public function unduh(Request $request, string $format)
    {
        $rows = $this->filter($request)->get();
        $berkas = 'data-ekstrakurikuler-' . now('Asia/Jakarta')->format('Ymd-His');

        if ($format === 'excel') {
            $export = new class($rows) implements FromArray, WithHeadings {
                public function __construct(private Collection $rows)
                {
                }

                public function headings(): array
                {
                    return ['No', 'Nama Ekstrakurikuler', 'Kelas 7', 'Kelas 8', 'Kelas 9', 'Total Siswa'];
                }

                public function array(): array
                {
                    $data = $this->rows->values()->map(fn (Ekstrakurikuler $item, int $index) => [
                        $index + 1,
                        $item->nama,
                        $item->kelas_7 ?? 0,
                        $item->kelas_8 ?? 0,
                        $item->kelas_9 ?? 0,
                        $item->total_siswa,
                    ])->all();

                    $data[] = ['', 'TOTAL', '', '', '', $this->rows->sum('total_siswa')];

                    return $data;
                }
            };

            return Excel::download($export, $berkas . '.xlsx');
        }

        $q = trim((string) $request->query('q', ''));
        $pdf = Pdf::loadHTML($this->htmlPdf($rows, $q))
            ->setPaper('a4', 'landscape');

        return $pdf->download($berkas . '.pdf');
    }

    private function htmlPdf($rows, string $q): string
    {
        $info = 'Dicetak: ' . now('Asia/Jakarta')->format('d-m-Y H:i') . ' WIB';
        if ($q !== '') {
            $info .= ' | Pencarian: "' . e($q) . '"';
        }

        $baris = '';
        foreach ($rows as $index => $item) {
            $baris .= '<tr>'
                . '<td class="center">' . ($index + 1) . '</td>'
                . '<td>' . e($item->nama) . '</td>'
                . '<td class="center">' . ($item->kelas_7 ?? 0) . '</td>'
                . '<td class="center">' . ($item->kelas_8 ?? 0) . '</td>'
                . '<td class="center">' . ($item->kelas_9 ?? 0) . '</td>'
                . '<td class="center">' . $item->total_siswa . '</td>'
                . '</tr>';
        }
        if ($baris === '') {
            $baris = '<tr><td colspan="6" class="center">Tidak ada data.</td></tr>';
        }

        $total = $rows->sum('total_siswa');

        return <<<HTML
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
                h1 { font-size: 18px; margin-bottom: 4px; }
                .info { font-size: 10px; color: #555; margin-bottom: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
                th { background: #eee; }
                .center { text-align: center; }
            </style>
        </head>
        <body>
            <h1>Data Ekstrakurikuler</h1>
            <div class="info">{$info}</div>
            <table>
                <thead>
                    <tr>
                        <th class="center" style="width:40px;">No</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th class="center">Kelas 7</th>
                        <th class="center">Kelas 8</th>
                        <th class="center">Kelas 9</th>
                        <th class="center">Total Siswa</th>
                    </tr>
                </thead>
                <tbody>{$baris}
                    <tr><th colspan="5">TOTAL PARTISIPAN</th><th class="center">{$total}</th></tr>
                </tbody>
            </table>
        </body>
        </html>
        HTML;
    }

    public function rekap()
    {
        $rows = Ekstrakurikuler::orderByDesc('total_siswa')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbuka rapi di Excel
            fputcsv($out, ['No', 'Nama Ekstrakurikuler', 'Kelas 7', 'Kelas 8', 'Kelas 9', 'Total Siswa']);
            foreach ($rows as $i => $r) {
                fputcsv($out, [$i + 1, $r->nama, $r->kelas_7, $r->kelas_8, $r->kelas_9, $r->total_siswa]);
            }
            fputcsv($out, ['', 'TOTAL', '', '', '', $rows->sum('total_siswa')]);
            fclose($out);
        }, 'rekap-ekstrakurikuler-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama'        => ['required', 'string', 'max:60'],
            'total_siswa' => ['required', 'integer', 'min:0'],
            'kelas_7'     => ['nullable', 'integer', 'min:0'],
            'kelas_8'     => ['nullable', 'integer', 'min:0'],
            'kelas_9'     => ['nullable', 'integer', 'min:0'],
        ], [
            'nama.required'        => 'Nama ekstrakurikuler wajib diisi.',
            'nama.max'             => 'Nama maksimal 60 karakter.',
            'total_siswa.required' => 'Total siswa wajib diisi.',
            'total_siswa.integer'  => 'Total siswa harus berupa angka.',
        ]);
    }
}