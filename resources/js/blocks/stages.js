document.querySelectorAll('.b-stages .js-stages').forEach((root) => {
  if (root.dataset.stagesReady === 'true') return;

  const tabs = Array.from(root.querySelectorAll('[role="tab"]'));
  const panels = Array.from(root.querySelectorAll('[role="tabpanel"]'));

  if (!tabs.length || tabs.length !== panels.length) return;

  root.dataset.stagesReady = 'true';

  const activate = (index, focus = false) => {
    const active = (index + tabs.length) % tabs.length;

    tabs.forEach((tab, i) => {
      const isActive = i === active;

      tab.classList.toggle('is-active', isActive);
      tab.classList.toggle('is-done', i < active);
      tab.setAttribute('aria-selected', String(isActive));
      tab.tabIndex = isActive ? 0 : -1;
      panels[i].hidden = !isActive;
    });

    root.style.setProperty('--step', tabs.length > 1 ? active / (tabs.length - 1) : 0);

    if (focus) tabs[active].focus();
  };

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activate(index));

    tab.addEventListener('keydown', (event) => {
      const keys = {
        ArrowRight: index + 1,
        ArrowDown: index + 1,
        ArrowLeft: index - 1,
        ArrowUp: index - 1,
        Home: 0,
        End: tabs.length - 1,
      };

      if (!(event.key in keys)) return;
      event.preventDefault();
      activate(keys[event.key], true);
    });
  });
});
