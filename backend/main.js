$(function () {
  const scrollToSection = function (target, hash) {
    const fixedNav = document.querySelector('.jump-nav.is-fixed');
    const offset = fixedNav ? fixedNav.offsetHeight : 0;
    window.scrollTo({
      top: target.getBoundingClientRect().top + window.scrollY - offset,
      behavior: 'smooth'
    });
    history.replaceState(null, '', hash);
  };

  const scrollToTopButton = document.querySelector('.scroll-to-top');
  if (scrollToTopButton) {
    const toggleScrollToTopButton = function () {
      scrollToTopButton.classList.toggle('is-visible', window.scrollY > 400);
    };
    window.addEventListener('scroll', toggleScrollToTopButton, { passive: true });
    scrollToTopButton.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    toggleScrollToTopButton();
  }

  // Keep the section navigation separate from the amenity-image lightbox.
  // This also prevents another click handler from treating the nav link as a popup trigger.
  document.querySelectorAll('.jump-nav a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      const hash = link.getAttribute('href');
      const target = document.querySelector(hash);
      if (!target) return;

      event.preventDefault();
      event.stopImmediatePropagation();
      scrollToSection(target, hash);
    });
  });

  const menuTrigger = document.querySelector('.building-link');
  const siteMenu = document.querySelector('#siteMenu');
  if (menuTrigger && siteMenu && window.bootstrap && window.bootstrap.Offcanvas) {
    const menuInstance = window.bootstrap.Offcanvas.getOrCreateInstance(siteMenu);
    menuTrigger.addEventListener('click', function () {
      menuInstance.show();
    });

    const closeMenu = siteMenu.querySelector('.close-menu');
    if (closeMenu) {
      closeMenu.addEventListener('click', function (event) {
        event.preventDefault();
        menuInstance.hide();
      });
    }

    siteMenu.querySelectorAll('.offcanvas-body a[href^="#"]').forEach(function (link) {
      link.addEventListener('click', function (event) {
        const target = document.querySelector(link.getAttribute('href'));
        if (!target) return;
        event.preventDefault();
        menuInstance.hide();
        window.setTimeout(function () {
          scrollToSection(target, link.getAttribute('href'));
        }, 360);
      });
    });
  }

  new WOW({ animateClass: 'animate__animated', offset: 80 }).init();
  $('.hero-carousel').owlCarousel({
    items: 1,
    loop: true,
    nav: false,
    dots: true,
    autoplay: true,
    autoplayTimeout: 5000,
    autoplayHoverPause: true,
    smartSpeed: 900,
    animateOut: 'fadeOut'
  });
  $('.masterplan-carousel').owlCarousel({ loop: false, margin: 8, nav: true, navText: ['<i class="bi bi-arrow-left" aria-hidden="true"></i>', '<i class="bi bi-arrow-right" aria-hidden="true"></i>'], dots: true, autoplay: false, responsive: { 0: { items: 1 }, 768: { items: 2 } } });
  $('.floorplan-carousel').owlCarousel({ loop: false, margin: 8, nav: true, navText: ['<i class="bi bi-arrow-left" aria-hidden="true"></i>', '<i class="bi bi-arrow-right" aria-hidden="true"></i>'], dots: true, autoplay: false, responsive: { 0: { items: 1 }, 768: { items: 2 }, 1200: { items: 3 } } });
  $('.gallery-carousel').owlCarousel({ loop: false, margin: 8, nav: true, navText: ['<i class="bi bi-arrow-left" aria-hidden="true"></i>', '<i class="bi bi-arrow-right" aria-hidden="true"></i>'], dots: true, autoplay: false, responsive: { 0: { items: 1 }, 768: { items: 2 }, 1200: { items: 3 } } });
  $('.amenities-carousel').owlCarousel({ loop: true, margin: 8, nav: false, dots: true, autoplay: true, autoplayTimeout: 4500, responsive: { 0: { items: 1 }, 600: { items: 2 }, 992: { items: 3 } } });
  $('.projects-carousel').owlCarousel({ loop: true, margin: 14, nav: true, navText: ['<i class="bi bi-arrow-left" aria-hidden="true"></i>', '<i class="bi bi-arrow-right" aria-hidden="true"></i>'], dots: true, autoplay: true, autoplayTimeout: 3500, responsive: { 0: { items: 1 }, 600: { items: 2 }, 992: { items: 3 }, 1200: { items: 4 } } });
  const amenityPopup = document.querySelector('#amenityPopup');
  if (amenityPopup) {
    const image = amenityPopup.querySelector('.amenity-popup__image');
    const caption = amenityPopup.querySelector('.amenity-popup__caption');
    const allAmenityLinks = Array.from(document.querySelectorAll('.amenity-lightbox'));
    const amenityLinks = allAmenityLinks.filter(function (link) {
      return !link.closest('.owl-item.cloned');
    });
    let activeAmenity = 0;
    const closeAmenityPopup = function () {
      amenityPopup.hidden = true;
      image.src = '';
      document.body.classList.remove('amenity-popup-open');
    };
    const showAmenity = function (index) {
      activeAmenity = (index + amenityLinks.length) % amenityLinks.length;
      const link = amenityLinks[activeAmenity];
      image.src = link.href;
      image.alt = link.querySelector('img').alt;
      caption.textContent = link.dataset.caption || image.alt;
    };

    allAmenityLinks.forEach(function (link) {
      link.addEventListener('click', function (event) {
        event.preventDefault();
        showAmenity(amenityLinks.findIndex(function (amenityLink) { return amenityLink.href === link.href; }));
        amenityPopup.hidden = false;
        document.body.classList.add('amenity-popup-open');
        amenityPopup.querySelector('.amenity-popup__close').focus();
      });
    });

    amenityPopup.querySelector('.amenity-popup__close').addEventListener('click', closeAmenityPopup);
    amenityPopup.querySelector('.amenity-popup__nav--previous').addEventListener('click', function () { showAmenity(activeAmenity - 1); });
    amenityPopup.querySelector('.amenity-popup__nav--next').addEventListener('click', function () { showAmenity(activeAmenity + 1); });
    amenityPopup.addEventListener('click', function (event) {
      if (event.target === amenityPopup) closeAmenityPopup();
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !amenityPopup.hidden) closeAmenityPopup();
      if (event.key === 'ArrowLeft' && !amenityPopup.hidden) showAmenity(activeAmenity - 1);
      if (event.key === 'ArrowRight' && !amenityPopup.hidden) showAmenity(activeAmenity + 1);
    });
  }
  $('[data-fancybox="masterplans"], [data-fancybox="floorplans"]').fancybox({ buttons: ['zoom', 'slideShow', 'thumbs', 'close'], animationEffect: 'zoom-in', transitionEffect: 'slide' });
  $('[data-fancybox="exterior-gallery"], [data-fancybox="interior-gallery"]').fancybox({ buttons: ['zoom', 'slideShow', 'thumbs', 'close'], animationEffect: 'zoom-in', transitionEffect: 'slide' });
  $('[data-fancybox="location-map"]').fancybox({ buttons: ['zoom', 'close'], animationEffect: 'zoom-in' });
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function () { $('.plan-carousel, .gallery-carousel').trigger('refresh.owl.carousel'); });
  const jumpNav = document.querySelector('.jump-nav');
  if (jumpNav) {
    const placeholder = document.createElement('div');
    placeholder.className = 'jump-nav-placeholder';
    jumpNav.before(placeholder);
    const jumpNavTop = jumpNav.offsetTop;
    const lockJumpNav = () => {
      const shouldLock = window.scrollY >= jumpNavTop;
      jumpNav.classList.toggle('is-fixed', shouldLock);
      placeholder.classList.toggle('is-active', shouldLock);
      placeholder.style.height = shouldLock ? `${jumpNav.offsetHeight}px` : '0';
    };
    $(window).on('scroll resize', lockJumpNav);
    lockJumpNav();
  }
  $('form').on('submit', function (event) { event.preventDefault(); const button = $(this).find('button'); button.text('Thank you — we will be in touch'); button.prop('disabled', true); });
});
