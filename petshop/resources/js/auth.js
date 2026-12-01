/* Alternância entre os dois tipos de autenticação */
const tabs = [...document.querySelectorAll('[data-role-tab]')];
function selectRole(role, focus = false) { tabs.forEach(tab => { const active = tab.dataset.roleTab === role; tab.setAttribute('aria-selected', String(active)); tab.tabIndex = active ? 0 : -1; document.getElementById(tab.getAttribute('aria-controls')).hidden = !active; if (active && focus)
    tab.focus(); }); }
tabs.forEach(tab => { tab.addEventListener('click', () => selectRole(tab.dataset.roleTab)); tab.addEventListener('keydown', e => { if (['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(e.key)) {
    e.preventDefault();
    selectRole(tab.dataset.roleTab === 'cliente' ? 'funcionario' : 'cliente', true);
} }); });
if (tabs.length) {
    const initialRole = document.querySelector('[data-role-tabs]')?.dataset.initialRole;
    selectRole(initialRole === 'funcionario' ? 'funcionario' : 'cliente');
}
