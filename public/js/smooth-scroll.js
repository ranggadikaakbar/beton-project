// Scroll halus di semua halaman (pakai Lenis).
(() => {
  // Orang yang matiin animasi di sistemnya tetap pakai scroll biasa.
  if (typeof Lenis === 'undefined' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const lenis = new Lenis({
    lerp: 0.085,          // makin kecil makin licin/lambat (coba 0.06 - 0.12)
    wheelMultiplier: 0.9, // makin kecil makin pelan tiap putaran roda
  });
  window.lenis = lenis;

  const raf = (time) => { lenis.raf(time); requestAnimationFrame(raf); };
  requestAnimationFrame(raf);

  // Link anchor di halaman yang sama (#solusi, #lokasi, dst.) ikut meluncur halus.
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (!a) return;
    const url = new URL(a.href, location.href);
    if (url.pathname !== location.pathname || url.hash.length < 2) return;
    const target = document.querySelector(url.hash);
    if (!target) return;
    e.preventDefault();
    lenis.scrollTo(target, { offset: -80 }); // -80 = tinggi header, biar judul nggak ketutup
    history.pushState(null, '', url.hash);
  });
})();