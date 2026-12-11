document.querySelectorAll('[data-pillars-grid]').forEach((grid) => {
  if (grid.dataset.pillarsReady === 'true') return;

  grid.dataset.pillarsReady = 'true';

  if (!window.matchMedia('(hover: hover)').matches) return;

  const cells = Array.from(grid.children);

  // Każde pole dostaje pozycję kursora względem siebie, więc światło płynnie przechodzi na sąsiednie.
  grid.addEventListener('pointermove', (event) => {
    cells.forEach((cell) => {
      const { left, top } = cell.getBoundingClientRect();

      cell.style.setProperty('--x', `${event.clientX - left}px`);
      cell.style.setProperty('--y', `${event.clientY - top}px`);
    });

    grid.classList.add('is-lit');
  });

  grid.addEventListener('pointerleave', () => grid.classList.remove('is-lit'));
});
