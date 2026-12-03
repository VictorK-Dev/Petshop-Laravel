<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Clientes | PetSpace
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
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Clientes
      </h1>
<p>
       Consulte os dados dos clientes, sem editar suas contas.
      </p>
</div>
<section class="surface stack">
<h2>
       Clientes cadastrados
      </h2>
<div class="filters-line">
<div class="field">
<label for="pesquisa">
         Pesquisar
        </label>
<input data-table-search="clients" id="pesquisa" name="pesquisa" placeholder="Digite para pesquisar" type="search"/>
</div>
</div>
<div class="table-wrap">
<table id="clients">
<thead>
<tr>
<th scope="col">
           Nome
          </th>
<th scope="col">
           E-mail
          </th>
<th scope="col">
           Telefone
          </th>
<th scope="col">
           Ações
          </th>
</tr>
</thead>
<tbody>
<tr data-row="">
<td>
           Cliente de exemplo
          </td>
<td>
           exemplo@example.com
          </td>
<td>
           (00) 00000-0000
          </td>
<td>
<a class="text-link" href="{{ route('admin.clientes.detalhes') }}">
            Ver perfil
           </a>
</td>
</tr>
<tr data-table-empty="" hidden="">
<td colspan="4">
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
