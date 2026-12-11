document.querySelectorAll('.b-timeline').forEach((section) => {
  const line = section.querySelector('[data-timeline-line]');
  const items = Array.from(section.querySelectorAll('[data-timeline-item]'));

  if (!line || !items.length || section.dataset.timelineReady === 'true') return;

  section.dataset.timelineReady = 'true';

  const update = () => {
    const activationLine = window.innerHeight * 0.6;
    const { top, height } = line.getBoundingClientRect();
    const progress = Math.min(1, Math.max(0, (activationLine - top) / height));

    line.style.setProperty('--progress', progress);

    items.forEach((item) => {
      const dot = item.querySelector('[data-timeline-dot]').getBoundingClientRect();
      item.classList.toggle('is-active', dot.top + dot.height / 2 <= activationLine);
    });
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
