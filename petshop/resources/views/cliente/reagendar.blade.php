<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Reagendar atendimento | PetSpace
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
       Reagendar atendimento
      </h1>
<p>
       Selecione uma nova data e horário.
      </p>
</div>
<form class="surface stack" data-laravel-action="/cliente/agendamentos/{id}/reagendar" data-laravel-method="PATCH" data-preview-form="" method="post">
<p class="muted">
       Exemplo: Banho e tosa · 60 minutos
      </p>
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
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<a class="button secondary" href="{{route('cliente.agendamentos.index')}}">
        Voltar
       </a>
<button class="button primary" type="submit">
        Confirmar reagendamento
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
