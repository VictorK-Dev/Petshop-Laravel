<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Agendar serviço | PetSpace
  </title>
<link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../../js/theme.js">
</script>
<link href="../../css/tokens.css" rel="stylesheet"/>
<link href="../../css/base.css" rel="stylesheet"/>
<link href="../../css/layout.css" rel="stylesheet"/>
<link href="../../css/pages.css" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
@include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-cliente')
<main class="dash-main" id="main">
<div class="page-heading">
<h1>
       Agendar serviço
      </h1>
<p>
       Siga as quatro etapas para conferir a interface de reserva.
      </p>
</div>
<ol aria-label="Etapas do agendamento" class="schedule-steps">
<li aria-current="step">
<span class="step-num">
        1
       </span>
       Pet
      </li>
<li>
<span class="step-num">
        2
       </span>
       Serviço
      </li>
<li>
<span class="step-num">
        3
       </span>
       Data e horário
      </li>
<li>
<span class="step-num">
        4
       </span>
       Confirmação
      </li>
</ol>
<form class="surface stack" data-wizard="" action="{{ route('cliente.agendamentos.store') }}" method="post" novalidate>
@csrf
<section class="stack" data-step="0">
<h2>
        Qual pet será atendido?
       </h2>
<div class="choice-grid">
@foreach ($pets as $pet)
<label class="choice">
<input name="pet_id" required="" type="radio" value="{{ $pet->id }}"/>
<span>
<strong>
           {{ $pet->name }}
          </strong>
<br/>
<small>
           {{ $pet->species }}
          </small>
</span>
</label>
@endforeach
</div>
<a class="text-link" href="{{route('cliente.pets.novo')}}">
        Cadastrar outro pet
       </a>
</section>
<section class="stack" data-step="1" hidden>
    <h2>Escolha o serviço</h2>

    <div class="choice-grid">
        @foreach ($servicos as $servico)
            <label class="choice">
                <input
                    name="servico_id"
                    type="radio"
                    value="{{ $servico->id }}"
                />

                <span>
                    <strong>{{ $servico->name }}</strong>
                    <br/>
                    <small>
                        R$ {{ number_format($servico->price, 2, ',', '.') }}
                        · {{ $servico->duration }} min
                    </small>
                </span>
            </label>
        @endforeach
    </div>
</section>
<section class="stack" data-step="2" hidden="">
<h2>
        Data e horário
       </h2>
<div class="field">
<label for="data">
         Escolha a data *
        </label>
<input data-schedule-date="" id="data" name="data" required="" type="date"/>
</div>
<p class="notice small" data-date-message="">
        Selecione uma data para visualizar exemplos de horários. Não representam disponibilidade real.
       </p>
<div class="slot-grid" data-slots="" hidden="">
</div>
<div class="hours">
<div>
<strong>
          Segunda a sábado
         </strong>
<span>
          08h–12h e 14h–18h
         </span>
</div>
<div>
<strong>
          Domingo
         </strong>
<span>
          Fechado
         </span>
</div>
<p class="small muted">
         Intervalo: 12h–14h. Atendimento mediante agendamento.
        </p>
</div>
</section>
<section class="stack" data-step="3" hidden="">
<h2>
        Revise seu agendamento
       </h2>
<dl class="data-list" data-review="">
</dl>
<p class="muted">
        Pagamento presencial. A confirmação real depende do Laravel.
       </p>
</section>
<p class="notice error" data-step-error="" hidden="" role="alert">
</p>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<button class="button secondary" data-prev="" hidden="" type="button">
        Voltar
       </button>
<button class="button primary" data-next="" type="button">
        Continuar
       </button>
<button class="button primary" data-finish="" hidden="" type="submit">
        Confirmar agendamento
       </button>
</div>
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('sucesso'))
    <div class="alert alert-success">
        {{ session('sucesso') }}
    </div>
@endif
</form>
</main>
</div>
</div>
<!-- Mensagens e confirmações -->
<div aria-live="polite" class="toast" hidden="" id="toast" role="status">
</div>
<dialog aria-labelledby="confirm-title" id="confirm-dialog">
<h2 id="confirm-title">
    Confirmar ação
   </h2>
<p data-confirm-text="">
</p>
<div class="form-actions">
<button class="button secondary" data-dialog-cancel="" type="button">
     Voltar
    </button>
<button class="button danger" data-dialog-confirm="" type="button">
     Confirmar
    </button>
</div>
</dialog>
<script defer="" src="../../js/main.js">
</script>
<script>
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

</script>
</body>
</html>
