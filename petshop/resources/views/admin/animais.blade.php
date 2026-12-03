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
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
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
<tr data-filter="cachorro" data-row="">
<td>
           Thor
          </td>
<td>
           Cachorro
          </td>
<td>
           Golden Retriever
          </td>
<td>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
            Cliente de exemplo
           </a>
</td>
<td>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=1">
            Ver ficha
           </a>
</td>
</tr>
<tr data-filter="gato" data-row="">
<td>
           Luna
          </td>
<td>
           Gato
          </td>
<td>
           Sem raça definida
          </td>
<td>
<a class="text-link" href="{{route('admin.clientes.detalhes')}}">
            Cliente de exemplo
           </a>
</td>
<td>
<a class="text-link" href="{{route('admin.animais.detalhes')}}?exemplo=2">
            Ver ficha
           </a>
</td>
</tr>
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
