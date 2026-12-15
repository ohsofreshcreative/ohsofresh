// Blok z liczbami: odliczanie liczb, rysowanie wykresów/pasków przy wejściu w ekran
// i (wariant „scroll”) przypięta sekcja, w której liczby zmieniają się podczas przewijania.
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const pinQuery = window.matchMedia('(min-width: 1024px)');

// Odlicza od zera do wartości; na końcu wraca dokładnie oryginalny tekst z CMS.
const countUp = (element) => {
  if (!element || reducedMotion) return;

  const { countPrefix: prefix, countSuffix: suffix, countSeparator: separator } = element.dataset;
  const value = parseFloat(element.dataset.countValue);
  const decimals = parseInt(element.dataset.countDecimals, 10) || 0;
  const original = element.dataset.countOriginal ?? (element.dataset.countOriginal = element.textContent);
  const duration = 1400;
  const start = performance.now();

  cancelAnimationFrame(element.countFrame);

  const frame = (now) => {
    const progress = Math.min(1, (now - start) / duration);
    const eased = 1 - Math.pow(1 - progress, 3);

    element.textContent = progress < 1
      ? `${prefix}${(value * eased).toFixed(decimals).replace('.', separator)}${suffix}`
      : original;

    if (progress < 1) element.countFrame = requestAnimationFrame(frame);
  };

  element.countFrame = requestAnimationFrame(frame);
};

const initPinned = (section) => {
  const track = section.querySelector('[data-profit-scroll]');
  const slides = Array.from(section.querySelectorAll('[data-profit-slide]'));
  const current = section.querySelector('[data-profit-current]');

  if (!track || slides.length < 2) return;

  let active = -1;

  const update = () => {
    if (!section.classList.contains('is-pinned')) return;

    const distance = track.offsetHeight - window.innerHeight;
    const progress = Math.min(1, Math.max(0, -track.getBoundingClientRect().top / distance));
    const index = Math.min(slides.length - 1, Math.floor(progress * slides.length));

    section.style.setProperty('--progress', progress.toFixed(3));

    if (index === active) return;

    active = index;
    slides.forEach((slide, i) => {
      slide.classList.toggle('is-active', i === index);
      slide.classList.toggle('is-past', i < index);
    });
    if (current) current.textContent = String(index + 1).padStart(2, '0');
    countUp(slides[index].querySelector('[data-count]'));
  };

  const apply = () => {
    section.classList.toggle('is-pinned', pinQuery.matches);
    active = -1;
    update();
  };

  let frameRequested = false;
  window.addEventListener('scroll', () => {
    if (frameRequested) return;
    frameRequested = true;
    requestAnimationFrame(() => {
      update();
      frameRequested = false;
    });
  }, { passive: true });
  window.addEventListener('resize', update);
  pinQuery.addEventListener('change', apply);

  apply();
};

document.querySelectorAll('.b-profit').forEach((section) => {
  if (section.dataset.profitReady === 'true') return;
  section.dataset.profitReady = 'true';

  const reveal = section.querySelectorAll('[data-profit-reveal]');

  if (reducedMotion) {
    reveal.forEach((element) => element.classList.add('is-visible'));
    return;
  }

  // do czasu odliczania liczby pokazują zero
  section.querySelectorAll('[data-count]').forEach((element) => {
    const { countPrefix, countSuffix, countSeparator, countDecimals } = element.dataset;
    element.dataset.countOriginal = element.textContent;
    element.textContent = `${countPrefix}${(0).toFixed(parseInt(countDecimals, 10) || 0).replace('.', countSeparator)}${countSuffix}`;
  });

  if (section.classList.contains('is-scroll')) initPinned(section);

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(({ isIntersecting, target }) => {
      if (!isIntersecting) return;
      observer.unobserve(target);

      if (target.hasAttribute('data-count')) {
        // w przypiętym wariancie liczby odlicza zmiana slajdu
        if (!target.closest('.is-pinned')) countUp(target);
        return;
      }

      target.classList.add('is-visible');
      target.querySelectorAll('[data-count]').forEach(countUp);
    });
  }, { threshold: 0.3 });

  reveal.forEach((element) => observer.observe(element));
  section.querySelectorAll('.__slide [data-count]').forEach((element) => observer.observe(element));
});
