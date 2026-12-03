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
       Olá, cliente!
      </h1>
<p>
       Cuide de seus companheiros e acompanhe seus atendimentos.
      </p>
</div>
<div class="stats">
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
        Pets cadastrados
       </span>
<strong>
        2
       </strong>
</div>
<div class="surface stat">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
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
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
        Atendimentos concluídos
       </span>
<strong>
        1
       </strong>
</div>
</div>
<div class="stack">
<section class="surface stack">
<h2>
        Próximos agendamentos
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
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0001">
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
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0002">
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
<a class="text-link" href="{{route('cliente.agendamentos.index')}}">
        Ver todos os agendamentos
       </a>
</section>
<section class="surface stack">
<h2>
        Meus pets
       </h2>
<div class="grid">
<article class="pet-card">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/cachorro.jpg" width="400"/>
<div class="pet-body">
<h3>
           Thor
          </h3>
<p class="muted">
           Cachorro · Golden Retriever
          </p>
<p>
           Macho · 3 anos · 28 kg
          </p>
<div class="cluster">
<a class="text-link" href="{{route('cliente.pets.detalhes')}}?exemplo=1">
            Ver ficha
           </a>
<a class="text-link" href="{{route('cliente.pets.editar')}}?exemplo=1">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m4 16 12-12 4 4L8 20H4v-4Zm10-10 4 4">
</path>
</svg>
            Editar
           </a>
<button aria-label="Excluir Thor" class="button danger" data-confirm="Excluir o pet Thor? O histórico deverá ser preservado." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7">
</path>
</svg>
</button>
</div>
<a class="button primary full" href="{{route('cliente.agendamentos.agendar')}}?pet=1">
           Agendar serviço
          </a>
</div>
</article>
<article class="pet-card">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/gato.jpg" width="400"/>
<div class="pet-body">
<h3>
           Luna
          </h3>
<p class="muted">
           Gato · Sem raça definida
          </p>
<p>
           Fêmea · 2 anos · 4 kg
          </p>
<div class="cluster">
<a class="text-link" href="{{route('cliente.pets.detalhes')}}?exemplo=2">
            Ver ficha
           </a>
<a class="text-link" href="{{route('cliente.pets.editar')}}?exemplo=2">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m4 16 12-12 4 4L8 20H4v-4Zm10-10 4 4">
</path>
</svg>
            Editar
           </a>
<button aria-label="Excluir Luna" class="button danger" data-confirm="Excluir o pet Luna? O histórico deverá ser preservado." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7">
</path>
</svg>
</button>
</div>
<a class="button primary full" href="{{route('cliente.agendamentos.agendar')}}?pet=2">
           Agendar serviço
          </a>
</div>
</article>
</div>
<a class="text-link" href="{{route('cliente.pets.index')}}">
        Gerenciar pets
       </a>
</section>
</div>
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
