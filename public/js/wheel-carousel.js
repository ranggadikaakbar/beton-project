const wheelRoot = document.getElementById('wheel-carousel');

if (wheelRoot) {
  const items = Array.from(wheelRoot.querySelectorAll('.wheel-item'));
  const caption = document.getElementById('wheel-caption');
  const dotsBox = document.getElementById('wheel-dots');
  const total = items.length;
  let active = 0;
  let locked = false;

  // Dot penanda posisi.
  const dots = items.map((el, i) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'wheel-dot';
    b.setAttribute('aria-label', el.dataset.name);
    b.addEventListener('click', () => goTo(i));
    dotsBox.appendChild(b);
    return b;
  });

  function render() {
    items.forEach((el, i) => {
      // Jarak melingkar: brosur terakhir tampil di sebelah kiri brosur pertama.
      let d = i - active;
      if (d > total / 2) d -= total;
      if (d < -total / 2) d += total;
      const abs = Math.abs(d);

      el.style.transform =
        `translateX(calc(-50% + ${d * 58}%)) scale(${1 - Math.min(abs, 3) * 0.14}) rotateY(${d * -18}deg)`;
      el.style.opacity = abs > 3 ? 0 : 1 - abs * 0.22;
      el.style.zIndex = 10 - abs;
      el.style.pointerEvents = abs > 3 ? 'none' : 'auto';
    });

    caption.textContent = items[active].dataset.name;
    dots.forEach((d, i) => d.classList.toggle('active', i === active));
  }

  // Looping: setelah yang terakhir kembali ke yang pertama, dan sebaliknya.
  function goTo(i) {
    active = (i + total) % total;
    render();
  }

  // Scroll mouse menggeser carousel tanpa ujung.
  wheelRoot.addEventListener('wheel', (e) => {
    const delta = Math.abs(e.deltaY) > Math.abs(e.deltaX) ? e.deltaY : e.deltaX;
    const dir = delta > 0 ? 1 : -1;

    e.preventDefault();
    if (locked) return;
    locked = true;
    goTo(active + dir);
    setTimeout(() => { locked = false; }, 350);
  }, { passive: false });

  // Klik brosur di samping = jadikan tengah. Klik yang di tengah = buka link.
  items.forEach((el, i) => {
    el.addEventListener('click', (e) => {
      if (i !== active) {
        e.preventDefault();
        goTo(i);
      }
    });
  });

  wheelRoot.querySelector('.wheel-prev').addEventListener('click', () => goTo(active - 1));
  wheelRoot.querySelector('.wheel-next').addEventListener('click', () => goTo(active + 1));

  // Geser di HP.
  let startX = 0;
  wheelRoot.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
  wheelRoot.addEventListener('touchend', (e) => {
    const diff = startX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 40) goTo(active + (diff > 0 ? 1 : -1));
  });

  render();
}