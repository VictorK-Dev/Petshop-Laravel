<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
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
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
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
<form class="surface stack" data-laravel-action="/cliente/agendamentos" data-laravel-method="POST" data-preview-form="" data-wizard="" method="post">
<section class="stack" data-step="0">
<h2>
        Qual pet será atendido?
       </h2>
<div class="choice-grid">
<label class="choice">
<input name="pet_id" required="" type="radio" value="1"/>
<span>
<strong>
           Thor
          </strong>
<br/>
<small>
           Cachorro
          </small>
</span>
</label>
<label class="choice">
<input name="pet_id" required="" type="radio" value="2"/>
<span>
<strong>
           Luna
          </strong>
<br/>
<small>
           Gato
          </small>
</span>
</label>
</div>
<a class="text-link" href="{{route('cliente.pets.novo')}}">
        Cadastrar outro pet
       </a>
</section>
<section class="stack" data-step="1" hidden="">
<h2>
        Escolha o serviço
       </h2>
<div class="choice-grid">
<label class="choice">
<input name="servico_id" required="" type="radio" value="1"/>
<span>
<strong>
           Banho
          </strong>
<br/>
<small>
           R$ 30,00 · 60 min
          </small>
</span>
</label>
<label class="choice">
<input name="servico_id" required="" type="radio" value="2"/>
<span>
<strong>
           Tosa
          </strong>
<br/>
<small>
           R$ 40,00 · 60 min
          </small>
</span>
</label>
<label class="choice">
<input name="servico_id" required="" type="radio" value="3"/>
<span>
<strong>
           Banho e tosa
          </strong>
<br/>
<small>
           R$ 70,00 · 60 min
          </small>
</span>
</label>
<label class="choice">
<input name="servico_id" required="" type="radio" value="4"/>
<span>
<strong>
           Consulta veterinária
          </strong>
<br/>
<small>
           R$ 100,00 · 60 min
          </small>
</span>
</label>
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
<script defer="" src="../../js/schedule.js">
</script>
</body>
</html>
