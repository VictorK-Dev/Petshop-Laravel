<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Detalhes do agendamento | PetSpace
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
       Detalhes do agendamento
      </h1>
<p>
       Confira os dados da reserva.
      </p>
</div>
<section class="surface stack" data-example="0001">
<dl class="data-list">
<dt>
        Código
       </dt>
<dd>
        #0001
       </dd>
<dt>
        Pet
       </dt>
<dd>
        Thor
       </dd>
<dt>
        Serviço
       </dt>
<dd>
        Banho e tosa
       </dd>
<dt>
        Data
       </dt>
<dd>
        01/12/2026
       </dd>
<dt>
        Horário
       </dt>
<dd>
        09h–10h
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
<dt>
        Valor reservado
       </dt>
<dd>
        R$ 70,00
       </dd>
<dt>
        Status
       </dt>
<dd>
<span class="status agendado">
         Agendado
        </span>
</dd>
</dl>
<div class="cluster">
<a class="button secondary" href="{{route('cliente.agendamentos.reagendar')}}?exemplo=0001">
        Reagendar
       </a>
<button class="button danger" data-confirm="Cancelar este agendamento? O horário será liberado após a integração." type="button">
        Cancelar agendamento
       </button>
</div>
</section>
<section class="surface stack" data-example="0002" hidden="">
<dl class="data-list">
<dt>
        Código
       </dt>
<dd>
        #0002
       </dd>
<dt>
        Pet
       </dt>
<dd>
        Luna
       </dd>
<dt>
        Serviço
       </dt>
<dd>
        Consulta veterinária
       </dd>
<dt>
        Data
       </dt>
<dd>
        03/12/2026
       </dd>
<dt>
        Horário
       </dt>
<dd>
        14h–15h
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
<dt>
        Valor reservado
       </dt>
<dd>
        R$ 100,00
       </dd>
<dt>
        Status
       </dt>
<dd>
<span class="status agendado">
         Agendado
        </span>
</dd>
</dl>
<div class="cluster">
<a class="button secondary" href="{{route('cliente.agendamentos.reagendar')}}?exemplo=0002">
        Reagendar
       </a>
<button class="button danger" data-confirm="Cancelar este agendamento? O horário será liberado após a integração." type="button">
        Cancelar agendamento
       </button>
</div>
</section>
<section class="surface stack" data-example="0003" hidden="">
<dl class="data-list">
<dt>
        Código
       </dt>
<dd>
        #0003
       </dd>
<dt>
        Pet
       </dt>
<dd>
        Thor
       </dd>
<dt>
        Serviço
       </dt>
<dd>
        Banho
       </dd>
<dt>
        Data
       </dt>
<dd>
        20/11/2026
       </dd>
<dt>
        Horário
       </dt>
<dd>
        08h–09h
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
<dt>
        Valor reservado
       </dt>
<dd>
        R$ 30,00
       </dd>
<dt>
        Status
       </dt>
<dd>
<span class="status concluido">
         Concluído
        </span>
</dd>
</dl>
<p class="muted">
       Atendimento encerrado. O histórico será preservado.
      </p>
</section>
<section class="surface stack" data-example="0004" hidden="">
<dl class="data-list">
<dt>
        Código
       </dt>
<dd>
        #0004
       </dd>
<dt>
        Pet
       </dt>
<dd>
        Luna
       </dd>
<dt>
        Serviço
       </dt>
<dd>
        Consulta veterinária
       </dd>
<dt>
        Data
       </dt>
<dd>
        18/11/2026
       </dd>
<dt>
        Horário
       </dt>
<dd>
        15h–16h
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
<dt>
        Valor reservado
       </dt>
<dd>
        R$ 100,00
       </dd>
<dt>
        Status
       </dt>
<dd>
<span class="status cancelado">
         Cancelado
        </span>
</dd>
</dl>
<p class="muted">
       Atendimento encerrado. O histórico será preservado.
      </p>
</section>
<a class="text-link" href="{{route('cliente.agendamentos.index')}}">
      Voltar aos agendamentos
     </a>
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
<script defer="" src="../../js/example.js">
</script>
</body>
</html>
