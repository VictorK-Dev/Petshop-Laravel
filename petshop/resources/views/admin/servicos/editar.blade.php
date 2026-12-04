<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Editar serviço | PetSpace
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
       Editar serviço
      </h1>
<p>
       Edite os dados do registro. A ausência de um novo arquivo mantém a imagem atual.
      </p>
</div>
<form class="surface stack" action="{{ route('admin.servicos.update', $service) }}" method="post">
<div class="form-grid">
<div class="field">
@csrf
@method('PUT')
<label for="nome">
         Nome *
        </label>
<input id="nome" name="name" required="" type="text" value="{{ old('name', $service->name) }}"/>
</div>
<div class="field span">
<label for="descricao">
         Descrição *
        </label>
<textarea id="descricao" name="description" required="">{{ old('description', $service->description) }}</textarea>
</div>
<div class="field">
<label for="preco">
         Preço (R$) *
        </label>
<input id="preco" min="0" name="price" required="" step="0.01" type="number" value="{{ old('price', $service->price) }}"/>
</div>
<div class="field">
<label for="duracao_minutos">
         Duração (minutos) *
        </label>
<input id="duracao_minutos" max="240" min="1" name="duration" required="" step="1" type="number" value="{{ old('duration', $service->duration) }}"/>
</div>
</div>
<div class="form-actions">
<a class="button secondary" href="{{route('admin.servicos.index')}}">
        Voltar
       </a>
<button class="button primary" type="submit">
        Salvar alterações
       </button>
</div>
</form>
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
<script defer="" src="../../../js/example.js">
</script>
</body>
</html>
