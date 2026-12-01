<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Detalhes do atendimento | PetSpace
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
     Painel administrativo
    </div>
<nav aria-label="Menu da área">
<a href="{{route('admin.index')}}">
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
<a aria-current="page" href="{{route('admin.agendamentos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
      Agendamentos
     </a>
<a href="{{route('admin.servicos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="6" cy="6" r="3">
</circle>
<circle cx="6" cy="18" r="3">
</circle>
<path d="m8 8 13 13M8 16 21 3">
</path>
</svg>
      Serviços
     </a>
<a href="{{route('admin.clientes.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="9" cy="8" r="3">
</circle>
<path d="M2 20v-2a7 7 0 0 1 14 0v2M16 5a3 3 0 0 1 0 6m3 2a5 5 0 0 1 3 5v2">
</path>
</svg>
      Clientes
     </a>
<a href="{{route('admin.animais.index')}}">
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
      Animais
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
       Painel administrativo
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
</div>
</header>
<main class="dash-main" id="main">
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Detalhes do atendimento
      </h1>
<p>
       Dados da reserva, do cliente e do animal.
      </p>
</div>
<div class="stack" data-example="0001">
<div class="two">
<section class="surface stack">
<h2>
         Informações do atendimento
        </h2>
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
</section>
<section class="surface stack">
<h2>
         Cliente responsável
        </h2>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Cliente de exemplo
         </dd>
<dt>
          E-mail
         </dt>
<dd>
          exemplo@example.com
         </dd>
<dt>
          Telefone
         </dt>
<dd>
          (00) 00000-0000
         </dd>
</dl>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
         Visualizar perfil do cliente
        </a>
</section>
</div>
<section class="surface stack">
<h2>
        Ficha do animal
       </h2>
<div class="two">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/cachorro.jpg" width="400"/>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Thor
         </dd>
<dt>
          Espécie
         </dt>
<dd>
          Cachorro
         </dd>
<dt>
          Raça
         </dt>
<dd>
          Golden Retriever
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          Macho
         </dd>
<dt>
          Idade
         </dt>
<dd>
          3 anos
         </dd>
<dt>
          Peso
         </dt>
<dd>
          28 kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          Grande
         </dd>
<dt>
          Observações
         </dt>
<dd>
          Não informadas
         </dd>
</dl>
</div>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=1">
        Visualizar ficha completa
       </a>
</section>
<form class="surface stack" data-laravel-action="/admin/agendamentos/{id}/status" data-laravel-method="PATCH" data-preview-form="" method="post">
<h2>
        Gerenciar atendimento
       </h2>
<div class="field">
<label for="status-0001">
         Status *
        </label>
<select id="status-0001" name="status" required="">
<option selected="" value="agendado">
          Agendado
         </option>
<option value="em_atendimento">
          Em atendimento
         </option>
<option value="concluido">
          Concluído
         </option>
<option value="cancelado">
          Cancelado
         </option>
<option value="nao_compareceu">
          Não compareceu
         </option>
</select>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<button class="button primary" type="submit">
         Atualizar status
        </button>
</div>
</form>
</div>
<div class="stack" data-example="0002" hidden="">
<div class="two">
<section class="surface stack">
<h2>
         Informações do atendimento
        </h2>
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
</section>
<section class="surface stack">
<h2>
         Cliente responsável
        </h2>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Cliente de exemplo
         </dd>
<dt>
          E-mail
         </dt>
<dd>
          exemplo@example.com
         </dd>
<dt>
          Telefone
         </dt>
<dd>
          (00) 00000-0000
         </dd>
</dl>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
         Visualizar perfil do cliente
        </a>
</section>
</div>
<section class="surface stack">
<h2>
        Ficha do animal
       </h2>
<div class="two">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/gato.jpg" width="400"/>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Luna
         </dd>
<dt>
          Espécie
         </dt>
<dd>
          Gato
         </dd>
<dt>
          Raça
         </dt>
