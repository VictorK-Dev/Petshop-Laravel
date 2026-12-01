<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Visão geral | PetSpace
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
<a aria-current="page" href="{{route('admin.index')}}">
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
<a href="{{route('admin.agendamentos.index')}}">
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
       Visão geral
      </h1>
<p>
       Acompanhe os indicadores e próximos atendimentos.
      </p>
</div>
<div class="stats">
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
        Agendamentos de hoje
       </span>
<strong>
        0
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
        Próximos atendimentos
       </span>
<strong>
        2
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="9" cy="8" r="3">
</circle>
<path d="M2 20v-2a7 7 0 0 1 14 0v2M16 5a3 3 0 0 1 0 6m3 2a5 5 0 0 1 3 5v2">
</path>
</svg>
        Clientes cadastrados
       </span>
<strong>
        1
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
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
        Animais cadastrados
       </span>
<strong>
        2
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m3 7 9-4 9 4v10l-9 4-9-4V7Zm0 0 9 5 9-5m-9 5v9">
</path>
</svg>
        Produtos ativos
       </span>
<strong>
        10
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="6" cy="6" r="3">
</circle>
<circle cx="6" cy="18" r="3">
</circle>
<path d="m8 8 13 13M8 16 21 3">
</path>
</svg>
        Serviços disponíveis
       </span>
<strong>
        4
       </strong>
</div>
</div>
<section class="surface stack">
<h2>
       Próximos atendimentos
      </h2>
<div class="table-wrap">
<table id="appointments">
<thead>
<tr>
<th scope="col">
           Código
          </th>
<th scope="col">
           Pet
          </th>
<th scope="col">
           Serviço
          </th>
<th scope="col">
           Data e horário
          </th>
<th scope="col">
           Valor
          </th>
<th scope="col">
           Status
          </th>
<th scope="col">
           Ações
          </th>
</tr>
</thead>
<tbody>
<tr data-filter="agendado" data-row="">
<td>
           #0001
          </td>
<td>
           Thor
          </td>
<td>
           Banho e tosa
          </td>
<td>
           01/12/2026 · 09h–10h
          </td>
<td>
           R$ 70,00
          </td>
<td>
<span class="status agendado">
            Agendado
           </span>
</td>
<td>
<a class="text-link" href="{{route('admin.agendamentos.detalhes')}}?exemplo=0001">
            Ver detalhes
           </a>
</td>
</tr>
<tr data-filter="agendado" data-row="">
<td>
           #0002
          </td>
<td>
           Luna
          </td>
<td>
           Consulta veterinária
          </td>
<td>
           03/12/2026 · 14h–15h
          </td>
<td>
           R$ 100,00
          </td>
<td>
<span class="status agendado">
            Agendado
           </span>
</td>
<td>
<a class="text-link" href="{{route('admin.agendamentos.detalhes')}}?exemplo=0002">
            Ver detalhes
           </a>
</td>
</tr>
<tr data-table-empty="" hidden="">
<td colspan="7">
           Nenhum resultado encontrado.
          </td>
</tr>
</tbody>
</table>
</div>
<a class="text-link" href="{{route('admin.agendamentos.index')}}">
       Ver todos os agendamentos
      </a>
</section>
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
</body>
</html>
