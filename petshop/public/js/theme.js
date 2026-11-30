/* Inicialização do tema antes da pintura da página */
(() => {
  const root = document.documentElement;
  const media = matchMedia('(prefers-color-scheme: dark)');
  let preference = 'auto';
  try { preference = localStorage.getItem('petspace-theme') || 'auto'; } catch {}
  if (!['light', 'dark', 'auto'].includes(preference)) preference = 'auto';

  const iconMarkup = {
    light: '<circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"></path>',
    dark: '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"></path>',
    auto: '<path d="M11 2v2M11 20v2M2 12h2M4.6 5.6l1.5 1.5M4.6 18.4l1.5-1.5M11 7a5 5 0 0 0 0 10"></path><path d="M14 3a9 9 0 0 1 0 18c4-3 5-7 3-11a7 7 0 0 1-3-7Z"></path>'
  };

  function setThemeIcons() {
    const mode = preference === 'auto' ? 'auto' : preference;
    document.querySelectorAll('.theme-select .icon').forEach(icon => {
      icon.setAttribute('viewBox', '0 0 24 24');
      icon.innerHTML = iconMarkup[mode];
    });
  }

  function apply() {
    root.dataset.theme = preference === 'auto' ? (media.matches ? 'dark' : 'light') : preference;
    root.dataset.themePreference = preference;
    document.querySelectorAll('[data-theme-select]').forEach(el => el.value = preference);
    setThemeIcons();
  }

  apply();
  media.addEventListener('change', () => { if (preference === 'auto') apply(); });
  document.addEventListener('DOMContentLoaded', () => {
    apply();
    document.querySelectorAll('[data-theme-select]').forEach(el => el.addEventListener('change', () => {
      preference = el.value;
      try { localStorage.setItem('petspace-theme', preference); } catch {}
      apply();
    }));
  });
})();
