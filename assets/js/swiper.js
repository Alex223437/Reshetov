document.addEventListener('DOMContentLoaded', () => {
  const gallerySlider = new Swiper('.gallery__slider', {
    loop: true,
    speed: 600,
    slidesPerView: 1,
    spaceBetween: 0,
    
    // Включаем точки
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
      type: 'bullets',
    },

    // Включаем стрелки
    navigation: {
      nextEl: '.gallery-nav--next',
      prevEl: '.gallery-nav--prev',
    },
  });
});