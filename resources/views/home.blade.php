@extends('layouts.app')

@section('title', 'Beton yang Membangun Negeri')
@section('description', 'PT Semen Indogreen Sentosa (HKSIS), member of Hutama Karya Group: beton ready mix dan precast untuk jalan tol, jembatan, bendungan, dan kawasan industri.')
@section('og-image', \App\Support\Site::asset('east cross/east-cross-1.jpg'))
@section('body-class', 'is-home')

@push('scripts')
  <script src="{{ asset('js/home.js') }}" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js" defer></script>
@endpush

@php
    use App\Support\Site;

    $video = Site::heroVideo();
    $poster = Site::asset('east cross/east-cross-1.jpg');

    $solusi = [
        ['group' => 'fondasi',  'title' => 'Fondasi',          'text' => 'Tiang pancang yang kokoh untuk bangunan dan struktur berat.', 'items' => 'PC Square Pile · PC Spun Pile'],
        ['group' => 'jembatan', 'title' => 'Jembatan',         'text' => 'Balok dan pelat pracetak untuk bentang panjang yang lebih cepat dipasang.', 'items' => 'PCI Girder · PCU Girder · Box Girder · Voided Slab'],
        ['group' => 'jalan',    'title' => 'Jalan',            'text' => 'Pembatas dan perlengkapan jalan yang rapi dan aman.', 'items' => 'Kanstin · Median Concrete Barrier · Paving Block'],
        ['group' => 'drainase', 'title' => 'Drainase',         'text' => 'Saluran pracetak siap pasang untuk kota dan kawasan industri.', 'items' => 'Box Culvert · U-Ditch'],
        ['group' => 'lantai',   'title' => 'Pelat Lantai',     'text' => 'Sistem pelat yang memangkas waktu kerja di lapangan.', 'items' => 'Half Slab · Full Slab'],
        ['group' => 'pantai',   'title' => 'Pelindung Pantai', 'text' => 'Penahan tanah dan pemecah ombak untuk kawasan pesisir.', 'items' => 'Corrugated Sheet Pile · Tetrapod'],
    ];

    $proyek = [
        ['name' => 'East Cross Bandara Soekarno–Hatta', 'city' => 'Jakarta', 'type' => 'Jalan', 'img' => 'east cross/east-cross-1.jpg', 'id' => 2],
        ['name' => 'Jalan Tol Simpang Susun Romokalisari', 'city' => 'Surabaya', 'type' => 'Jalan', 'img' => 'rimokalisari/rimokalisari-1.jpg', 'id' => 3],
        ['name' => 'Pelebaran Tol Surabaya–Mojokerto', 'city' => 'Surabaya', 'type' => 'Jalan', 'img' => 'sumo/sumo-1.jpg', 'id' => 4],
        ['name' => 'Bendungan Way Apu', 'city' => null, 'type' => 'Bendungan', 'img' => 'way apu/way apu 1.jpg', 'id' => 5],
    ];
@endphp

