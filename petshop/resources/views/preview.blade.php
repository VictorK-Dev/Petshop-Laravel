<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Mapa de telas | PetSpace
  </title>
<link href="../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../js/theme.js">
</script>
<link href="../css/tokens.css" rel="stylesheet"/>
<link href="../css/base.css" rel="stylesheet"/>
<link href="../css/layout.css" rel="stylesheet"/>
<link href="../css/pages.css" rel="stylesheet"/>
<link href="../css/restritas.css" rel="stylesheet"/></head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Cabeçalho e conteúdo público -->
<header class="site-header">
<div class="container header-main">
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<form action="{{route('produtos')}}" class="search-box" method="get" role="search">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="10.5" cy="10.5" r="6.5">
</circle>
<path d="m16 16 5 5">
</path>
</svg>
<label class="sr-only" for="header-q">
      Buscar produtos
     </label>
<input id="header-q" name="q" placeholder="O que seu pet precisa?" type="search"/>
<button aria-label="Buscar" type="submit">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 12h15m-6-6 6 6-6 6">
</path>
</svg>
</button>
</form>
<div class="header-actions">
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
<a aria-label="Minha conta" class="button secondary account-link" href="{{route('login')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.5">
</circle>
<path d="M5 20v-2a7 7 0 0 1 14 0v2">
</path>
</svg>
<span>
       Minha conta
      </span>
</a>
<button aria-controls="public-nav" aria-expanded="false" aria-label="Menu" class="icon-button mobile-nav" data-toggle="public-nav" type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 6h16M4 12h16M4 18h16">
</path>
</svg>
</button>
</div>
</div>
<nav aria-label="Principal" class="public-nav" id="public-nav">
<div class="container">
<a href="{{route('index')}}">
      Início
     </a>
<a href="{{route('produtos')}}">
      Produtos
     </a>
<a href="{{route('servicos')}}">
      Serviços
     </a>
<a href="{{route('sobre')}}">
      Sobre nós
     </a>
</div>
</nav>
</header>
<main id="main">
<div class="container section">
<div class="page-heading">
<h1>
      Mapa de telas
     </h1>
<p class="preview-intro">
      Acesso às páginas de desenvolvimento sem simular autenticação. Remover esta página na integração Laravel.
     </p>
</div>
<div class="preview-map-grid">
<section class="surface preview-map-card">
<h2>
       Públicas
      </h2>
<div class="preview-map-links">
<a class="text-link" href="{{route('index')}}">
        index
       </a>
<a class="text-link" href="{{route('produtos')}}">
        produtos
       </a>
<a class="text-link" href="{{route('servicos')}}">
        servicos
       </a>
<a class="text-link" href="{{route('sobre')}}">
        sobre
       </a>
</div>
</section>
<section class="surface preview-map-card">
<h2>
       Autenticação
      </h2>
<div class="preview-map-links">
<a class="text-link" href="{{route('cadastro')}}">
        auth/cadastro
       </a>
<a class="text-link" href="{{route('login')}}">
        auth/login
       </a>
<a class="text-link" href="{{route('recuperar')}}">
        auth/recuperar
       </a>
</div>
</section>
<section class="surface preview-map-card">
<h2>
       Cliente
      </h2>
<div class="preview-map-links">
<a class="text-link" href="{{route('cliente.index')}}">
        cliente/index
       </a>
<h4>Pets</h4>
<a class="text-link" href="{{ route('cliente.pets.detalhes') }}">
        cliente/pet-detalhes
       </a>
<a class="text-link" href="{{ route('cliente.pets.editar') }}">
        cliente/pet-editar
       </a>
<a class="text-link" href="{{ route('cliente.pets.novo') }}">
        cliente/pet-novo
       </a>
<a class="text-link" href="{{ route('cliente.pets.index') }}">
        cliente/pets
       </a>
<h4>Agendamentos</h4>
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}">
        cliente/agendamento-detalhes
       </a>
<a class="text-link" href="{{route('cliente.agendamentos.index')}}">
        cliente/agendamentos
       </a>
<a class="text-link" href="{{route('cliente.agendamentos.agendar')}}">
        cliente/agendar
       </a>
<a class="text-link" href="{{ route('cliente.agendamentos.reagendar') }}">
        cliente/reagendar
       </a>

</div>
</section>
<section class="surface preview-map-card">
<h2>
       Administração
      </h2>
<div class="preview-map-links">
<a class="text-link" href="{{route('admin.index')}}">
       admin/index
</a>
<h4>Agendamentos</h4>
<a class="text-link" href="{{ route('admin.agendamentos.detalhes') }}">
        admin/agendamento-detalhes
       </a>
<a class="text-link" href="{{ route('admin.agendamentos.index') }}">
        admin/agendamentos
       </a>
<h4>Animais</h4>
<a class="text-link" href="{{ route('admin.animais.index') }}">
        admin/animais
       </a>
<a class="text-link" href="{{route('admin.animais.detalhes')}}">
        admin/animal-detalhes
       </a>
<h4>Clientes</h4>
<a class="text-link" href="{{ route('admin.clientes.detalhes') }}">
        admin/cliente-detalhes
       </a>
<a class="text-link" href="{{ route('admin.clientes.index') }}">
        admin/clientes
       </a>
<h4>Serviços</h4>
<a class="text-link" href="{{route('admin.servicos.index')}}">
        admin/servicos/servicos
       </a>
<a class="text-link" href="{{route('admin.servicos.detalhes')}}">
        admin/servicos/detalhes
       </a>
<a class="text-link" href="{{route('admin.servicos.editar')}}">
        admin/servicos/editar
       </a>
<a class="text-link" href="{{route('admin.servicos.novo')}}">
        admin/servicos/novo
       </a>
</div>
</section>
</div>
</div>
</main>
<!-- Rodapé e navegação de prévia -->
<footer class="site-footer">
<div class="container">
<div class="footer-main">
<div>
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<p class="small muted">
       Um universo de cuidado para seu pet.
      </p>
</div>
<nav aria-label="Rodapé">
<a class="text-link" href="{{ route('produtos') }}">
       Produtos
      </a>
<a class="text-link" href="{{ route('servicos') }}">
       Serviços
      </a>
<a class="text-link" href="{{ route('sobre') }}">
       Sobre nós
      </a>
</nav>
</div>
<div class="footer-bottom">
<span>
      © 2026 PetSpace
     </span>
<span>
      Projeto acadêmico · UFVJM
     </span>
</div>
</div>
</footer>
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
<script defer="" src="../js/main.js">
</script>
</body>
</html>
