@extends('layouts.app')

@section('title', 'Pilih Produk Precast')

@push('scripts')
  <script src="{{ asset('js/wheel-carousel.js') }}" defer></script>
@endpush

@section('content')

    <main>
      <section class="products pick-page">
        <div class="wrap">
          <a class="back-link" href="{{ url('/precast') }}#produk">← Kembali ke katalog</a>

          <div class="section-head">
            <div>
              <div class="section-kicker">Pilih Produk</div>
              <h2>Geser untuk memilih produk precast</h2>
            </div>
            <p class="section-note">
              Scroll mouse atau geser untuk melihat produk. Klik brosur di tengah
              untuk membuka brosur lengkapnya.
            </p>
          </div>

          <div class="wheel-carousel" id="wheel-carousel" aria-label="Carousel brosur produk">
            <div class="wheel-stage">
              @foreach ($products as $product)
                <a
                  class="wheel-item"
                  href="{{ $product->drive_url ?? '#' }}"
                  target="_blank"
                  rel="noopener noreferrer"
                  data-name="{{ $product->name }}"
                  aria-label="{{ $product->name }}"
                >
                  <img src="{{ asset('images/' . $product->image) }}" alt="Brosur {{ $product->name }}" draggable="false" loading="lazy">
                </a>
              @endforeach
            </div>
            <button class="wheel-btn wheel-prev" type="button" aria-label="Sebelumnya">‹</button>
            <button class="wheel-btn wheel-next" type="button" aria-label="Berikutnya">›</button>
            <p class="wheel-caption" id="wheel-caption"></p>
            <div class="wheel-dots" id="wheel-dots" aria-label="Posisi brosur"></div>
          </div>
        </div>
      </section>
    </main>

    @endsection