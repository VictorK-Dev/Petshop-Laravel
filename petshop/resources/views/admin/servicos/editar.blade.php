<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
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
<aside class="sidebar" id="sidebar">
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../../../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../../../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<div class="sidebar-title">
     Painel administrativo
    </div>
<nav aria-label="Menu da área">
<a href="{{route('admin.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="7" rx="1" width="7" x="3" y="3">
</rect>
<rect height="7" rx="1" width="7" x="14" y="3">
</rect>
<rect height="7" rx="1" width="7" x="3" y="14">
</rect>
<rect height="7" rx="1" width="7" x="14" y="14">
</rect>
</svg>
      Visão geral
     </a>
<a href="{{route('admin.agendamentos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
      Agendamentos
     </a>
<a aria-current="page" href="{{route('admin.servicos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="6" cy="6" r="3">
</circle>
<circle cx="6" cy="18" r="3">
</circle>
<path d="m8 8 13 13M8 16 21 3">
</path>
</svg>
      Serviços
     </a>
<a href="{{route('admin.clientes.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="9" cy="8" r="3">
</circle>
<path d="M2 20v-2a7 7 0 0 1 14 0v2M16 5a3 3 0 0 1 0 6m3 2a5 5 0 0 1 3 5v2">
</path>
</svg>
      Clientes
     </a>
<a href="{{route('admin.animais.index')}}">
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
      Animais
     </a>
</nav>
<nav aria-label="Sessão" class="sidebar-foot">
<a class="" href="{{route('index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
      Voltar ao site
     </a>
<button data-preview-action="O logout depende da sessão Laravel." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M10 4H4v16h6m4-12 4 4-4 4m-5-4h11">
</path>
</svg>
      Sair
     </button>
</nav>
</aside>
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
<header class="dash-top">
<div class="cluster">
<button aria-controls="sidebar" aria-expanded="false" aria-label="Abrir menu" class="icon-button dash-menu" data-toggle="sidebar" type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 6h16M4 12h16M4 18h16">
</path>
</svg>
</button>
<span class="dash-title">
       Painel administrativo
      </span>
</div>
<div class="cluster">
<label class="theme-select">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="4">
</circle>
<path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5">
</path>
</svg>
<span class="sr-only">
        Tema visual
       </span>
<select aria-label="Tema visual" data-theme-select="">
<option value="auto">
         Automático
        </option>
<option value="light">
         Claro
        </option>
<option value="dark">
         Escuro
        </option>
</select>
</label>
</div>
</header>
<main class="dash-main" id="main">
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Editar serviço
      </h1>
<p>
       Edite os dados do registro. A ausência de um novo arquivo mantém a imagem atual.
      </p>
</div>
<form class="surface stack" data-laravel-action="/admin/servicos/{id}" data-laravel-method="PATCH" data-preview-form="" enctype="multipart/form-data" method="post">
<div class="form-grid">
<div class="field">
<label for="nome">
         Nome *
        </label>
<input id="nome" name="nome" required="" type="text" value="Banho"/>
</div>
<div class="field span">
<label for="descricao">
         Descrição *
        </label>
<textarea id="descricao" name="descricao" required="">Higienização e secagem do pet.</textarea>
</div>
<div class="field">
<label for="imagem">
         Imagem do serviço
        </label>
<input accept="image/jpeg,image/png,image/webp" data-image-preview="preview-imagem" id="imagem" name="imagem" type="file"/>
</div>
<img alt="Prévia do arquivo selecionado" class="preview-photo" hidden="" id="preview-imagem"/>
<div class="field">
<label for="preco">
         Preço (R$) *
        </label>
<input id="preco" min="0" name="preco" required="" step="0.01" type="number" value="30"/>
</div>
<div class="field">
<label for="duracao_minutos">
         Duração (minutos) *
        </label>
<input id="duracao_minutos" max="240" min="1" name="duracao_minutos" required="" step="1" type="number" value="60"/>
</div>
<label class="check">
<input checked="" name="ativo" type="checkbox" value="1"/>
        Registro ativo
       </label>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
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
<script id="example-data" type="application/json">
      [{"nome": "Banho", "ativo": true, "descricao": "Higienização e secagem do pet.", "preco": 30, "duracao_minutos": 60}, {"nome": "Tosa", "ativo": true, "descricao": "Corte e manutenção da pelagem.", "preco": 40, "duracao_minutos": 60}, {"nome": "Banho e tosa", "ativo": true, "descricao": "Higienização e cuidados com a pelagem.", "preco": 70, "duracao_minutos": 60}, {"nome": "Consulta veterinária", "ativo": true, "descricao": "Avaliação de saúde e orientação veterinária.", "preco": 100, "duracao_minutos": 60}]
     </script>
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
