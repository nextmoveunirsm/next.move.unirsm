(() => {
  function fitHeroTitles() {
    document.querySelectorAll('.nm-hero__title').forEach((title) => {
      const span = title.querySelector('.nm-hero__title-text');
      if (!span) return;

      const availableWidth = title.clientWidth;
      if (!availableWidth) return;

      const originalText = span.textContent;
      const originalWhiteSpace = title.style.whiteSpace;

      // Measure "DEATHMATCH" on a single line at 100px as the universal reference size
      title.style.whiteSpace = 'nowrap';
      title.style.fontSize = '100px';
      span.textContent = 'DEATHMATCH';
      const refWidth = span.getBoundingClientRect().width;
      const refSize = refWidth > 0 ? (availableWidth / refWidth) * 100 : 100;

      // Restore actual title and apply the exact universal reference size to every page
      span.textContent = originalText;
      title.style.whiteSpace = originalWhiteSpace;
      title.style.fontSize = `${refSize}px`;
      document.documentElement.style.setProperty('--hero-title-size', `${refSize}px`);
    });
  }

  fitHeroTitles();

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(fitHeroTitles);
  }

  if (typeof ResizeObserver !== 'undefined') {
    const ro = new ResizeObserver(fitHeroTitles);
    document.querySelectorAll('.nm-hero').forEach((hero) => ro.observe(hero));
  } else {
    window.addEventListener('resize', fitHeroTitles);
  }
})();
