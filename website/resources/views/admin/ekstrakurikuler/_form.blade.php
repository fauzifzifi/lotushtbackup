{{-- Variabel: $action, $method (POST/PUT), $item (opsional) --}}
<style>
    .ef-back{display:inline-flex;align-items:center;gap:10px;color:#0c2556;text-decoration:none;font-weight:600;font-size:14px;margin-bottom:24px}
    .ef-back i{width:32px;height:32px;border-radius:50%;background:#e4e9fb;display:grid;place-items:center;font-style:normal}
    .ef-title{margin:0;font-size:34px;font-weight:800;color:#0c2556;letter-spacing:-.02em}
    .ef-sub{margin:6px 0 24px;color:#4b5563}
    .ef-card{background:#fff;border-radius:20px;box-shadow:0 8px 30px rgba(20,40,100,.08);padding:40px}
    .ef-row{display:flex;justify-content:space-between;font-size:14px;font-weight:600;color:#0c2556;margin-bottom:10px}
    .ef-row small{font-weight:500;color:#4b5563}
    .ef-input{width:100%;box-sizing:border-box;border:0;background:#eef0fb;border-radius:14px;padding:16px 18px;font-size:16px;color:#0c2556;outline:none}
    .ef-input:focus{box-shadow:0 0 0 2px #1b3a7b66}
    .ef-wrap{position:relative}.ef-wrap span{position:absolute;right:18px;top:50%;transform:translateY(-50%);font-size:12px;font-weight:700;color:#4b5563}
    .ef-hint{font-size:13px;color:#4b5563;margin:10px 0 22px}
    .ef-err{color:#b91c1c;font-size:13px;margin-top:6px}
    .ef-break{background:#eef0fb;border-radius:16px;padding:16px;margin-bottom:32px}
    .ef-break .ef-row{margin-bottom:12px}
    .ef-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
    .ef-mini{background:#fff;border-radius:10px;padding:10px 14px}
    .ef-mini label{display:block;font-size:12px;font-weight:600;color:#374151;margin-bottom:4px}
    .ef-mini div{display:flex;align-items:baseline;justify-content:space-between;gap:8px}
    .ef-mini input{width:70px;border:0;font-size:20px;font-weight:700;color:#0c2556;outline:none;background:transparent}
    .ef-mini small{color:#4b5563}
    .ef-actions{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
    .ef-actions .r{display:flex;gap:12px;margin-left:auto}
    .ef-btn{padding:13px 22px;border-radius:12px;border:0;font-weight:700;font-size:14px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:8px}
    .ef-save{background:#1b3a7b;color:#fff}.ef-cancel{background:#e4e9fb;color:#0c2556}
    .ef-del{background:none;border:0;color:#b91c1c;font-weight:700;font-size:14px;cursor:pointer;display:inline-flex;gap:8px;align-items:center}
    @media(max-width:640px){.ef-card{padding:22px}.ef-grid{grid-template-columns:1fr}}
</style>

<form method="POST" action="{{ $action }}" id="ek-form">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="ef-card">
        <div class="ef-row"><label for="nama">Nama Ekstrakurikuler <span style="color:#b91c1c">*</span></label><small>Maksimal 60 karakter</small></div>
        <input class="ef-input" id="nama" name="nama" maxlength="60" required
               value="{{ old('nama', $item->nama ?? '') }}" placeholder="Contoh: Pramuka – Penggalang Putri">
        @error('nama') <div class="ef-err">{{ $message }}</div> @enderror

        <div class="ef-row" style="margin-top:26px"><label for="total_siswa">Total Siswa Terdaftar <span style="color:#b91c1c">*</span></label></div>
        <div class="ef-wrap">
            <input class="ef-input" id="total_siswa" name="total_siswa" type="number" min="0" required
                   value="{{ old('total_siswa', $item->total_siswa ?? 0) }}">
            <span>SISWA</span>
        </div>
        @error('total_siswa') <div class="ef-err">{{ $message }}</div> @enderror
        <div class="ef-hint">Total partisipasi siswa aktif kelas 7, 8, dan 9</div>

        <div class="ef-break">
            <div class="ef-row"><span>Rincian Siswa per Tingkat (Opsional)</span><small>Sinkronisasi Otomatis</small></div>
            <div class="ef-grid">
                @foreach ([7, 8, 9] as $k)
                <div class="ef-mini">
                    <label for="kelas_{{ $k }}">Kelas {{ $k }}</label>
                    <div>
                        <input type="number" min="0" id="kelas_{{ $k }}" name="kelas_{{ $k }}" class="kelas-input"
                               value="{{ old('kelas_'.$k, $item->{'kelas_'.$k} ?? '') }}" placeholder="0">
                        <small>Anggota</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="ef-actions">
            @if (isset($item))
                <button type="submit" form="ek-delete" class="ef-del"
                        onclick="return confirm('Hapus ekstrakurikuler ini?')">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg>
                    Hapus Ekstrakurikuler Ini
                </button>
            @endif
            <div class="r">
                <a href="{{ route('admin.ekstrakurikuler.index') }}" class="ef-btn ef-cancel">Batal</a>
                <button type="submit" class="ef-btn ef-save">✓ Simpan Perubahan</button>
            </div>
        </div>
    </div>
</form>

@if (isset($item))
<form id="ek-delete" method="POST" action="{{ route('admin.ekstrakurikuler.destroy', $item) }}">@csrf @method('DELETE')</form>
@endif

<script>
    // Total otomatis = jumlah kelas 7 + 8 + 9 (bila salah satu terisi)
    (function () {
        const inputs = document.querySelectorAll('.kelas-input');
        const total = document.getElementById('total_siswa');
        inputs.forEach(i => i.addEventListener('input', () => {
            if ([...inputs].every(x => x.value === '')) return;
            total.value = [...inputs].reduce((s, x) => s + (parseInt(x.value) || 0), 0);
        }));
    })();
</script>