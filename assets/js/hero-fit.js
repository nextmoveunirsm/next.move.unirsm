(() => {
  function fitHeroTitles() {
    document.querySelectorAll('.nm-hero__title').forEach((title) => {
      const span = title.querySelector('.nm-hero__title-text');
      if (!span) return;

      const availableWidth = title.clientWidth;
      if (!availableWidth) return;

      const originalText = span.textContent;
      title.style.fontSize = '100px';

      // Reference size based on "DEATHMATCH" filling 100% of available width
      span.textContent = 'DEATHMATCH';
      const refWidth = span.getBoundingClientRect().width;
      const refSize = refWidth > 0 ? (availableWidth / refWidth) * 100 : 100;

      // Restore actual title and prevent overflow for longer words
      span.textContent = originalText;
      const actualWidth = span.getBoundingClientRect().width;
      const maxFitSize = actualWidth > 0 ? (availableWidth / actualWidth) * 100 : refSize;

      const fittedSize = Math.min(refSize, maxFitSize);
      title.style.fontSize = `${fittedSize}px`;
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