@section('content')
<main>

  {{-- ============ HERO + VIDEO ============ --}}
  <section class="home-hero" aria-labelledby="home-title">
    <div class="home-hero-media" aria-hidden="true">
      @if ($video)
        <video id="hero-video" autoplay muted loop playsinline preload="metadata" poster="{{ $poster }}">
          <source src="{{ $video }}" type="video/mp4">
        </video>
      @else
        <img src="{{ $poster }}" alt="">
      @endif
    </div>
    <div class="home-hero-shade" aria-hidden="true"></div>

    <div class="wrap home-hero-inner">
      <div class="home-hero-copy">
        <div class="eyebrow">Spirit of Greenovation</div>
        <h1 id="home-title">Beton yang <em>membangun</em> negeri.</h1>
        <p>
          Ready mix dan precast untuk jalan tol, jembatan, bendungan, dan kawasan
          industri. Dikerjakan dengan presisi oleh HKSIS, member of Hutama Karya Group.
        </p>
        <div class="home-hero-actions">
          <a class="btn btn-red" href="#solusi">Jelajahi Solusi Kami</a>
          <button class="btn btn-ghost" type="button" id="open-profile" aria-haspopup="dialog">
            <span class="play-dot" aria-hidden="true"></span> Tonton Profil
          </button>
        </div>
      </div>
    </div>

    @if ($video)
      <button class="video-toggle" type="button" id="video-toggle" aria-label="Jeda video latar" aria-pressed="false">
        <span class="vt-pause" aria-hidden="true"></span>
      </button>
    @endif

    <a class="scroll-cue" href="#lini" aria-label="Gulir ke bawah"><span></span></a>
  </section>

    {{-- ============ SUMBER DAYA ============ --}}
  @php
      $sumber = [
          ['angka' => '17',  'label' => 'Batching Plant',
           'icon' => '<path d="M4 4h16l-4 7H8z"/><path d="M10 11v7h4v-7"/><path d="M6 21h12"/>'],
          ['angka' => '108', 'label' => 'Truck Mixer',
           'icon' => '<path d="M2 16v-6h5l3 3v3"/><path d="M11 15V9l8-2v8"/><circle cx="6" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/><path d="M2 16h20"/>'],
          ['angka' => '2',   'label' => 'Concrete Pump',
           'icon' => '<path d="M3 18h13"/><path d="M5 18l3-7 7-5 5 3"/><path d="M20 9v6"/><circle cx="7" cy="20.5" r="1.5"/><circle cx="14" cy="20.5" r="1.5"/>'],
          ['angka' => '20',  'label' => 'Wheel Loader',
           'icon' => '<circle cx="7" cy="17" r="3"/><circle cx="17" cy="17" r="3"/><path d="M4 14V9h8l3 5"/><path d="M15 14l4-7h3l-1 5"/>'],
      ];
  @endphp
  <section class="res" aria-labelledby="res-title">
    <img class="res-bg" src="{{ Site::asset('portrait.jpg') }}" alt="" loading="lazy">
    <div class="wrap">
      <div class="kicker res-kick">Sumber Daya Kami</div>
      <h2 class="res-title" id="res-title">Armada dan fasilitas yang <strong>siap mendukung</strong> proyek Anda</h2>
    </div>

    <div class="res-marquee">
      <div class="res-track">
        @foreach ([0, 1] as $salin)
          <div class="res-set" @if ($salin) aria-hidden="true" @endif>
            @foreach ($sumber as $s)
              <div class="res-item">
                <svg class="res-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $s['icon'] !!}</svg>
                <b>{{ $s['angka'] }}</b>
                <span>{{ $s['label'] }}</span>
              </div>
            @endforeach
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ LINI PRODUK ============ --}}
  <section class="home-section" id="lini" aria-labelledby="lini-title">
    <div class="wrap">
      <div class="home-head">
        <div class="kicker">Lini Produk</div>
        <h2 id="lini-title">Dua keahlian, satu standar kepercayaan.</h2>
        <p>Dari beton siap pakai yang tiba di proyek, sampai komponen pracetak yang siap dipasang.</p>
      </div>

      <div class="line-cards">
        <a class="line-card" href="{{ route('readymix') }}">
          <img src="{{ Site::asset('rd1.jpg') }}" alt="Beton ready mix HKSIS" loading="lazy">
          <div class="line-card-body">
            <span class="line-tag">Ready Mix</span>
            <h3>Beton siap pakai untuk setiap kebutuhan konstruksi.</h3>
            <p>Concrete Ready Mix, Rigid Pavement, Cement Treated Base, hingga beton cepat mengeras SISCepat.</p>
            <span class="line-go">Lihat produk <i aria-hidden="true">→</i></span>
          </div>
        </a>

        <a class="line-card" href="{{ route('precast') }}">
          <img src="{{ Site::asset('t-girder.png') }}" alt="Beton precast HKSIS" loading="lazy">
          <div class="line-card-body">
            <span class="line-tag">Precast</span>
            <h3>Komponen pracetak presisi untuk infrastruktur masa depan.</h3>
            <p>Tiang pancang, girder, box culvert, kanstin, tetrapod, dan banyak lagi, dibuat dengan kontrol mutu ketat.</p>
            <span class="line-go">Lihat produk <i aria-hidden="true">→</i></span>
          </div>
        </a>
      </div>
    </div>
  </section>

    {{-- ============ PERNYATAAN PERUSAHAAN ============ --}}
  <section class="band" aria-label="Tentang HKSIS">
    <svg class="band-art" viewBox="0 0 1200 440" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
      <defs>
        <g id="pekerja" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M-62 118C-62 64-32 40 0 40S62 64 62 118"/>
          <path d="M-80 122Q0 132 80 122"/>
          <path d="M-14 42C-12 70-12 90-14 112M14 42C12 70 12 90 14 112"/>
          <path d="M-46 124C-46 178-24 204 0 204S46 178 46 124"/>
          <path d="M-46 150C-56 150-56 170-46 172M46 150C56 150 56 170 46 172"/>
          <path d="M-18 200V236M18 200V236"/>
          <path d="M-18 236L0 272L18 236"/>
          <path d="M-18 236C-96 248-142 280-154 330L-162 440M18 236C96 248 142 280 154 330L162 440"/>
          <path d="M-120 300C-112 350-116 400-122 440M120 300C112 350 116 400 122 440"/>
        </g>
      </defs>
      <use href="#pekerja" transform="translate(230 30)"/>
      <use href="#pekerja" transform="translate(600 -10) scale(1.08)"/>
      <use href="#pekerja" transform="translate(970 40)"/>
    </svg>

    <div class="wrap band-in">
      <span class="band-kicker">Spirit of Greenovation</span>
      <p class="band-text">
        We are skilled & experienced ready-mix concrete & precast company, we believe innovation and integrity form the foundation to building and maintaining customer relationships
      </p>
      <a class="band-btn" href="{{ Site::wa('Halo HKSIS, saya ingin berdiskusi tentang kebutuhan beton proyek saya.') }}" target="_blank" rel="noopener noreferrer">Hubungi Kami <span aria-hidden="true">→</span></a>
    </div>
  </section>

    {{-- ============ PINTU MASUK ============ --}}
  @php
      $hub = [
          ['title' => 'Ready Mix',    'img' => 'rd1.jpg',                'href' => route('readymix'), 'pos' => '50% 50%'],
          ['title' => 'Precast',      'img' => 't-girder1.jpg',          'href' => route('precast'),  'pos' => '50% 55%'],
          ['title' => 'Proyek Kami',  'img' => 'way apu/way apu 1.jpg',  'href' => '#proyek',         'pos' => '50% 50%'],
          ['title' => 'Lokasi Plant', 'img' => 'portrait.jpg',           'href' => '#lokasi',         'pos' => '50% 30%'],
      ];
  @endphp
  <section class="hub" aria-label="Jelajahi HKSIS">
    <div class="wrap">
      <a class="hub-lead" href="#solusi">
        <span>
          <strong>Beton ready mix dan precast untuk membangun infrastruktur negeri</strong>
          <small>HKSIS, member of Hutama Karya Group, menyediakan beton untuk jalan tol, jembatan, bendungan, dan kawasan industri.</small>
        </span>
        <i aria-hidden="true">→</i>
      </a>

      <div class="hub-grid">
        @foreach ($hub as $h)
          <a class="hub-tile" href="{{ $h['href'] }}">
            <img src="{{ Site::asset($h['img']) }}" alt="" loading="lazy" style="object-position: {{ $h['pos'] }}">
            <span class="hub-name">{{ $h['title'] }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

      {{-- ============ MENGAPA HKSIS ============ --}}
  @php
      $why = [
          ['title' => 'Didukung Hutama Karya Group', 'img' => 'east cross/east-cross-1.jpg',
           'text' => 'HKSIS adalah bagian dari Hutama Karya Group, ekosistem konstruksi nasional yang berpengalaman membangun infrastruktur negeri, dari jalan tol, jembatan, sampai bendungan.',
           'cta' => 'Lihat proyek kami', 'href' => '#proyek'],
          ['title' => 'Mutu yang terjaga', 'img' => 'rd2.jpg',
           'text' => 'Takaran terkomputerisasi dan kontrol mutu yang ketat di setiap produk, dari ready mix sampai precast, agar kualitas tetap konsisten di setiap pengiriman.',
           'cta' => 'Lihat produk', 'href' => route('readymix')],
          ['title' => 'Tepat sampai lokasi', 'img' => 'rd1.jpg',
           'text' => 'Pengiriman terjadwal ke lokasi proyek dari jaringan plant kami di berbagai wilayah, supaya pekerjaan Anda berjalan sesuai rencana.',
           'cta' => 'Lihat lokasi plant', 'href' => '#lokasi'],
          ['title' => 'Inovasi yang ramah lingkungan', 'img' => 't-girder1.jpg',
           'text' => 'Semangat Greenovation hadir di setiap produk dan cara kerja kami, untuk konstruksi yang efisien dan bertanggung jawab pada lingkungan.',
           'cta' => 'Diskusi dengan tim kami', 'href' => Site::wa('Halo HKSIS, saya ingin berdiskusi tentang kebutuhan beton proyek saya.')],
      ];
  @endphp
  <section class="why3" id="mengapa" aria-labelledby="why-title">
    <div class="wrap">
      <h2 class="why3-title" id="why-title">Mengapa <strong>HKSIS</strong> dipercaya <strong>proyek strategis</strong></h2>

      <div class="w-list" id="why3">
        @foreach ($why as $i => $w)
          <article class="w-item {{ $loop->first ? 'is-open' : '' }}">
            <button class="w-row" type="button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="w-{{ $i }}">
              <span class="w-no">{{ sprintf('%02d', $i + 1) }}</span>
              <span class="w-name">{{ $w['title'] }}</span>
              <span class="w-ico" aria-hidden="true"></span>
            </button>

            <div class="w-panel" id="w-{{ $i }}">
              <div class="w-panel-in">
                <div class="w-copy">
                  <span class="w-big">{{ sprintf('%02d', $i + 1) }}</span>
                  <h3>{{ $w['title'] }}</h3>
                  <p>{{ $w['text'] }}</p>
                  <a class="w-more" href="{{ $w['href'] }}" @if (str_starts_with($w['href'], 'http')) target="_blank" rel="noopener noreferrer" @endif>{{ $w['cta'] }} <span aria-hidden="true">→</span></a>
                </div>
                <figure class="w-fig">
                  <img src="{{ Site::asset($w['img']) }}" alt="{{ $w['title'] }}" loading="lazy">
                  <button class="w-close" type="button" aria-label="Tutup"></button>
                </figure>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  {{-- ============ SOLUSI ============ --}}
  @php
      $kartu = [
          ['group' => 'fondasi',  'title' => 'Fondasi',          'text' => 'Tiang pancang kokoh dengan mutu terkontrol dari pabrik.',        'items' => 'PC Square Pile · PC Spun Pile',                        'img' => null],
          ['group' => 'jembatan', 'title' => 'Jembatan',         'text' => 'Girder pracetak untuk bentang panjang, pemasangan lebih cepat.', 'items' => 'PCI Girder · PCU Girder · Box Girder · Voided Slab',   'img' => 'I-girder 3.jpeg'],
          ['group' => 'jalan',    'title' => 'Jalan',            'text' => 'Perlengkapan jalan yang rapi, seragam, dan aman.',               'items' => 'Kanstin · Median Concrete Barrier · Paving Block',     'img' => 'rimokalisari/rimokalisari-1.jpg'],
          ['group' => 'drainase', 'title' => 'Drainase',         'text' => 'Saluran siap pasang untuk kota dan kawasan industri.',           'items' => 'Box Culvert · U-Ditch',                                'img' => null],
          ['group' => 'lantai',   'title' => 'Pelat Lantai',     'text' => 'Pelat pracetak yang memangkas waktu kerja di lapangan.',         'items' => 'Half Slab · Full Slab',                                'img' => null],
          ['group' => 'pantai',   'title' => 'Pelindung Pantai', 'text' => 'Penahan tanah dan pemecah ombak untuk kawasan pesisir.',         'items' => 'Corrugated Sheet Pile · Tetrapod',                     'img' => null],
      ];
      $jumlah = collect($kartu)->sum(fn ($k) => count(explode(' · ', $k['items'])));
  @endphp
  <section class="sc" id="solusi" aria-labelledby="solusi-title">
    <div class="wrap">
      <div class="sc-head">
        <h2 class="sc-title" id="solusi-title">Satu mitra untuk <strong>setiap kebutuhan</strong> proyek Anda</h2>
        <div class="sc-nav">
          <button class="sc-arrow" id="sc-prev" type="button" aria-label="Geser ke kiri">←</button>
          <button class="sc-arrow" id="sc-next" type="button" aria-label="Geser ke kanan">→</button>
        </div>
      </div>

      <div class="sc-track" id="sc-track">
        @foreach ($kartu as $k)
          @php
              $foto = file_exists(public_path('images/site/solusi/' . $k['group'] . '.jpg'))
                  ? 'solusi/' . $k['group'] . '.jpg'
                  : $k['img'];
          @endphp
          <a class="sc-card {{ $foto ? '' : 'is-plain' }}" href="{{ route('precast') }}?kelompok={{ $k['group'] }}#produk" data-no="{{ sprintf('%02d', $loop->iteration) }}">
            @if ($foto)<img src="{{ Site::asset($foto) }}" alt="" loading="lazy">@endif
            <span class="sc-plus" aria-hidden="true"></span>
            <div class="sc-body">
              <span class="sc-meta">{{ count(explode(' · ', $k['items'])) }} produk</span>
              <h3>{{ $k['title'] }}</h3>
              <p>{{ $k['text'] }}</p>
              <span class="sc-items">{{ $k['items'] }}</span>
            </div>
          </a>
        @endforeach
      </div>

      <div class="sc-proof">
        <div><b>{{ $jumlah }} produk</b><span>precast dalam {{ count($kartu) }} kelompok aplikasi</span></div>
        <div><b>Brosur &amp; spesifikasi</b><span>teknis lengkap untuk setiap produk</span></div>
        <div><b>Sumatera &amp; Jawa</b><span>jaringan plant dekat proyek strategis</span></div>
        <div><b>Hutama Karya</b><span>member of Hutama Karya Group</span></div>
      </div>
    </div>
  </section>

  {{-- ============ PROYEK ============ --}}
  <section class="home-section home-dark" id="proyek" aria-labelledby="proyek-title">
    <div class="wrap">
      <div class="proyek-head">
        <div class="home-head home-head-light">
          <div class="kicker">Proyek Kami</div>
          <h2 id="proyek-title">Dipercaya di proyek-proyek strategis.</h2>
        </div>
        <div class="pc-nav">
          <button class="pc-arrow" id="pc-prev" type="button" aria-label="Proyek sebelumnya">←</button>
          <button class="pc-arrow" id="pc-next" type="button" aria-label="Proyek berikutnya">→</button>
        </div>
      </div>

      <div class="pc" id="pc" aria-roledescription="carousel" aria-label="Proyek HKSIS">
        <div class="pc-viewport">
          @foreach ($proyek as $i => $p)
            <article class="pc-slide" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ count($proyek) }}">
              <img src="{{ Site::asset($p['img']) }}" alt="{{ $p['name'] }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
              <div class="pc-info">
                <span class="pc-type">{{ $p['type'] }}</span>
                <h3>{{ $p['name'] }}</h3>
                @if ($p['city'] || isset($p['pemilik']) || isset($p['lingkup']))
                  <dl class="pc-meta">
                    @if ($p['city'])<div><dt>Lokasi</dt><dd>{{ $p['city'] }}</dd></div>@endif
                    @if (isset($p['pemilik']))<div><dt>Pemilik Proyek</dt><dd>{{ $p['pemilik'] }}</dd></div>@endif
                    @if (isset($p['lingkup']))<div><dt>Lingkup Pekerjaan</dt><dd>{{ $p['lingkup'] }}</dd></div>@endif
                  </dl>
                @endif
                <a class="pc-link" href="https://semenindogreen.co.id/portfolio/{{ $p['id'] }}" target="_blank" rel="noopener noreferrer">Lihat detail proyek <i aria-hidden="true">→</i></a>
              </div>
            </article>
          @endforeach
        </div>

        <div class="pc-bar">
          <div class="pc-count"><b id="pc-cur">01</b> / {{ sprintf('%02d', count($proyek)) }}</div>
          <div class="pc-tabs" role="tablist">
            @foreach ($proyek as $p)
              <button class="pc-tab" type="button" role="tab" aria-selected="false"><span>{{ $p['name'] }}</span></button>
            @endforeach
          </div>
        </div>
      </div>

      <p class="proyek-more"><a href="https://semenindogreen.co.id/portfolio" target="_blank" rel="noopener noreferrer">Lihat seluruh portofolio ↗</a></p>
    </div>
  </section>

    {{-- ============ MITRA ============ --}}
  @php
      $mitra = [
          1 => 'Hutama Karya', 2 => 'Hakaaston', 3 => 'Adhi Karya', 4 => 'HK Infrastruktur', 5 => 'Wijaya Karya',
          6 => 'Shimizu Corp', 7 => 'Tata', 8 => 'Ciputra', 9 => 'Waskita', 10 => 'PP',
      ];
  @endphp
  <section class="mt" aria-labelledby="klien-title">
    <div class="wrap">
      <div class="mt-head">
        <div class="mt-count" aria-hidden="true"><b>{{ count($mitra) }}</b><span>mitra<br>strategis</span></div>
        <div class="mt-copy">
          <div class="kicker mt-kick">Dipercaya Oleh</div>
          <h2 id="klien-title">Mitra besar yang <strong>tumbuh bersama</strong> kami.</h2>
          <p>Dari BUMN Karya hingga pengembang dan kontraktor swasta, mereka mempercayakan kebutuhan beton proyeknya kepada HKSIS.</p>
        </div>
      </div>

      <div class="mt-grid">
        @foreach ($mitra as $n => $nama)
          @php $src = file_exists(public_path('images/site/mitra/cl-' . $n . '.png')) ? 'mitra/cl-' . $n . '.png' : 'cl-' . $n . '.png'; @endphp
          <div class="mt-tile">
            <img src="{{ Site::asset($src) }}" alt="{{ $nama }}" loading="lazy">
            <span>{{ $nama }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

      {{-- ============ PERJALANAN HKSIS ============ --}}
  @php
      $tonggak = [
          ['tahun' => '2012', 'title' => 'Pendirian',                           'img' => 'sumo/sumo-1.jpg',
           'text' => 'PT Semen Indogreen Sentosa berdiri pada 3 Mei 2012, melayani pekerjaan jalan tol di wilayah Jawa Timur.'],
          ['tahun' => '2015', 'title' => 'Ekspansi ke Jawa Tengah & Jawa Barat', 'img' => 'rd2.jpg',
           'text' => 'Mengerjakan proyek Jalan Tol Cipali, Majalengka.'],
          ['tahun' => '2018', 'title' => 'Ekspansi keluar Pulau Jawa',           'img' => 'way apu/way apu 1.jpg',
           'text' => 'Berkontribusi pada Proyek Strategis Nasional: Jalan Tol Trans Sumatera (JTTS) dan pembangunan pabrik di Pulau Sumba, NTT.'],
          ['tahun' => '2020', 'title' => 'Bergabung dengan Hutama Karya Group',  'img' => 'cl-1.png', 'logo' => true,
           'text' => 'Agustus 2020 resmi bergabung ke Hutama Karya Group melalui penyertaan saham mayoritas PT HAKAASTON, anak perusahaan PT Hutama Karya (Persero).'],
          ['tahun' => '2023', 'title' => 'Anak perusahaan HKI',                  'img' => 'I-girder 3.jpeg',
           'text' => 'Maret 2023, PT Hutama Karya Infrastruktur (HKI) mengambil alih saham mayoritas sebesar 85%.'],
      ];
      $pesan = [
          ['label' => 'Tokopedia',       'sub' => 'Toko resmi HKSIS',         'href' => 'https://www.tokopedia.com/semenindogreensentosa'],
          ['label' => 'Shopee',          'sub' => 'Toko resmi HKSIS',         'href' => 'https://shopee.co.id/semenindogreensentosa?categoryId=100636&entryPoint=ShopByPDP&itemId=25225600547'],
          ['label' => 'WhatsApp',        'sub' => 'Hubungi tim penjualan',    'href' => Site::wa('Halo HKSIS, saya ingin memesan beton untuk proyek saya.')],
          ['label' => 'Company Profile', 'sub' => 'Unduh profil perusahaan',  'href' => 'https://drive.google.com/file/d/1FcEhhCbO1OE1wzPxVSlkPDAMrEbm2SAZ/view'],
      ];
  @endphp
  <section class="jr" id="perjalanan" aria-labelledby="jr-title">
    <div class="wrap">
      <div class="kicker jr-kick">Perjalanan HKSIS</div>
      <h2 class="jr-title" id="jr-title">Tumbuh bersama <strong>infrastruktur Indonesia</strong> sejak 2012</h2>

      <ol class="jr-list">
        @foreach ($tonggak as $t)
          <li class="jr-card">
            <div class="jr-photo {{ !empty($t['logo']) ? 'is-logo' : '' }}">
              <img src="{{ Site::asset($t['img']) }}" alt="{{ $t['title'] }}" loading="lazy">
              <span class="jr-year">{{ $t['tahun'] }}</span>
            </div>
            <div class="jr-text">
              <h3>{{ $t['title'] }}</h3>
              <p>{{ $t['text'] }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </div>
  </section>

  <section class="jr-order" aria-label="Pesan beton HKSIS">
    <div class="wrap">
      <h3>Siap berdiskusi atau memesan?</h3>
      <div class="jr-order-grid">
        @foreach ($pesan as $p)
          <a href="{{ $p['href'] }}" target="_blank" rel="noopener noreferrer">
            <b>{{ $p['label'] }}</b>
            <span>{{ $p['sub'] }}</span>
            <i aria-hidden="true">→</i>
          </a>
        @endforeach
      </div>
    </div>
  </section>
  

  @include('partials.peta-leaflet')

  {{-- ============ CTA ============ --}}
  <section class="home-cta" aria-labelledby="cta-title">
    <div class="wrap home-cta-inner">
      <div>
        <h2 id="cta-title">Siap memulai proyek Anda bersama HKSIS?</h2>
        <p>Ceritakan kebutuhan Anda, tim kami akan membantu memilih produk dan jadwal pengiriman yang tepat.</p>
      </div>
      <div class="home-hero-actions">
        <a class="btn btn-red" href="{{ Site::wa('Halo HKSIS, saya ingin berkonsultasi tentang kebutuhan beton proyek saya.') }}" target="_blank" rel="noopener noreferrer">Hubungi via WhatsApp</a>
        <a class="btn btn-ghost" href="https://drive.google.com/file/d/1FcEhhCbO1OE1wzPxVSlkPDAMrEbm2SAZ/view" target="_blank" rel="noopener noreferrer">Unduh Company Profile ↗</a>
      </div>
    </div>
  </section>

</main>

{{-- Dialog video profil perusahaan (kanal YouTube resmi) --}}
<div class="video-modal" id="profile-modal" aria-hidden="true">
  <div class="video-modal-box" role="dialog" aria-modal="true" aria-label="Video profil HKSIS">
    <button class="video-modal-close" type="button" id="close-profile" aria-label="Tutup video">×</button>
    <div class="video-frame">
      <iframe id="profile-frame" title="Video profil HKSIS"
        data-src="https://www.youtube-nocookie.com/embed/videoseries?list=UUHa1aybYZKEhMd3CSyQqO5g&autoplay=1&rel=0"
        allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
    </div>
  </div>
</div>
@endsection
