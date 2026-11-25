const filterBar = document.querySelector('.filter-bar');

if (filterBar) {
  const buttons = filterBar.querySelectorAll('.filter-btn');
  const entries = document.querySelectorAll('.product-entry');

  function applyFilter(filter) {
    buttons.forEach((b) => {
      const active = b.dataset.filter === filter;
      b.classList.toggle('is-active', active);
      b.setAttribute('aria-pressed', String(active));
    });

    // Sembunyikan kartu yang kelompoknya tidak cocok.
    entries.forEach((entry) => {
      entry.hidden = filter !== 'all' && entry.dataset.group !== filter;
    });
  }

  buttons.forEach((button) => {
    button.addEventListener('click', () => applyFilter(button.dataset.filter));
  });

  // Tautan dari beranda: /precast?kelompok=jembatan#produk
  const wanted = new URLSearchParams(window.location.search).get('kelompok');
  if (wanted && [...buttons].some((b) => b.dataset.filter === wanted)) {
    applyFilter(wanted);
  }
}
