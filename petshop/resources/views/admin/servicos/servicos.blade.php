<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Serviços | PetSpace
  </title>
<link href="../../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../../../js/theme.js">
</script>
<link href="../../../css/tokens.css" rel="stylesheet"/>
<link href="../../../css/base.css" rel="stylesheet"/>
<link href="../../../css/layout.css" rel="stylesheet"/>
<link href="../../../css/pages.css" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
@include('components.dashboard.sidebar-admin', ['assetPrefix' => '../../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-admin')
<main class="dash-main" id="main">
<div class="page-heading">
<h1>
       Serviços
      </h1>
<p>
       Gerencie os registros cadastrados.
      </p>
</div>
<div class="actions-head">
<a class="button primary" href="{{route('admin.servicos.novo')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 5v14M5 12h14">
</path>
</svg>
       Cadastrar serviço
      </a>
</div>
<section class="surface stack">
<h2>
       Registros
      </h2>
<div class="filters-line">
<div class="field">
<label for="pesquisa">
         Pesquisar
        </label>
<input data-table-search="records" id="pesquisa" name="pesquisa" placeholder="Digite para pesquisar" type="search"/>
</div>
</div>
<div class="table-wrap">
<table id="records">
<thead>
<tr>
<th scope="col">
           Nome
          </th>
<th scope="col">
           Preço
          </th>
<th scope="col">
           Duração
          </th>
<th scope="col">
           Ações
          </th>
</tr>
</thead>
<tbody>
@foreach ($services as $service)
<tr data-row="">
<td>
           {{ $service->name }}
          </td>
<td>
           R$ {{ $service->price }}
          </td>
<td>
           {{$service->duration}} min
          </td>
<td>
<div class="table-actions">
<a class="button secondary" href="{{route('admin.servicos.detalhes', $service)}}">
             Ver
            </a>
<a class="button secondary" href="{{route('admin.servicos.editar', $service)}}">
             Editar
            </a>
<form action="{{ route('admin.servicos.destroy', $service->id) }}"
      method="POST"
      onsubmit="return confirm('Tem certeza que deseja excluir este serviço?')">

    @csrf
    @method('DELETE')

    <button type="submit" class="button danger">
        Excluir
    </button>

</form>
</div>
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
<script defer="" src="../../../js/main.js">
</script>
</body>
</html>
