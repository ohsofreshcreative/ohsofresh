document.querySelectorAll('.b-compare').forEach((section) => {
  const table = section.querySelector('[data-compare-table]');
  const panel = section.querySelector('[data-compare-glow]');

  if (!table || !panel || section.dataset.compareReady === 'true') return;

  section.dataset.compareReady = 'true';

  // Bez animacji zostaje pełna poświata z CSS.
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  // Poświata rośnie, gdy góra tabeli przesuwa się od 90% do 20% wysokości okna.
  const update = () => {
    const viewport = window.innerHeight;
    const progress = (viewport * 0.9 - table.getBoundingClientRect().top) / (viewport * 0.7);

    panel.style.setProperty('--glow', Math.min(1, Math.max(0, progress)).toFixed(3));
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
});
