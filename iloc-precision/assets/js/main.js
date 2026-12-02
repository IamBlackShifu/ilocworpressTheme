(() => {
  'use strict';
  document.documentElement.classList.add('js');
  document.body.classList.remove('no-js');

  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#primary-navigation');
  const mobile = matchMedia('(max-width: 1100px)');
  const setMenu = (open, restore = false) => {
    if (!nav || !toggle) return;
    nav.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    if (restore) toggle.focus();
  };

  toggle?.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  document.addEventListener('keydown', event => {
    if (!mobile.matches || toggle?.getAttribute('aria-expanded') !== 'true') return;
    if (event.key === 'Escape') { setMenu(false, true); return; }
    if (event.key === 'Tab') {
      const links = [toggle, ...nav.querySelectorAll('a,button')];
      const first = links[0];
      const last = links[links.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
  });
  document.addEventListener('click', event => { if (mobile.matches && !header?.contains(event.target)) setMenu(false); });
  nav?.addEventListener('click', event => { if (event.target.closest('a') && mobile.matches) setMenu(false); });
  mobile.addEventListener('change', () => setMenu(false));
  const onScroll = () => header?.classList.toggle('is-scrolled', scrollY > 24);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  const requestedService = new URLSearchParams(location.search).get('service') || document.querySelector('[data-selected-service]')?.dataset.selectedService;
  if (requestedService) {
    document.querySelectorAll('select[name="service-required"], #service-required').forEach(serviceField => {
      const match = [...serviceField.options].find(option => option.value.toLowerCase() === requestedService.toLowerCase());
      if (match) serviceField.value = match.value;
    });
  }

  const heroArt = document.querySelector('.precision-hero-art img');
  if (heroArt && matchMedia('(pointer:fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelector('.precision-hero')?.addEventListener('pointermove', event => {
      const bounds = event.currentTarget.getBoundingClientRect();
      const x = ((event.clientX - bounds.left) / bounds.width - .5) * 7;
      const y = ((event.clientY - bounds.top) / bounds.height - .5) * 4;
      heroArt.style.transform = `scale(1.03) translate3d(${x}px,${y}px,0)`;
    });
  }

  document.querySelectorAll('.client-carousel').forEach(carousel => {
    const viewport = carousel.querySelector('.client-marquee');
    const pause = carousel.querySelector('[data-pause]');
    const track = carousel.querySelector('.client-track');
    if (!viewport || !pause || !track) return;
    const setPaused = paused => {
      viewport.classList.toggle('is-paused', paused);
      pause.textContent = paused ? 'Play' : 'Pause';
      pause.setAttribute('aria-label', paused ? 'Play client carousel' : 'Pause client carousel');
      track.style.animationPlayState = paused ? 'paused' : '';
    };
    pause.addEventListener('click', () => setPaused(!viewport.classList.contains('is-paused')));
    carousel.querySelector('[data-prev]')?.addEventListener('click', () => {
      viewport.classList.add('is-manual');
      setPaused(true);
      viewport.scrollBy({ left: -240, behavior: 'smooth' });
    });
    carousel.querySelector('[data-next]')?.addEventListener('click', () => {
      viewport.classList.add('is-manual');
      setPaused(true);
      viewport.scrollBy({ left: 240, behavior: 'smooth' });
    });
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) setPaused(true);
  });

  document.querySelectorAll('.project-filters').forEach(filters => {
    const grid = filters.nextElementSibling?.nextElementSibling;
    if (!grid) return;
    filters.addEventListener('click', event => {
      const selected = event.target.closest('[data-filter]');
      if (!selected) return;
      filters.querySelectorAll('button').forEach(button => {
        const active = button === selected;
        button.classList.toggle('is-active', active);
        button.setAttribute('aria-pressed', String(active));
      });
      let count = 0;
      grid.querySelectorAll('[data-categories]').forEach(card => {
        card.hidden = selected.dataset.filter !== 'all' && !card.dataset.categories.split(' ').includes(selected.dataset.filter);
        if (!card.hidden) count++;
      });
      const status = filters.nextElementSibling;
      status.textContent = `${count} ${document.documentElement.lang.startsWith('en') ? 'projects shown' : selected.textContent}`;
    });
  });

  if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    const revealItems = document.querySelectorAll('.section-heading, .service-card, .photo-card, .strength, .industry, .process-step, .content-card, .split-layout > *, .precision-section-head, .precision-work-card, .precision-process li, .precision-capability-grid span, .precision-final-grid > *, .precision-service-row, .iloc-capability-grid article, .iloc-service-process li');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: .08 });
    revealItems.forEach(item => {
      item.classList.add('reveal-ready', 'precision-reveal');
      observer.observe(item);
    });
  }
})();
