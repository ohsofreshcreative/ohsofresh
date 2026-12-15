const money = new Intl.NumberFormat('pl-PL', { maximumFractionDigits: 0, useGrouping: 'always' });
const decimal = new Intl.NumberFormat('pl-PL', { maximumFractionDigits: 2 });

document.querySelectorAll('.b-calc [data-calc]').forEach((root) => {
  if (root.dataset.calcReady === 'true') return;

  const inputs = Array.from(root.querySelectorAll('[data-calc-input]'));
  const cost = root.querySelector('[data-calc-cost]');
  const jobs = root.querySelector('[data-calc-jobs]');
  const status = root.querySelector('[data-calc-status]');

  if (!inputs.length || !cost || !jobs) return;

  root.dataset.calcReady = 'true';

  const weeks = Number(root.dataset.weeks);
  const fullTime = Number(root.dataset.fullTime);
  const minSaving = Number(root.dataset.minSaving);
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  let shown = 0;
  let frame = null;

  // Kwota dolicza się płynnie do nowej wartości.
  const animateCost = (target, duration) => {
    cancelAnimationFrame(frame);

    const from = shown;
    const start = performance.now();

    const step = (now) => {
      const progress = reducedMotion ? 1 : Math.min(1, Math.max(0, (now - start) / duration));
      const eased = 1 - (1 - progress) ** 3;

      shown = from + (target - from) * eased;
      cost.textContent = money.format(Math.round(shown));
      if (progress < 1) frame = requestAnimationFrame(step);
    };

    step(start);
  };

  const update = (duration = 450) => {
    const values = {};

    inputs.forEach((input) => {
      const { min, max, value } = input;
      const name = input.dataset.calcInput;

      values[name] = Number(value);
      input.style.setProperty('--fill', `${((value - min) / (max - min)) * 100}%`);
      root.querySelector(`[data-calc-value="${name}"]`).textContent = value;
    });

    const weekly = values.people * values.hours;
    const share = weekly / fullTime;
    const total = weekly * values.rate * weeks;

    jobs.textContent = decimal.format(share);
    root.querySelector('[data-calc-verdict="high"]').hidden = share < minSaving;
    root.querySelector('[data-calc-verdict="low"]').hidden = share >= minSaving;
    animateCost(total, duration);

    return total;
  };

  inputs.forEach((input) => {
    input.addEventListener('input', () => update());
    // Czytnik ekranu dostaje kwotę dopiero po puszczeniu suwaka.
    input.addEventListener('change', () => {
      if (status) status.textContent = `${money.format(update())} zł`;
    });
  });

  // Pierwsze przeliczenie: kwota rośnie od zera, gdy kalkulator pojawi się na ekranie.
  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    observer.disconnect();
    update(1600);
  }, { threshold: 0.3 });

  observer.observe(root);
});
