<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2a2d17">
          <script>
      (() => {
        const nav = performance.getEntriesByType('navigation')[0];
        if (!nav || nav.type !== 'reload') return;       // hanya saat refresh

        if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
        if (location.hash) history.replaceState(null, '', location.pathname + location.search);

        const keAtas = () => {
          window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
          if (window.lenis) window.lenis.scrollTo(0, { immediate: true, force: true });
        };
        keAtas();
        document.addEventListener('DOMContentLoaded', keAtas);
        window.addEventListener('load', () => { keAtas(); setTimeout(keAtas, 150); });

        // Saat pindah halaman, kembalikan ke normal supaya tombol Back tetap mengingat posisi.
        window.addEventListener('pagehide', () => { history.scrollRestoration = 'auto'; });
      })();
    </script>
    <title>@yield('title') | PT Semen Indogreen Sentosa</title>
    <meta name="description" content="@yield('description', 'Beton ready mix dan precast PT Semen Indogreen Sentosa, member of Hutama Karya Group.')">

    {{-- Preview saat link dibagikan (WhatsApp, Facebook, LinkedIn) --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="PT Semen Indogreen Sentosa">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="@yield('title') | PT Semen Indogreen Sentosa">
    <meta property="og:description" content="@yield('description', 'Beton ready mix dan precast PT Semen Indogreen Sentosa, member of Hutama Karya Group.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og-image', asset('images/hksis-logo.png'))">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/brand.css') }}">
    <script src="{{ asset('js/header.js') }}" defer></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.css">
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
    <script src="{{ asset('js/smooth-scroll.js') }}" defer></script>
        <script src="{{ asset('js/reveal.js') }}" defer></script>
    @stack('scripts')
  </head>

  <body class="@yield('body-class')">
    @include('partials.header')

    @yield('content')

    @include('partials.footer')
        <nav class="float-social" aria-label="Media sosial HKSIS">
      <a href="https://www.instagram.com/semenindogreensentosa/" target="_blank" rel="noopener noreferrer" aria-label="Instagram HKSIS" title="Instagram"><svg aria-hidden="true"><use href="#icon-instagram"/></svg></a>
      <a href="https://www.facebook.com/ptsemenindogreen/" target="_blank" rel="noopener noreferrer" aria-label="Facebook HKSIS" title="Facebook"><svg aria-hidden="true"><use href="#icon-facebook"/></svg></a>
      <a href="https://www.linkedin.com/company/pt-semen-indogreen-sentosa/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn HKSIS" title="LinkedIn"><svg aria-hidden="true"><use href="#icon-linkedin"/></svg></a>
      <a href="https://www.youtube.com/channel/UCHa1aybYZKEhMd3CSyQqO5g" target="_blank" rel="noopener noreferrer" aria-label="YouTube HKSIS" title="YouTube"><svg aria-hidden="true"><use href="#icon-youtube"/></svg></a>
    </nav>
        <div class="cookie" id="cookie" role="dialog" aria-label="Pemberitahuan cookie" hidden>
      <p><strong>Kami menggunakan cookie.</strong> Cookie dipakai agar situs berjalan dengan baik dan membantu kami memahami penggunaan situs ini.</p>
      <div class="cookie-aksi">
        <button class="cookie-btn is-main" type="button" data-cookie="accepted">Terima</button>
        <button class="cookie-btn" type="button" data-cookie="declined">Tolak</button>
      </div>
    </div>
    <script>
      (() => {
        const box = document.getElementById('cookie');
        if (!box) return;
        const KEY = 'hksis-cookie';
        let saved = null;
        try { saved = localStorage.getItem(KEY); } catch (e) {}
        if (saved) return;                     // sudah pernah memilih
        box.hidden = false;
        box.querySelectorAll('[data-cookie]').forEach((b) => b.addEventListener('click', () => {
          try { localStorage.setItem(KEY, b.dataset.cookie); } catch (e) {}
          box.hidden = true;
        }));
      })();
    </script>
  </body>
</html>
