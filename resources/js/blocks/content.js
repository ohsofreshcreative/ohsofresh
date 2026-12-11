const clamp = (value) => Math.min(1, Math.max(0, value));

document.querySelectorAll('.b-content.is-showcase').forEach((section) => {
  if (section.dataset.contentReady === 'true') return;

  section.dataset.contentReady = 'true';

  // Bez animacji zostaje stan końcowy z CSS.
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const scene = section.querySelector('[data-content-scene]');
  const header = section.querySelector('[data-content-header]');

  // Zdjęcie wyłania się raz, gdy widać około jednej czwartej.
  if (scene) {
    const observer = new IntersectionObserver(([entry]) => {
      if (!entry.isIntersecting) return;
      scene.classList.add('is-visible');
      observer.disconnect();
    }, { threshold: 0.25 });

    scene.classList.add('is-ready');
    observer.observe(scene);
  }

  const update = () => {
    const viewport = window.innerHeight;

    // Słowa zapalają się między 85% a 40% wysokości okna.
    if (header) {
      const { top } = header.getBoundingClientRect();
      header.style.setProperty('--reveal', clamp((viewport * 0.85 - top) / (viewport * 0.45)).toFixed(3));
    }
  };

  let frameRequested = false;
  const requestUpdate = () => {
    if (frameRequested) return;
    frameRequested = true;
    window.requestAnimationFrame(() => {
      update();
      frameRequested = false;
    });
  };

  window.addEventListener('scroll', requestUpdate, { passive: true });
  window.addEventListener('resize', requestUpdate);

  update();

  if (!scene || !window.matchMedia('(hover: hover)').matches) return;

  scene.addEventListener('pointermove', (event) => {
    const rect = scene.getBoundingClientRect();
    const x = clamp((event.clientX - rect.left) / rect.width);
    const y = clamp((event.clientY - rect.top) / rect.height);

    scene.style.setProperty('--tilt-x', `${((0.5 - y) * 6).toFixed(2)}deg`);
    scene.style.setProperty('--tilt-y', `${((x - 0.5) * 8).toFixed(2)}deg`);
    scene.style.setProperty('--shine-x', `${(x * 100).toFixed(1)}%`);
    scene.style.setProperty('--shine-y', `${(y * 100).toFixed(1)}%`);
  });

  scene.addEventListener('pointerleave', () => {
    scene.style.setProperty('--tilt-x', '0deg');
    scene.style.setProperty('--tilt-y', '0deg');
  });
});
