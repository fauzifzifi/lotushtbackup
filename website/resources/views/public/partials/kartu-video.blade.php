<a href="{{ $video['url'] }}" target="_blank" rel="noopener noreferrer" class="video-kartu {{ $kelas }}">
  <div class="video-thumb">
    @if (!empty($video['gambar']))
      <img class="video-img" src="{{ $video['gambar'] }}" alt="{{ $video['judul'] }}" loading="lazy">
    @endif
    @if (!empty($video['durasi']))
      <span class="video-durasi">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
        {{ $video['durasi'] }}
      </span>
    @endif
    <span class="video-play">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg>
    </span>
  </div>
  <div class="video-isi">
    <span class="lencana {{ $video['warna'] }}">{{ $video['badge'] }}</span>
    <h3>{{ $video['judul'] }}</h3>
    <p>{{ $video['ket'] }}</p>
  </div>
</a>
