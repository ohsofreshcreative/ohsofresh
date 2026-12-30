// Realizacja: zrzut całej strony przewija się powoli i jednostajnie od góry do stopki.
// Komputer, telefon i pasek przewijania mają wspólną oś czasu.
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const SCREEN_TIME = 4500; // czas przewinięcia o wysokość jednego ekranu
const HOLD_TOP = 1200;
const HOLD_BOTTOM = 1500;
const RETURN = 2200;

// Klatki: chwila na górze, równy przejazd do stopki, krótki postój i płynny powrót.
const buildKeyframes = (distance, travel, total) => {
  const top = 'translateY(0%)';
  const bottom = `translateY(${distance.toFixed(3)}%)`;

  return [
    { offset: 0, transform: top, easing: 'linear' },
    { offset: HOLD_TOP / total, transform: top, easing: 'linear' },
    { offset: (HOLD_TOP + travel) / total, transform: bottom, easing: 'linear' },
    { offset: (total - RETURN) / total, transform: bottom, easing: 'cubic-bezier(0.65, 0, 0.35, 1)' },
    { offset: 1, transform: top },
  ];
};

const imageReady = (image) => (image.complete
  ? Promise.resolve()
  : new Promise((resolve) => {
    image.addEventListener('load', resolve, { once: true });
    image.addEventListener('error', resolve, { once: true });
  }));

const init = async (stage) => {
  const pages = Array.from(stage.querySelectorAll('[data-case-page]'));
  const thumb = stage.querySelector('[data-case-thumb]');
  const toggle = stage.querySelector('[data-case-toggle]');

  await Promise.all(pages.map(imageReady));

  // Udział niewidocznej części w wysokości zrzutu. Proporcje okien są stałe,
  // więc wartości w % pozostają poprawne po zmianie szerokości ekranu.
  const hidden = pages.map((page) => {
    const view = page.closest('[data-case-view]');

    return page.offsetHeight ? 1 - view.offsetHeight / page.offsetHeight : 0;
  });

  if (!(hidden[0] > 0)) return;

  const screens = hidden[0] / (1 - hidden[0]);
  const travel = screens * SCREEN_TIME;
  const total = HOLD_TOP + travel + HOLD_BOTTOM + RETURN;
  const timing = { duration: total, iterations: Infinity };

  const animations = pages
    .map((page, i) => (hidden[i] > 0 ? page.animate(buildKeyframes(-hidden[i] * 100, travel, total), timing) : null))
    .filter(Boolean);

  // Uchwyt ma 10% wysokości okna, więc pełna droga to 900% jego własnej wysokości.
  if (thumb) animations.push(thumb.animate(buildKeyframes(900, travel, total), timing));

  let visible = false;
  let paused = false;

  const update = () => animations.forEach((animation) => {
    if (visible && !paused) animation.play();
    else animation.pause();
  });

  update();

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    update();
  }, { threshold: 0.25 }).observe(stage);

  if (!toggle) return;

  toggle.hidden = false;
  toggle.addEventListener('click', () => {
    paused = !paused;
    toggle.classList.toggle('is-paused', paused);
    toggle.setAttribute('aria-label', paused ? 'Uruchom animację' : 'Zatrzymaj animację');
    update();
  });
};

if (!reducedMotion) document.querySelectorAll('[data-case-scroll]').forEach(init);
