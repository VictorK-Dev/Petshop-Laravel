<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Ficha do animal | PetSpace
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
@include('components.dashboard.sidebar-admin', ['assetPrefix' => '../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-admin')
<main class="dash-main" id="main">

<div class="page-heading">
<h1>
       Ficha do animal
      </h1>
<p>
       Consulta administrativa dos dados e histórico.
      </p>
</div>
<div class="stack" data-example="1">
<section class="surface stack">
<h2>
        Dados do animal
       </h2>
<div class="two">
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
         {{ $pet->name }}
         </dd>
<dt>
          Espécie
         </dt>
<dd>
         {{ $pet->species }}
         </dd>
<dt>
          Raça
         </dt>
<dd>
          {{ $pet->race}}
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          {{ $pet->sex }}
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
          {{ $pet->weight }} kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          {{ $pet->size }}
         </dd>
<dt>
          Observações
         </dt>
<dd>
          {{ $pet->observations }}
         </dd>
</dl>
</div>
</section>
<section class="surface stack">
<h2>
        Proprietário
       </h2>
<a class="text-link" href="{{route('admin.clientes.detalhes', $pet->client)}}">
        {{ $pet->client->name }}
       </a>
</section>
<section class="surface stack">
<h2>
        Histórico de atendimentos
       </h2>
<div class="table-wrap">
<table id="pet-history-0">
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
<tr data-filter="concluido" data-row="">
<td>
            #0003
           </td>
<td>
            Thor
           </td>
<td>
            Banho
           </td>
<td>
            20/11/2026 · 08h–09h
           </td>
<td>
            R$ 30,00
           </td>
<td>
<span class="status concluido">
             Concluído
            </span>
</td>
<td>
<a class="text-link" href="{{route('admin.agendamentos.detalhes')}}?exemplo=0003">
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
</section>
</div>
<a class="text-link" href="{{route('admin.animais.index')}}">
      Voltar aos animais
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
