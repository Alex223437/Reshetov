document.addEventListener('DOMContentLoaded', () => {
  const burgerBtn = document.querySelector('.header__burger');
  const closeBtn = document.querySelector('.mobile-menu__close');
  const mobileMenu = document.querySelector('.mobile-menu');
  const html = document.documentElement;

  function toggleMenu() {
    mobileMenu.classList.toggle('is-open');
    const isOpen = mobileMenu.classList.contains('is-open');

    document.body.style.overflow = isOpen ? 'hidden' : '';
    html.style.overflow = isOpen ? 'hidden' : '';
  }

  if(burgerBtn) burgerBtn.addEventListener('click', toggleMenu);
  if(closeBtn) closeBtn.addEventListener('click', toggleMenu);
});