<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Animais | PetSpace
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
       Animais
      </h1>
<p>
       Consulte fichas e proprietários.
      </p>
</div>
<section class="surface stack">
<h2>
       Animais cadastrados
      </h2>
<div class="filters-line">
<div class="field">
<label for="pesquisa">
         Pesquisar
        </label>
<input data-table-search="animals" id="pesquisa" name="pesquisa" placeholder="Digite para pesquisar" type="search"/>
</div>
<div class="field">
<label for="filtro">
         Filtrar
        </label>
<select data-table-filter="" id="filtro" name="filtro">
<option selected="" value="">
          Todos
         </option>
<option value="cachorro">
          Cachorros
         </option>
<option value="gato">
          Gatos
         </option>
<option value="ave">
          Aves
         </option>
<option value="peixe">
          Peixes
         </option>
<option value="roedor">
          Roedores
         </option>
<option value="reptil">
          Répteis
         </option>
<option value="outros">
          Outros
         </option>
</select>
</div>
</div>
<div class="table-wrap">
<table id="animals">
<thead>
<tr>
<th scope="col">
           Nome
          </th>
<th scope="col">
           Espécie
          </th>
<th scope="col">
           Raça
          </th>
<th scope="col">
           Proprietário
          </th>
<th scope="col">
           Ações
          </th>
</tr>
</thead>
<tbody>
@foreach ($pets as $pet)
<tr data-filter="{{ $pet->species }}" data-row="">
<td>
           {{ $pet->name }}
          </td>
<td>
           {{ $pet->species }}
          </td>
<td>
           {{ $pet->race}}
          </td>
<td>
<a class="text-link" href="{{route('admin.clientes.detalhes', $pet->client)}}">
            {{ $pet->client->name }}
           </a>
</td>
<td>
<a class="text-link" href="{{route('admin.animais.detalhes', $pet)}}">
            Ver ficha
           </a>
</td>
</tr>
@endforeach
<tr data-table-empty="" hidden="">
<td colspan="5">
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
