(() => {
  function fitHeroTitles() {
    document.querySelectorAll('.nm-hero__title').forEach((title) => {
      const span = title.querySelector('.nm-hero__title-text');
      if (!span) return;

      const availableWidth = title.clientWidth;
      if (!availableWidth) return;

      // Measure at a clean reference size, then scale proportionally to fill 100% width
      title.style.fontSize = '100px';
      const measuredWidth = span.getBoundingClientRect().width;
      if (measuredWidth > 0) {
        const fittedSize = (availableWidth / measuredWidth) * 100;
        title.style.fontSize = `${fittedSize}px`;
        document.documentElement.style.setProperty('--hero-title-size', `${fittedSize}px`);
      }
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
