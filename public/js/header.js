// Responsive navigation and dropdown menus.
const header = document.querySelector('.topbar');
const navToggle = document.getElementById('nav-toggle');
const siteNav = document.getElementById('site-nav');
const menuButtons = [...document.querySelectorAll('.nav-trigger')];
const desktopNavigation = window.matchMedia('(min-width: 1281px)');

function setMenu(button, open) {
  button.closest('.has-menu').classList.toggle('is-open', open);
  button.setAttribute('aria-expanded', String(open));
}

function closeMenus(except = null) {
  menuButtons.forEach((button) => {
    if (button !== except) setMenu(button, false);
  });
}

function setNavigation(open) {
  siteNav.classList.toggle('is-open', open);
  navToggle.setAttribute('aria-expanded', String(open));
  navToggle.setAttribute(
    'aria-label',
    open ? 'Tutup menu navigasi' : 'Buka menu navigasi'
  );

  if (!open) closeMenus();
}

navToggle.addEventListener('click', () => {
  setNavigation(!siteNav.classList.contains('is-open'));
});

menuButtons.forEach((button) => {
  button.addEventListener('click', () => {
    const willOpen = button.getAttribute('aria-expanded') !== 'true';
    closeMenus(button);
    setMenu(button, willOpen);
  });

  const menuItem = button.closest('.has-menu');
  menuItem.addEventListener('mouseenter', () => {
    if (!desktopNavigation.matches) return;
    closeMenus(button);
    setMenu(button, true);
  });
  menuItem.addEventListener('mouseleave', () => {
    if (desktopNavigation.matches) setMenu(button, false);
  });
});

document.addEventListener('click', (event) => {
  if (!header.contains(event.target)) {
    closeMenus();
    setNavigation(false);
  }
});

siteNav.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => setNavigation(false));
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;

  const openButton = menuButtons.find((button) => {
    return button.getAttribute('aria-expanded') === 'true';
  });

  if (openButton) {
    closeMenus();
    openButton.focus();
  } else if (siteNav.classList.contains('is-open')) {
    setNavigation(false);
    navToggle.focus();
  }
});

window.addEventListener('resize', () => {
  if (window.innerWidth > 1280) setNavigation(false);
});

// Klik logo: gulir halus ke paling atas.
const brandLink = document.querySelector('.brand');

if (brandLink) {
  brandLink.addEventListener('click', (event) => {
    // Hanya untuk link anchor (#home). Link ke halaman lain dibiarkan jalan normal.
    if (!brandLink.getAttribute('href').startsWith('#')) return;

    event.preventDefault();

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });

    // Tutup menu yang lagi terbuka (versi HP).
    setNavigation(false);
  });
}
