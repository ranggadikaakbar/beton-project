// Beranda: kontrol video latar dan dialog video profil.
(() => {
    // Header: transparan di atas video, jadi putih setelah di-scroll.
  const topbar = document.querySelector('.topbar');
  if (topbar) {
    const syncHeader = () => topbar.classList.toggle('is-solid', window.scrollY > 40);
    window.addEventListener('scroll', syncHeader, { passive: true });
    syncHeader();

      // Accordion "Mengapa HKSIS": satu item terbuka pada satu waktu.
  const acc = document.getElementById('why-acc');
  if (acc) {
    const items = [...acc.querySelectorAll('.acc-item')];
    items.forEach((item) => {
      item.querySelector('.acc-head').addEventListener('click', () => {
        const willOpen = !item.classList.contains('is-open');
        items.forEach((it) => {
          it.classList.remove('is-open');
          it.querySelector('.acc-head').setAttribute('aria-expanded', 'false');
        });
        if (willOpen) {
          item.classList.add('is-open');
          item.querySelector('.acc-head').setAttribute('aria-expanded', 'true');
        }
      });
    });
  }

  // Karakter naik ke posisi saat bagian ini terlihat di layar.
  const stage = document.getElementById('why-stage');
  if (stage) {
    if ('IntersectionObserver' in window) {
      new IntersectionObserver((entries, obs) => {
        if (entries.some((e) => e.isIntersecting)) { stage.classList.add('is-in'); obs.disconnect(); }
      }, { threshold: 0.25 }).observe(stage);
    } else {
      stage.classList.add('is-in');
    }
  }
  }
  const video = document.getElementById('hero-video');
  const toggle = document.getElementById('video-toggle');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  // Hormati pengguna yang meminta animasi dikurangi.
  if (video && reduceMotion.matches) video.pause();

  if (video && toggle) {
    const sync = () => {
      const paused = video.paused;
      toggle.setAttribute('aria-pressed', String(paused));
      toggle.setAttribute('aria-label', paused ? 'Putar video latar' : 'Jeda video latar');
      toggle.classList.toggle('is-paused', paused);
    };
    toggle.addEventListener('click', () => {
      if (video.paused) video.play(); else video.pause();
      sync();
    });
    sync();
  }

  const modal = document.getElementById('profile-modal');
  const frame = document.getElementById('profile-frame');
  const openBtn = document.getElementById('open-profile');
  const closeBtn = document.getElementById('close-profile');
  if (!modal || !frame || !openBtn) return;

  const open = () => {
    frame.src = frame.dataset.src;           // video baru dimuat saat dibuka
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    if (video) video.pause();
    closeBtn.focus();
  };

  const close = () => {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    frame.removeAttribute('src');            // hentikan video
    if (video && !reduceMotion.matches) video.play().catch(() => {});
    openBtn.focus();
  };

  openBtn.addEventListener('click', open);
  closeBtn.addEventListener('click', close);
  modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('open')) close();
  });
})();

