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
<aside class="sidebar" id="sidebar">
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<div class="sidebar-title">
     Área do cliente
    </div>
<nav aria-label="Menu da área">
<a href="{{route('cliente.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="7" rx="1" width="7" x="3" y="3">
</rect>
<rect height="7" rx="1" width="7" x="14" y="3">
</rect>
<rect height="7" rx="1" width="7" x="3" y="14">
</rect>
<rect height="7" rx="1" width="7" x="14" y="14">
</rect>
</svg>
      Visão geral
     </a>
<a href="{{route('cliente.pets.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<ellipse cx="6" cy="8" rx="2" ry="3">
</ellipse>
<ellipse cx="11" cy="5.5" rx="2" ry="3">
</ellipse>
<ellipse cx="16" cy="6" rx="2" ry="3">
</ellipse>
<ellipse cx="20" cy="10" rx="2" ry="3">
</ellipse>
<path d="M12 11c-3 0-8 5-7 8 1 3 5 0 7 0s6 3 7 0c1-3-4-8-7-8Z">
</path>
</svg>
      Meus pets
     </a>
<a aria-current="page" href="{{route('cliente.agendamentos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
      Meus agendamentos
     </a>
<a href="{{route('cliente.agendamentos.agendar')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 5v14M5 12h14">
</path>
</svg>
      Agendar serviço
     </a>
<a href="{{route('cliente.perfil')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.5">
</circle>
<path d="M5 20v-2a7 7 0 0 1 14 0v2">
</path>
</svg>
      Meu perfil
     </a>
</nav>
<nav aria-label="Sessão" class="sidebar-foot">
<a class="" href="{{route('index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
      Voltar ao site
     </a>
<button data-preview-action="O logout depende da sessão Laravel." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M10 4H4v16h6m4-12 4 4-4 4m-5-4h11">
</path>
</svg>
      Sair
     </button>
</nav>
</aside>
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
<header class="dash-top">
<div class="cluster">
<button aria-controls="sidebar" aria-expanded="false" aria-label="Abrir menu" class="icon-button dash-menu" data-toggle="sidebar" type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 6h16M4 12h16M4 18h16">
</path>
</svg>
</button>
<span class="dash-title">
       Área do cliente
      </span>
</div>
<div class="cluster">
<label class="theme-select">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="4">
</circle>
<path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5">
</path>
</svg>
<span class="sr-only">
        Tema visual
       </span>
<select aria-label="Tema visual" data-theme-select="">
<option value="auto">
         Automático
        </option>
<option value="light">
         Claro
        </option>
<option value="dark">
         Escuro
        </option>
</select>
</label>
<a aria-label="Meu perfil" class="icon-button" href="{{route('cliente.perfil')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.5">
</circle>
<path d="M5 20v-2a7 7 0 0 1 14 0v2">
</path>
</svg>
</a>
</div>
</header>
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
