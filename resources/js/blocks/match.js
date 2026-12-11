document.querySelectorAll('.b-match .js-match').forEach((root) => {
  if (root.dataset.matchReady === 'true') return;

  const options = Array.from(root.querySelectorAll('[role="tab"]'));
  const panels = Array.from(root.querySelectorAll('[role="tabpanel"]'));

  if (!options.length || options.length !== panels.length) return;

  root.dataset.matchReady = 'true';

  const activate = (index, focus = false) => {
    const active = (index + options.length) % options.length;

    options.forEach((option, i) => {
      const isActive = i === active;

      option.classList.toggle('is-active', isActive);
      option.setAttribute('aria-selected', String(isActive));
      option.tabIndex = isActive ? 0 : -1;
      panels[i].hidden = !isActive;
    });

    if (focus) options[active].focus();
  };

  options.forEach((option, index) => {
    option.addEventListener('click', () => activate(index));

    option.addEventListener('keydown', (event) => {
      const keys = {
        ArrowDown: index + 1,
        ArrowRight: index + 1,
        ArrowUp: index - 1,
        ArrowLeft: index - 1,
        Home: 0,
        End: options.length - 1,
      };

      if (!(event.key in keys)) return;
      event.preventDefault();
      activate(keys[event.key], true);
    });
  });
});
