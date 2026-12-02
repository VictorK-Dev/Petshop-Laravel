/* Controles de navegação e acessibilidade */
'use strict';
const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];
function notice(message) { const box = $('#toast'); if (!box) return; box.textContent = message; box.hidden = false; clearTimeout(notice.timer); notice.timer = setTimeout(() => box.hidden = true, 6500); }
$$('[data-toggle]').forEach(button => { const target = document.getElementById(button.dataset.toggle); if (!target) return; button.addEventListener('click', () => { const open = target.classList.toggle('is-open'); button.setAttribute('aria-expanded', String(open)); if (target.id === 'sidebar') $('.overlay')?.classList.toggle('is-open', open); }); });
function closeSidebar() { const sidebar = $('#sidebar'); if (!sidebar?.classList.contains('is-open')) return; sidebar.classList.remove('is-open'); $('.overlay')?.classList.remove('is-open'); const trigger = $('[data-toggle=sidebar]'); trigger?.setAttribute('aria-expanded', 'false'); trigger?.focus(); }
$('.overlay')?.addEventListener('click', closeSidebar);
document.addEventListener('keydown', event => { if (event.key === 'Escape') closeSidebar(); });

$$('[data-preview-form]').forEach(form => { 
    form.addEventListener('submit', event =>
         { event.preventDefault(); const output =
             $('[data-form-result]', form);
             const message = 'Interface em prévia. O envio será realizado pelo Laravel após a integração; nenhum dado foi gravado.'; 
             if (output) { output.textContent = message; output.hidden = false; output.focus(); } else notice(message); }); });



$$('[data-preview-action]').forEach(button => button.addEventListener('click', event => { event.preventDefault(); notice(button.dataset.previewAction || 'Esta ação depende da integração com Laravel.'); }));
function syncPasswordToggle(button, visible) { button.classList.toggle('is-visible', visible); button.setAttribute('aria-pressed', String(visible)); const label = visible ? 'Ocultar senha' : 'Mostrar senha'; button.setAttribute('aria-label', label); button.setAttribute('title', label); const sr = button.querySelector('[data-password-label]'); if (sr) sr.textContent = label; const open = button.querySelector('[data-eye-open]'); const closed = button.querySelector('[data-eye-closed]'); if (open) open.hidden = visible; if (closed) closed.hidden = !visible; if (!open && !closed) button.textContent = visible ? 'Ocultar' : 'Mostrar'; }
$$('[data-password-toggle]').forEach(button => { const field = document.getElementById(button.dataset.passwordToggle); if (!field) return; syncPasswordToggle(button, field.type === 'text'); button.addEventListener('click', () => { const willShow = field.type === 'password'; field.type = willShow ? 'text' : 'password'; syncPasswordToggle(button, willShow); }); });
$$('[data-password-confirm]').forEach(field => { const original = document.getElementById(field.dataset.passwordConfirm); if (!original) return; const validate = () => field.setCustomValidity(field.value && field.value !== original.value ? 'As senhas não coincidem.' : ''); field.addEventListener('input', validate); original.addEventListener('input', validate); });
$$('[data-image-preview]').forEach(input => { let previous; input.addEventListener('change', () => { const image = document.getElementById(input.dataset.imagePreview); if (previous) URL.revokeObjectURL(previous); const file = input.files[0]; if (!image) return; if (file && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) { previous = URL.createObjectURL(file); image.src = previous; image.hidden = false; } else { image.removeAttribute('src'); image.hidden = true; } }); });
const confirmDialog = $('#confirm-dialog');
$$('[data-confirm]').forEach(button => button.addEventListener('click', () => { if (!confirmDialog) return; $('[data-confirm-text]', confirmDialog).textContent = button.dataset.confirm; confirmDialog.showModal(); }));
$('[data-dialog-confirm]')?.addEventListener('click', () => { confirmDialog.close(); notice('Confirmação visual concluída. Nenhum registro foi alterado. A operação depende do Laravel.'); });
$('[data-dialog-cancel]')?.addEventListener('click', () => confirmDialog.close());
$$('[data-table-search]').forEach(input => { const table = document.getElementById(input.dataset.tableSearch); const rows = $$('tbody tr[data-row]', table); const status = $('[data-table-filter]'); const update = () => { let visible = 0; rows.forEach(row => { const match = row.textContent.toLocaleLowerCase('pt-BR').includes(input.value.toLocaleLowerCase('pt-BR')) && (!status?.value || row.dataset.filter === status.value); row.hidden = !match; if (match) visible++; }); const empty = $('[data-table-empty]', table); if (empty) empty.hidden = visible > 0; }; input.addEventListener('input', update); status?.addEventListener('change', update); update(); });
