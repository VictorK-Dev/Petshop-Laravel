<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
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
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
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
<div class="field">
<label for="filtro">
         Filtrar
        </label>
<select data-table-filter="" id="filtro" name="filtro">
<option selected="" value="">
          Todos
         </option>
<option value="ativo">
          Ativos
         </option>
<option value="inativo">
          Inativos
         </option>
</select>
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
           Situação
          </th>
<th scope="col">
           Ações
          </th>
</tr>
</thead>
<tbody>
<tr data-filter="ativo" data-row="">
<td>
           Banho
          </td>
<td>
           R$ 30,00
          </td>
<td>
           60 min
          </td>
<td>
<span class="status">
            Ativo
           </span>
</td>
<td>
<div class="table-actions">
<a class="button secondary" href="{{route('admin.servicos.detalhes')}}?exemplo=1">
             Ver
            </a>
<a class="button secondary" href="{{route('admin.servicos.editar')}}?exemplo=1">
             Editar
            </a>
<button class="button ghost" data-confirm="Desativar este registro? Ele deixará de aparecer no catálogo público." type="button">
             Desativar
            </button>
<button class="button danger" data-confirm="Excluir este registro? O servidor verificará vínculos antes de permitir a operação." type="button">
             Excluir
            </button>
</div>
</td>
</tr>
<tr data-filter="ativo" data-row="">
<td>
           Tosa
          </td>
<td>
           R$ 40,00
          </td>
<td>
           60 min
          </td>
<td>
<span class="status">
            Ativo
           </span>
</td>
<td>
<div class="table-actions">
<a class="button secondary" href="{{route('admin.servicos.detalhes')}}?exemplo=2">
             Ver
            </a>
<a class="button secondary" href="{{route('admin.servicos.editar')}}?exemplo=2">
             Editar
            </a>
<button class="button ghost" data-confirm="Desativar este registro? Ele deixará de aparecer no catálogo público." type="button">
             Desativar
            </button>
<button class="button danger" data-confirm="Excluir este registro? O servidor verificará vínculos antes de permitir a operação." type="button">
             Excluir
            </button>
</div>
</td>
</tr>
<tr data-filter="ativo" data-row="">
<td>
           Banho e tosa
          </td>
<td>
           R$ 70,00
          </td>
<td>
           60 min
          </td>
<td>
<span class="status">
            Ativo
           </span>
</td>
<td>
<div class="table-actions">
<a class="button secondary" href="{{route('admin.servicos.detalhes')}}?exemplo=3">
             Ver
            </a>
<a class="button secondary" href="{{route('admin.servicos.editar')}}?exemplo=3">
             Editar
            </a>
<button class="button ghost" data-confirm="Desativar este registro? Ele deixará de aparecer no catálogo público." type="button">
             Desativar
            </button>
<button class="button danger" data-confirm="Excluir este registro? O servidor verificará vínculos antes de permitir a operação." type="button">
             Excluir
            </button>
</div>
</td>
</tr>
<tr data-filter="ativo" data-row="">
<td>
           Consulta veterinária
          </td>
<td>
           R$ 100,00
          </td>
<td>
           60 min
          </td>
<td>
<span class="status">
            Ativo
           </span>
</td>
<td>
<div class="table-actions">
<a class="button secondary" href="{{route('admin.servicos.detalhes')}}?exemplo=4">
             Ver
            </a>
<a class="button secondary" href="{{route('admin.servicos.editar')}}?exemplo=4">
             Editar
            </a>
<button class="button ghost" data-confirm="Desativar este registro? Ele deixará de aparecer no catálogo público." type="button">
             Desativar
            </button>
<button class="button danger" data-confirm="Excluir este registro? O servidor verificará vínculos antes de permitir a operação." type="button">
             Excluir
            </button>
</div>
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
<script defer="" src="../../../js/main.js">
</script>
</body>
</html>
