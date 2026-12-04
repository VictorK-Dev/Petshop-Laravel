<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Detalhes de serviço | PetSpace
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
       Detalhes de serviço
      </h1>
<p>
       Visualize as informações do registro.
      </p>
</div>
<section class="surface stack">
<dl class="data-list">
<dt>
        Nome
       </dt>
<dd>
        {{ $service->name }}
       </dd>
<dt>
        Descrição
       </dt>
<dd>
        {{ $service->description }}
       </dd>
<dt>
        Preço
       </dt>
<dd>
        R$ {{ number_format($service->price, 2, ',', '.') }}
       </dd>
<dt>
        Duração
       </dt>
<dd>
        {{ $service->duration }} minutos
       </dd>
</dl>
<a class="button primary" href="{{route('admin.servicos.editar', $service)}}">
       Editar
      </a>
</section>
<a class="text-link" href="{{route('admin.servicos.index')}}">
      Voltar à lista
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
<script defer="" src="../../../js/main.js">
</script>
<script defer="" src="../../../js/example.js">
</script>
</body>
</html>
