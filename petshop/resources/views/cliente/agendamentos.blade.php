<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Meus agendamentos | PetSpace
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
       Meus agendamentos
      </h1>
<p>
       Acompanhe reservas e histórico de atendimentos.
      </p>
</div>
<div class="actions-head">
<a class="button primary" href="{{route('cliente.agendamentos.agendar')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 5v14M5 12h14">
</path>
</svg>
       Novo agendamento
      </a>
</div>
<section class="surface stack">
<div class="filters-line">
<div class="field">
<label for="pesquisa">
         Pesquisar
        </label>
<input data-table-search="appointments" id="pesquisa" name="pesquisa" placeholder="Digite para pesquisar" type="search"/>
</div>
<div class="field">
<label for="filtro">
         Filtrar
        </label>
<select data-table-filter="" id="filtro" name="filtro">
<option selected="" value="">
          Todos
         </option>
<option value="agendado">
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
</div>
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
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0003">
            Ver detalhes
           </a>
</td>
</tr>
<tr data-filter="cancelado" data-row="">
<td>
           #0004
          </td>
<td>
           Luna
          </td>
<td>
           Consulta veterinária
          </td>
<td>
           18/11/2026 · 15h–16h
          </td>
<td>
           R$ 100,00
          </td>
<td>
<span class="status cancelado">
            Cancelado
           </span>
</td>
<td>
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0004">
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