// Hero: slogan ganti otomatis dengan efek fade.
(() => {
  const h1 = document.getElementById('home-title');
  if (!h1 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const slogans = [
    'Beton yang <em>membangun</em> negeri.',
    'Kokoh dari <em>pabrik</em>, tepat di proyek.',
    'Infrastruktur <em>kuat</em> dimulai dari beton.',
    'Inovasi <em>hijau</em> untuk konstruksi.',
    'Presisi <em>pracetak</em>, cepat terpasang.',
    'Spirit of <em>Greenovation</em>.',
  ];
  let i = 0;

  setInterval(() => {
    if (document.hidden) return;          // jangan ganti kalau tab lagi nggak dibuka
    h1.classList.add('is-fading');        // fade out
    setTimeout(() => {
      i = (i + 1) % slogans.length;
      h1.innerHTML = slogans[i];          // ganti teks saat sudah transparan
      h1.classList.remove('is-fading');   // fade in
    }, 600);
  }, 7000);                               // ganti tiap 5 detik
})();

// Proyek: carousel besar dengan autoplay (progress bar = penghitung waktu).
(() => {
  const root = document.getElementById('pc');
  if (!root) return;

  const slides = [...root.querySelectorAll('.pc-slide')];
  const tabs = [...root.querySelectorAll('.pc-tab')];
  const cur = document.getElementById('pc-cur');
  const prev = document.getElementById('pc-prev');
  const next = document.getElementById('pc-next');
  let now = 0;

  function go(n) {
    now = (n + slides.length) % slides.length;
    slides.forEach((s, i) => {
      s.classList.toggle('is-active', i === now);
      s.setAttribute('aria-hidden', i === now ? 'false' : 'true');
    });
    tabs.forEach((t) => { t.classList.remove('is-active'); t.setAttribute('aria-selected', 'false'); });
    void tabs[now].offsetWidth;                 // restart animasi progress
    tabs[now].classList.add('is-active');
    tabs[now].setAttribute('aria-selected', 'true');
    cur.textContent = String(now + 1).padStart(2, '0');
  }

  // Progress selesai -> pindah ke proyek berikutnya.
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => go(i));
    t.addEventListener('animationend', () => { if (t.classList.contains('is-active')) go(now + 1); });
  });
  prev.addEventListener('click', () => go(now - 1));
  next.addEventListener('click', () => go(now + 1));

  // Berhenti saat kursor di atas carousel / ada fokus keyboard.
  const pause = (on) => root.classList.toggle('is-paused', on);
  root.addEventListener('mouseenter', () => pause(true));
  root.addEventListener('mouseleave', () => pause(false));
  root.addEventListener('focusin', () => pause(true));
  root.addEventListener('focusout', () => pause(false));

  // Geser di HP.
  let x0 = null;
  const vp = root.querySelector('.pc-viewport');
  vp.addEventListener('pointerdown', (e) => { x0 = e.clientX; });
  vp.addEventListener('pointerup', (e) => {
    if (x0 === null) return;
    const dx = e.clientX - x0; x0 = null;
    if (Math.abs(dx) > 50) go(now + (dx < 0 ? 1 : -1));
  });

  go(0);
})();

// Mengapa HKSIS: kartu yang bisa dibuka-tutup.
(() => {
  const list = document.getElementById('why3');
  if (!list) return;
  const items = [...list.querySelectorAll('.w-item')];

  const setOpen = (item, open) => {
    item.classList.toggle('is-open', open);
    item.querySelector('.w-row').setAttribute('aria-expanded', String(open));
  };

  items.forEach((item) => {
    item.querySelector('.w-row').addEventListener('click', () => {
      items.forEach((it) => setOpen(it, it === item));   // satu kartu terbuka pada satu waktu
    });
    item.querySelector('.w-close').addEventListener('click', () => {
      setOpen(item, false);
      item.querySelector('.w-row').focus();
    });
  });
})();

// Solusi: panah menggeser carousel satu kartu.
(() => {
  const track = document.getElementById('sc-track');
  if (!track) return;
  const prev = document.getElementById('sc-prev');
  const next = document.getElementById('sc-next');

  const step = () => {
    const card = track.querySelector('.sc-card');
    return card ? card.getBoundingClientRect().width + 16 : 300;
  };
  const sync = () => {
    prev.disabled = track.scrollLeft <= 4;
    next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
  };

  prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
  next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
  track.addEventListener('scroll', sync, { passive: true });
  window.addEventListener('resize', sync);
  sync();
})();

// Banner pernyataan: siluet muncul saat banner masuk layar.
(() => {
  const band = document.querySelector('.band');
  if (!band) return;
  // Tanpa IntersectionObserver atau dengan "reduce motion": langsung tampil, tanpa animasi.
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  band.classList.add('is-ready');           // sembunyikan dulu
  const io = new IntersectionObserver((entries) => {
    if (entries.some((e) => e.isIntersecting)) {
      band.classList.add('is-in');          // munculkan
      io.disconnect();                      // cukup sekali
    }
  }, { threshold: 0.4 });
  io.observe(band);
})();