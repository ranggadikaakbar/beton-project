// Efek muncul: fade + naik halus saat elemen masuk layar.
(() => {
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Muncul sendiri-sendiri
  const tunggal = [
    '.home-head', '.hub-lead', '.why3-title', '.sc-head', '.sc-track', '.proyek-head', '.pc', '.proyek-more', '.jr-kick', '.jr-title', '.jr-order h3', '.res-kick', '.res-title', '.res-marquee',
  ];
  // Anak-anaknya muncul bergantian
  const kelompok = ['.hub-grid', '.w-list', '.sc-proof', '.jr-list', '.jr-order-grid', '.mt-grid'];

  const sudah = new WeakSet();
  const siapkan = (el, delay = 0) => {
    if (sudah.has(el)) return false;
    sudah.add(el);
    el.classList.add('reveal');
    if (delay) el.style.transitionDelay = delay + 'ms';
    return true;
  };
  const tampil = (el) => {
    el.classList.add('is-shown');
    const lama = 1100 + (parseInt(el.style.transitionDelay, 10) || 0);
    // Setelah selesai, lepas kelasnya supaya transisi hover bawaan elemen kembali normal.
    setTimeout(() => { el.classList.remove('reveal', 'is-shown'); el.style.transitionDelay = ''; }, lama);
  };

  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      io.unobserve(e.target);
      tampil(e.target);
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll(tunggal.join(',') + ',[data-reveal]').forEach((el) => { if (siapkan(el)) io.observe(el); });
  kelompok.forEach((sel) => document.querySelectorAll(sel).forEach((grup) => {
    [...grup.children].forEach((el, i) => { if (siapkan(el, (i % 4) * 100)) io.observe(el); });
  }));
})();