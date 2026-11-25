@extends('layouts.app')

@section('title', 'Produk Precast')
@section('description', 'Beton precast PT Semen Indogreen Sentosa: tiang pancang, girder, box culvert, kanstin, tetrapod, dan lainnya untuk infrastruktur masa depan.')
@section('body-class', 'is-list')
@push('scripts')
  <script src="{{ asset('js/filter.js') }}" defer></script>
@endpush

@section('content')

    <main>
      <section class="hero" aria-labelledby="hero-title">
        <div class="wrap hero-inner">
          <div class="hero-copy">
            <div class="eyebrow">Precast · HKSIS</div>
            <h1 id="hero-title">Solusi precast untuk infrastruktur masa depan.</h1>
            <p>
              Dibuat dengan presisi di pabrik, dipasang lebih cepat di lokasi.
              Temukan solusi beton pracetak yang tepat untuk proyek Anda.
            </p>
            <a class="hero-link" href="{{ url('/precast/pilih') }}">
              Jelajahi Produk <span aria-hidden="true">→</span>
            </a>
          </div>

          <div class="hero-visual" aria-hidden="true">
            <img src="{{ \App\Support\Site::asset('i-girder.png') }}" alt="">
          </div>
        </div>
      </section>

      <div class="stripe" aria-hidden="true"></div>

      <section class="products" id="produk" aria-labelledby="products-title">
        <div class="wrap">
          <div class="section-head">
            <div>
              <div class="section-kicker">Katalog Produk</div>
              <h2 id="products-title">Pilih produk precast Anda</h2>
            </div>

            <div class="section-side">
              <p class="section-note">   
                Pilih Lihat Detail untuk mengenal keunggulan tiap produk, atau klik
                gambar untuk membuka brosurnya.
              </p>
            </div>
          </div>
                    @php
            $labels = [
              'fondasi'  => 'Fondasi',
              'jembatan' => 'Jembatan',
              'drainase' => 'Drainase',
              'jalan'    => 'Jalan',
              'lantai'   => 'Pelat Lantai',
              'pantai'   => 'Pelindung Pantai',
            ];
            $groups = $products->pluck('group')->filter()->unique();
          @endphp

          <div class="filter-bar" role="group" aria-label="Filter produk berdasarkan kelompok">
            <button type="button" class="filter-btn is-active" data-filter="all" aria-pressed="true">Semua</button>
            @foreach ($groups as $group)
              <button type="button" class="filter-btn" data-filter="{{ $group }}" aria-pressed="false">
                {{ $labels[$group] ?? ucfirst($group) }}
              </button>
            @endforeach
          </div>
          

          <!-- Add, remove, or reorder product entries here. -->
          <div class="gallery" aria-label="Galeri brosur produk">
            @foreach ($products as $product)
    <article class="product-entry" data-group="{{ $product->group }}">
    @if ($product->drive_url)
      <a
        class="brochure"
        href="{{ $product->drive_url }}"
        target="_blank"
        rel="noopener noreferrer"
        data-title="{{ $product->name }}"
        aria-label="Lihat brosur {{ $product->name }} dalam layar penuh"
      >
        <img
          src="{{ asset('images/' . $product->image) }}"
          alt="Brosur {{ $product->name }}"
          draggable="false"
          loading="lazy"
        >
        <span class="hint" aria-hidden="true">Lihat layar penuh ↗</span>
      </a>
    @else
      <button
        class="brochure"
        type="button"
        data-title="{{ $product->name }}"
        aria-label="Lihat brosur {{ $product->name }} dalam layar penuh"
      >
        <img
          src="{{ asset('images/' . $product->image) }}"
          alt="Brosur {{ $product->name }}"
          draggable="false"
          loading="lazy"
        >
        <span class="hint" aria-hidden="true">Lihat layar penuh ↗</span>
      </button>
    @endif

    <div class="entry-text">
      <h3>{{ $product->name }}</h3>
      @if (!empty($product->detail['tagline']))
        <p>{{ $product->detail['tagline'] }}</p>
      @endif
    </div>

    <a class="detail-button" href="{{ route('precast.show', $product->slug) }}" aria-label="Lihat detail {{ $product->name }}">
      Lihat Detail <span aria-hidden="true">→</span>
    </a>
  </article>
@endforeach
          </div>
        </div>
      </section>
    </main>
@endsection
