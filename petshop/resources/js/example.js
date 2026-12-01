/* Seleção de registros ilustrativos para revisão das telas (sem armazenamento) */
(() => { const query = new URLSearchParams(location.search), value = query.get('exemplo'), panels = [...document.querySelectorAll('[data-example]')]; if (value && panels.some(p => p.dataset.example === value))
    panels.forEach(p => p.hidden = p.dataset.example !== value); const data = document.querySelector('#example-data'); if (!data || !value)
    return; const record = JSON.parse(data.textContent)[Number(value) - 1]; if (!record)
    return; const form = document.querySelector('[data-preview-form]'); for (const [key, val] of Object.entries(record)) {
    const field = form?.elements.namedItem(key);
    if (!field || field.type === 'file')
        continue;
    if (field.type === 'checkbox')
        field.checked = Boolean(val);
    else
        field.value = String(val ?? '');
} })();
