document.addEventListener('DOMContentLoaded', () => {
  const buttons = document.querySelectorAll('[data-password-toggle]');

  const setState = (button, field, visible) => {
    button.classList.toggle('is-visible', visible);
    button.setAttribute('aria-pressed', String(visible));
    const label = visible ? 'Ocultar senha' : 'Mostrar senha';
    button.setAttribute('aria-label', label);
    button.setAttribute('title', label);
    const sr = button.querySelector('[data-password-label]');
    if (sr) sr.textContent = label;
    const open = button.querySelector('[data-eye-open]');
    const closed = button.querySelector('[data-eye-closed]');
    if (open) open.hidden = visible;
    if (closed) closed.hidden = !visible;
    if (field) field.dataset.visible = visible ? '1' : '0';
  };

  buttons.forEach((button) => {
    const field = document.getElementById(button.dataset.passwordToggle);
    if (!field) return;
    if (!button.dataset.iconEnhanced) {
      button.classList.add('password-toggle-icon');
      button.innerHTML = `
        <svg aria-hidden="true" class="icon" data-eye-open viewBox="0 0 24 24"><path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>
        <svg aria-hidden="true" class="icon" data-eye-closed hidden viewBox="0 0 24 24"><path d="m3 3 18 18"></path><path d="M10.6 10.7a3 3 0 0 0 4 4"></path><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path><path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path></svg>
        <span class="label-hidden" data-password-label>Mostrar senha</span>`;
      button.dataset.iconEnhanced = '1';
    }
    setState(button, field, field.type === 'text');
  });
});
