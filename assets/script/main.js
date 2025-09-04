// Smooth reveal of hero-content from the left
(() => {
  const heroContent = document.querySelector('.hero-content');
  if (!heroContent) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced) {
    heroContent.classList.add('is-visible');
    return;
  }

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        heroContent.classList.add('is-visible');
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  observer.observe(heroContent);
})();

// Initialize Reviews Swiper
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Swiper === 'undefined') return;

  new Swiper('.reviews-swiper', {
    loop: true,
    slidesPerView: 1,
    spaceBetween: 24,
    pagination: false,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev'
    },
    autoplay: {
      delay: 5000,
      disableOnInteraction: false
    },
    keyboard: {
      enabled: true
    },
    a11y: {
      enabled: true
    }
  });
});

// Mobile navigation toggle
document.addEventListener('DOMContentLoaded', function(){
  const toggleButton = document.querySelector('.menu-toggle');
  const nav = document.querySelector('nav.site-nav');
  if (!toggleButton || !nav) return;

  const menu = nav.querySelector('#primary-menu');
  const closeOnEsc = (event) => {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
      toggle(false);
      toggleButton.focus();
    }
  };

  function toggle(forceOpen){
    const willOpen = typeof forceOpen === 'boolean' ? forceOpen : !nav.classList.contains('is-open');
    nav.classList.toggle('is-open', willOpen);
    toggleButton.classList.toggle('is-active', willOpen);
    toggleButton.setAttribute('aria-expanded', String(willOpen));
  }

  toggleButton.addEventListener('click', function(){
    toggle();
  });

  document.addEventListener('keydown', closeOnEsc);

  // Close when clicking outside menu on small screens
  document.addEventListener('click', function(e){
    if (!nav.classList.contains('is-open')) return;
    const clickInside = nav.contains(e.target) || toggleButton.contains(e.target);
    if (!clickInside) toggle(false);
  });

  // Improve focus management when opening
  if (menu) {
    toggleButton.addEventListener('click', function(){
      if (nav.classList.contains('is-open')) {
        const firstLink = menu.querySelector('a');
        if (firstLink) setTimeout(() => firstLink.focus(), 0);
      }
    });
  }
});