<dd>
          Sem raça definida
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          Fêmea
         </dd>
<dt>
          Idade
         </dt>
<dd>
          2 anos
         </dd>
<dt>
          Peso
         </dt>
<dd>
          4 kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          Pequeno
         </dd>
<dt>
          Observações
         </dt>
<dd>
          Não informadas
         </dd>
</dl>
</div>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=2">
        Visualizar ficha completa
       </a>
</section>
<form class="surface stack" data-laravel-action="/admin/agendamentos/{id}/status" data-laravel-method="PATCH" data-preview-form="" method="post">
<h2>
        Gerenciar atendimento
       </h2>
<div class="field">
<label for="status-0002">
         Status *
        </label>
<select id="status-0002" name="status" required="">
<option selected="" value="agendado">
          Agendado
         </option>
<option value="em_atendimento">
          Em atendimento
         </option>
<option value="concluido">
          Concluído
         </option>
<option value="cancelado">
          Cancelado
         </option>
<option value="nao_compareceu">
          Não compareceu
         </option>
</select>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<button class="button primary" type="submit">
         Atualizar status
        </button>
</div>
</form>
</div>
<div class="stack" data-example="0003" hidden="">
<div class="two">
<section class="surface stack">
<h2>
         Informações do atendimento
        </h2>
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
</section>
<section class="surface stack">
<h2>
         Cliente responsável
        </h2>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Cliente de exemplo
         </dd>
<dt>
          E-mail
         </dt>
<dd>
          exemplo@example.com
         </dd>
<dt>
          Telefone
         </dt>
<dd>
          (00) 00000-0000
         </dd>
</dl>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
         Visualizar perfil do cliente
        </a>
</section>
</div>
<section class="surface stack">
<h2>
        Ficha do animal
       </h2>
<div class="two">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/cachorro.jpg" width="400"/>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Thor
         </dd>
<dt>
          Espécie
         </dt>
<dd>
          Cachorro
         </dd>
<dt>
          Raça
         </dt>
<dd>
          Golden Retriever
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          Macho
         </dd>
<dt>
          Idade
         </dt>
<dd>
          3 anos
         </dd>
<dt>
          Peso
         </dt>
<dd>
          28 kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          Grande
         </dd>
<dt>
          Observações
         </dt>
<dd>
          Não informadas
         </dd>
</dl>
</div>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=1">
        Visualizar ficha completa
       </a>
</section>
<p class="notice">
       Atendimento encerrado; o histórico permanece disponível.
      </p>
</div>
<div class="stack" data-example="0004" hidden="">
<div class="two">
<section class="surface stack">
<h2>
         Informações do atendimento
        </h2>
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
</section>
<section class="surface stack">
<h2>
         Cliente responsável
        </h2>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Cliente de exemplo
         </dd>
<dt>
          E-mail
         </dt>
<dd>
          exemplo@example.com
         </dd>
<dt>
          Telefone
         </dt>
<dd>
          (00) 00000-0000
         </dd>
</dl>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
         Visualizar perfil do cliente
        </a>
</section>
</div>
<section class="surface stack">
<h2>
        Ficha do animal
       </h2>
<div class="two">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/gato.jpg" width="400"/>
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
          Luna
         </dd>
<dt>
          Espécie
         </dt>
<dd>
          Gato
         </dd>
<dt>
          Raça
         </dt>
<dd>
          Sem raça definida
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          Fêmea
         </dd>
<dt>
          Idade
         </dt>
<dd>
          2 anos
         </dd>
<dt>
          Peso
         </dt>
<dd>
          4 kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          Pequeno
         </dd>
<dt>
          Observações
         </dt>
<dd>
          Não informadas
         </dd>
</dl>
</div>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=2">
        Visualizar ficha completa
       </a>
</section>
<p class="notice">
       Atendimento encerrado; o histórico permanece disponível.
      </p>
</div>
<a class="text-link" href="{{route('admin.agendamentos.index')}}">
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
