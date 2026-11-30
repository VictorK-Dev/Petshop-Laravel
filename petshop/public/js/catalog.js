/* Filtros e paginação do catálogo estático de referência */
(() => { const form = document.querySelector('#catalog-filters'), grid = document.querySelector('#product-grid'), order = document.querySelector('#ordem'); if (!form || !grid)
    return; const cards = [...grid.querySelectorAll('[data-product]')], params = new URLSearchParams(location.search), normal = s => s.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase(), pageSize = 24; let page = Math.max(1, parseInt(params.get('page'), 10) || 1); for (const n of ['q', 'especie', 'categoria', 'marca', 'loja']) {
    const input = form.elements.namedItem(n);
    if (params.has(n))
        input.value = params.get(n);
} if (['az', 'za', 'recentes', 'relevancia'].includes(params.get('ordem')))
    order.value = params.get('ordem'); function render() { const q = normal(form.elements.q.value.trim()), filters = { species: form.elements.especie.value, category: form.elements.categoria.value, brand: form.elements.marca.value, store: form.elements.loja.value }; const matching = cards.filter(c => (!q || normal(c.dataset.name).includes(q)) && Object.entries(filters).every(([k, v]) => !v || c.dataset[k] === v)); const mode = order.value; matching.sort((a, b) => mode === 'az' ? a.dataset.name.localeCompare(b.dataset.name, 'pt-BR') : mode === 'za' ? b.dataset.name.localeCompare(a.dataset.name, 'pt-BR') : mode === 'relevancia' && q ? (Number(normal(b.dataset.name).startsWith(q)) - Number(normal(a.dataset.name).startsWith(q)) || Number(a.dataset.id) - Number(b.dataset.id)) : Number(b.dataset.id) - Number(a.dataset.id)); const pages = Math.max(1, Math.ceil(matching.length / pageSize)); page = Math.min(page, pages); cards.forEach(c => c.hidden = true); matching.slice((page - 1) * pageSize, page * pageSize).forEach(c => { grid.append(c); c.hidden = false; }); document.querySelector('#catalog-count').textContent = `${matching.length} ${matching.length === 1 ? 'produto encontrado' : 'produtos encontrados'}`; document.querySelector('#catalog-empty').hidden = matching.length > 0; const nav = document.querySelector('#pagination'); nav.replaceChildren(); if (pages > 1) {
    for (let i = 1; i <= pages; i++) {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'button secondary';
        b.textContent = i;
        b.setAttribute('aria-label', 'Página ' + i);
        if (i === page)
            b.setAttribute('aria-current', 'page');
        b.addEventListener('click', () => { page = i; render(); sync(); });
        nav.append(b);
    }
} } function sync() { const p = new URLSearchParams(new FormData(form)); for (const [k, v] of [...p])
    if (!v)
        p.delete(k); p.set('ordem', order.value); if (page > 1)
    p.set('page', page); try {
    history.replaceState(null, '', location.pathname + (p.size ? '?' + p : ''));
}
catch { } } form.addEventListener('submit', e => { e.preventDefault(); page = 1; render(); sync(); }); order.addEventListener('change', () => { page = 1; render(); sync(); }); render(); })();
