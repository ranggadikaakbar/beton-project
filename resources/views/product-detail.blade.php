@extends('layouts.app')

@section('title', $product->name)
@section('description', \Illuminate\Support\Str::limit(($product->detail['tagline'] ?? '') . ' ' . ($product->detail['intro'] ?? ''), 155))
@section('og-image', asset('images/' . rawurlencode($product->image)))
@section('body-class', 'is-detail')

@php
    use App\Support\Site;

    $d = $product->detail ?? [];
    $isReadymix = $product->category === 'readymix';
    $groupLabels = [
        'fondasi' => 'Fondasi', 'jembatan' => 'Jembatan', 'drainase' => 'Drainase',
        'jalan' => 'Jalan', 'lantai' => 'Pelat Lantai', 'pantai' => 'Pelindung Pantai',
    ];
    $kicker = $isReadymix ? 'Beton Siap Pakai' : ($groupLabels[$product->group] ?? 'Beton Pracetak');
    $wa = Site::wa('Halo HKSIS, saya tertarik dengan ' . $product->name . '. Mohon info penawaran dan datasheet teknisnya.');
    $waDatasheet = Site::wa('Halo HKSIS, saya ingin meminta datasheet teknis ' . $product->name . '.');
@endphp

@section('content')
<main class="dt">

  {{-- ============ HERO ============ --}}
  <section class="dt-hero">
    <div class="wrap dt-hero-inner">
      <div class="dt-hero-copy">
        <nav class="dt-crumb" aria-label="Breadcrumb">
          <a href="{{ url('/') }}">Beranda</a>
          <span aria-hidden="true">/</span>
          <a href="{{ route($product->category) }}">{{ $isReadymix ? 'Ready Mix' : 'Precast' }}</a>
          <span aria-hidden="true">/</span>
          <span aria-current="page">{{ $product->name }}</span>
        </nav>

        <div class="kicker">{{ $kicker }}</div>
        <h1>{{ $product->name }}</h1>
        @if (!empty($d['tagline']))
          <p class="dt-tagline">{{ $d['tagline'] }}</p>
        @endif
        @if (!empty($d['intro']))
          <p class="dt-intro">{{ $d['intro'] }}</p>
        @endif

        <div class="dt-actions">
          <a class="btn btn-red" href="{{ $wa }}" target="_blank" rel="noopener noreferrer">Minta Penawaran</a>
          @if ($product->drive_url)
            <a class="btn btn-outline" href="{{ $product->drive_url }}" target="_blank" rel="noopener noreferrer">Lihat Brosur ↗</a>
          @endif
        </div>
      </div>

      {{-- Hanya bagian atas brosur yang tampil di sini (judul + foto produk), tabel teknis tidak ikut terlihat. --}}
      <div class="dt-hero-media">
        @if ($product->drive_url)
          <a href="{{ $product->drive_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka brosur {{ $product->name }}">
            <img src="{{ asset('images/' . $product->image) }}" alt="Brosur {{ $product->name }}">
            <span class="dt-media-tag">Buka brosur lengkap ↗</span>
          </a>
        @else
          <img src="{{ asset('images/' . $product->image) }}" alt="Brosur {{ $product->name }}">
        @endif
      </div>
    </div>
  </section>

  {{-- ============ KEUNGGULAN ============ --}}
  @if (!empty($d['benefits']))
    <section class="dt-section">
      <div class="wrap">
        <div class="kicker">Keunggulan</div>
        <h2>Mengapa memilih {{ $product->name }} HKSIS</h2>

        <div class="dt-benefits">
          @foreach ($d['benefits'] as $benefit)
            <article class="dt-benefit">
              <span class="dt-benefit-no" aria-hidden="true">{{ $loop->iteration }}</span>
              <h3>{{ $benefit['title'] }}</h3>
              <p>{{ $benefit['text'] }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ APLIKASI + PILIHAN ============ --}}
  @if (!empty($d['applications']))
    <section class="dt-section dt-cream">
      <div class="wrap dt-two">
        <div>
          <div class="kicker">Aplikasi</div>
          <h2>Cocok untuk</h2>
          <ul class="dt-apps">
            @foreach ($d['applications'] as $app)
              <li>{{ $app }}</li>
            @endforeach
          </ul>
        </div>

        <div class="dt-options">
          <div class="kicker">Pilihan Tersedia</div>
          <h2>Disesuaikan dengan proyek Anda</h2>
          @if (!empty($d['highlights']))
            <div class="dt-chips">
              @foreach ($d['highlights'] as $chip)
                <span>{{ $chip }}</span>
              @endforeach
            </div>
          @endif
          <p>Konfigurasi lengkap dan data teknis kami sampaikan langsung oleh tim sales sesuai kebutuhan desain Anda.</p>
          <a class="btn btn-green" href="{{ $waDatasheet }}" target="_blank" rel="noopener noreferrer">Minta Datasheet Teknis</a>
        </div>
      </div>
    </section>
  @endif

  {{-- ============ STANDAR ============ --}}
  @if (!empty($d['standards']))
    <section class="dt-section dt-standards">
      <div class="wrap">
        <div class="kicker">Mengacu pada</div>
        <ul class="dt-badges">
          @foreach ($d['standards'] as $std)
            <li>{{ $std }}</li>
          @endforeach
        </ul>
      </div>
    </section>
  @endif

  {{-- ============ PRODUK LAIN ============ --}}
  @if ($related->isNotEmpty())
    <section class="dt-section">
      <div class="wrap">
        <div class="kicker">Jelajahi Lebih Lanjut</div>
        <h2>Produk lain dari HKSIS</h2>

        <div class="dt-related">
          @foreach ($related as $item)
            <a class="dt-rel-card" href="{{ route($item->category . '.show', $item->slug) }}">
              <div class="dt-rel-img">
                <img src="{{ asset('images/' . $item->image) }}" alt="" loading="lazy">
              </div>
              <h3>{{ $item->name }}</h3>
              @if (!empty($item->detail['tagline']))
                <p>{{ $item->detail['tagline'] }}</p>
              @endif
              <span>Lihat produk →</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  {{-- ============ CTA ============ --}}
  <section class="home-cta">
    <div class="wrap home-cta-inner">
      <div>
        <h2>Butuh penawaran untuk {{ $product->name }}?</h2>
        <p>Tim kami siap membantu menghitung kebutuhan dan menjadwalkan pengiriman ke lokasi proyek Anda.</p>
      </div>
      <div class="home-hero-actions">
        <a class="btn btn-red" href="{{ $wa }}" target="_blank" rel="noopener noreferrer">Tanya via WhatsApp</a>
        <a class="btn btn-ghost" href="tel:+6281541314515">Telepon 0815 4131 4515</a>
      </div>
    </div>
  </section>

</main>
@endsection
