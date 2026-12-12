document.querySelectorAll('[data-pillars-grid]').forEach((grid) => {
  if (grid.dataset.pillarsReady === 'true') return;

  grid.dataset.pillarsReady = 'true';

  if (!window.matchMedia('(hover: hover)').matches) return;

  grid.addEventListener('pointermove', (event) => {
    const { left, top } = grid.getBoundingClientRect();

    grid.style.setProperty('--x', `${event.clientX - left}px`);
    grid.style.setProperty('--y', `${event.clientY - top}px`);
    grid.classList.add('is-lit');
  });

  grid.addEventListener('pointerleave', () => grid.classList.remove('is-lit'));
});
