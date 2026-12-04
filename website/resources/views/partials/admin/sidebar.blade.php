@php
    $menu = [
        ['label' => 'Dashboard',              'route' => 'admin.dashboard',  'pola' => 'admin.dashboard',
         'ikon' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>'],
        ['label' => 'Data Guru',              'route' => 'admin.guru.index', 'pola' => 'admin.guru.*',
         'ikon' => '<path d="M16 2v2"/><path d="M7 22v-2a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/><path d="M8 2v2"/><circle cx="12" cy="11" r="3"/><rect x="3" y="4" width="18" height="18" rx="2"/>'],
       ['label' => 'Data Ekstrakurikuler',   'route' => 'admin.ekstrakurikuler.index', 'pola' => 'admin.ekstrakurikuler.*',
        'ikon' => '<path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>'],
        ['label' => 'Galeri',                 'route' => 'admin.galeri.index', 'pola' => 'admin.galeri.*',
         'ikon' => '<path d="M18 22H4a2 2 0 0 1-2-2V6"/><path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18"/><circle cx="12" cy="8" r="2"/><rect width="16" height="16" x="6" y="2" rx="2"/>'],
    ];
@endphp

<aside class="admin-sidebar" id="adminSidebar">
  <a href="{{ route('admin.dashboard') }}" class="side-brand">
    <img src="{{ asset('images/logo.png') }}" alt="Logo SMP Negeri 1 Loceret">
    <span>
      <strong>SMP NEGERI 1 LOCERET</strong>
      <small>Loceret, Nganjuk, Jawa Timur</small>
    </span>
  </a>

  <p class="side-label">Menu Navigasi</p>

  <nav class="side-nav">
    @foreach ($menu as $m)
      @php
          $aktif = request()->routeIs($m['pola']);
          $href  = \Illuminate\Support\Facades\Route::has($m['route']) ? route($m['route']) : '#';
      @endphp
      <a href="{{ $href }}" class="side-link {{ $aktif ? 'is-active' : '' }}" @if ($aktif) aria-current="page" @endif>
        <svg class="ic" viewBox="0 0 24 24" aria-hidden="true">{!! $m['ikon'] !!}</svg>
        <span>{{ $m['label'] }}</span>
      </a>
    @endforeach
  </nav>
</aside>