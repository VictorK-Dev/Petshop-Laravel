/* Horários ilustrativos: substituir exclusivamente pela resposta de disponibilidade Laravel */
(() => { const form = document.querySelector('[data-wizard]') || document.querySelector('[data-preview-form]'); const date = document.querySelector('[data-schedule-date]'), slots = document.querySelector('[data-slots]'), message = document.querySelector('[data-date-message]'); if (!form || !date || !slots)
    return; const params = new URLSearchParams(location.search), names = ['Thor', 'Luna'], services = [['Banho', 30], ['Tosa', 40], ['Banho e tosa', 70], ['Consulta veterinária', 100]]; const localDate = new Intl.DateTimeFormat('sv-SE', { timeZone: 'America/Sao_Paulo', year: 'numeric', month: '2-digit', day: '2-digit' }).format(new Date()); date.min = localDate; const now = new Intl.DateTimeFormat('pt-BR', { timeZone: 'America/Sao_Paulo', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' }).format(new Date()); const hours = ['08:00', '09:00', '10:00', '11:00', '14:00', '15:00', '16:00', '17:00']; function fillSlots() { slots.replaceChildren(); slots.hidden = true; date.setCustomValidity(''); if (!date.value) {
    message.textContent = 'Escolha uma data para conferir os horários ilustrativos.';
    return;
} if (date.value < localDate) {
    date.setCustomValidity('Selecione uma data futura ou hoje.');
    message.textContent = 'Data anterior a hoje.';
    return;
} const day = new Date(date.value + 'T12:00:00Z').getUTCDay(); if (day === 0) {
    date.setCustomValidity('Não há funcionamento aos domingos.');
    message.textContent = 'Domingo: fechado.';
    return;
} message.textContent = 'Exemplos de estados de horário. A disponibilidade real será fornecida pelo Laravel.'; slots.hidden = false; hours.forEach((hour, i) => { const state = date.value === localDate && hour <= now ? 'indisponivel' : [1, 6].includes(i) ? 'ocupado' : 'disponivel'; const end = String(Number(hour.slice(0, 2)) + 1).padStart(2, '0') + ':00'; const label = document.createElement('label'); label.className = 'slot ' + (state === 'ocupado' ? 'occupied' : state === 'indisponivel' ? 'unavailable' : ''); const input = document.createElement('input'); input.type = 'radio'; input.name = 'horario'; input.value = hour; input.required = true; input.disabled = state !== 'disponivel'; const text = document.createElement('strong'); text.textContent = hour + '–' + end; const small = document.createElement('small'); small.textContent = { disponivel: 'Disponível (exemplo)', ocupado: 'Ocupado (exemplo)', indisponivel: 'Indisponível' }[state]; label.append(input, text, small); slots.append(label); }); if (!slots.querySelector('input:not(:disabled)')) {
    date.setCustomValidity('Não há horários de exemplo disponíveis nesta data.');
} } date.addEventListener('change', fillSlots); form.querySelectorAll('[name=servico_id]').forEach(x => x.addEventListener('change', fillSlots)); if (!form.hasAttribute('data-wizard')) {
    form.addEventListener('submit', e => { if (!form.querySelector('[name=horario]:checked')) {
        e.preventDefault();
        e.stopImmediatePropagation();
        date.setCustomValidity('Escolha um horário disponível.');
        date.reportValidity();
    } }, true);
    slots.addEventListener('change', () => date.setCustomValidity(''));
    return;
} const sections = [...form.querySelectorAll('[data-step]')], markers = [...document.querySelectorAll('.schedule-steps li')], next = form.querySelector('[data-next]'), prev = form.querySelector('[data-prev]'), finish = form.querySelector('[data-finish]'), error = form.querySelector('[data-step-error]'); let step = 0; for (const [param, name] of [['pet', 'pet_id'], ['servico', 'servico_id']]) {
    const value = params.get(param);
    form.querySelectorAll(`[name=${name}]`).forEach(r => { if (r.value === value)
        r.checked = true; });
} 

function review() {
    const data = new FormData(form);

    const petSelecionado = form.querySelector('[name="pet_id"]:checked');
    const servicoSelecionado = form.querySelector('[name="servico_id"]:checked');
    const horario = data.get('horario');

    const nomePet = petSelecionado
        ?.closest('label')
        ?.querySelector('strong')
        ?.textContent.trim();

    const nomeServico = servicoSelecionado
        ?.closest('label')
        ?.querySelector('strong')
        ?.textContent.trim();

    const dataFormatada = date.value
        ? date.value.split('-').reverse().join('/')
        : 'Não selecionada';

    const entries = [
        ['Pet', nomePet],
        ['Serviço', nomeServico],
        ['Data', dataFormatada],
        ['Horário', horario]
    ];

    const list = form.querySelector('[data-review]');

    list.replaceChildren();

    entries.forEach(([titulo, valor]) => {
        const dt = document.createElement('dt');
        const dd = document.createElement('dd');

        dt.textContent = titulo;
        dd.textContent = valor || '—';

        list.append(dt, dd);
    });
}

function show(focus = true) { sections.forEach((section, i) => { section.hidden = i !== step; }); markers.forEach((m, i) => { if (i === step)
    m.setAttribute('aria-current', 'step');
else
    m.removeAttribute('aria-current'); }); prev.hidden = step === 0; next.hidden = step === 3; finish.hidden = step !== 3; error.hidden = true; if (step === 3)
    review(); if (focus) {
    const h = sections[step].querySelector('h2');
    h.tabIndex = -1;
    h.focus();
} } function valid() { const invalid = [...sections[step].querySelectorAll('input,select')].find(x => !x.disabled && !x.checkValidity()); if (invalid) {
    invalid.reportValidity();
    return false;
} if (step === 2 && !form.querySelector('[name=horario]:checked')) {
    error.textContent = 'Selecione um horário disponível.';
    error.hidden = false;
    return false;
} return true; } next.addEventListener('click', () => { if (valid()) {
    step++;
    show();
} }); prev.addEventListener('click', () => { step--; show(); }); form.addEventListener('submit', e => { if (step !== 3) {
    e.preventDefault();
    e.stopImmediatePropagation();
} }, true); show(false); })();
