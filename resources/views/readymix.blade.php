@extends('layouts.app')

@section('title', 'Produk Ready Mix')
@section('description', 'Beton ready mix dan SISCepat dari PT Semen Indogreen Sentosa: takaran akurat, mutu terkontrol, dikirim langsung ke lokasi proyek Anda.')
@section('body-class', 'is-list')

@section('content')

    <main>
      <section class="hero" aria-labelledby="hero-title">
        <div class="wrap hero-inner">
          <div class="hero-copy">
            <div class="eyebrow">Ready Mix · HKSIS</div>
            <h1 id="hero-title">Beton ready mix untuk setiap kebutuhan konstruksi.</h1>
            <p>
              Takaran akurat, mutu terkontrol, tiba segar di lokasi proyek.
              Temukan beton siap pakai yang tepat untuk pekerjaan Anda.
            </p>
            <a class="hero-link" href="#produk">
              Jelajahi Produk <span aria-hidden="true">↘</span>
            </a>
          </div>

          <div class="hero-visual" aria-hidden="true">
            <img src="{{ \App\Support\Site::asset('rd1.jpg') }}" alt="">
          </div>
        </div>
      </section>

      <div class="stripe" aria-hidden="true"></div>
        <section class="products" id="produk" aria-labelledby="products-title">
    <div class="wrap">
      <div class="section-head">
        <div>
          <div class="section-kicker">Katalog Produk</div>
          <h2 id="products-title">Pilih produk ready mix Anda</h2>
        </div>
        <p class="section-note">
          Pilih Lihat Detail untuk mengenal keunggulan tiap produk, atau klik
          gambar untuk membuka brosurnya.
        </p>
      </div>

      <div class="gallery" aria-label="Galeri brosur produk">
        @foreach ($products as $product)
  <article class="product-entry">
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

    <a class="detail-button" href="{{ route('readymix.show', $product->slug) }}" aria-label="Lihat detail {{ $product->name }}">
  Lihat Detail <span aria-hidden="true">→</span>
    </a>
  </article>
        @endforeach
    </div>
</div>
</section>
  </main>  
@endsection