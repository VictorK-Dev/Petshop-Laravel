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
<h3>(4 de 6 Implementados)</h3>
<div class="preview-map-links">
<a class="text-link" href="{{route('index')}}">
        index.blade.php
       </a>
<a class="text-link" href="{{route('produtos')}}">
        produtos.blade.php
       </a>
<a class="text-link" href="{{route('servicos')}}">
        servicos.blade.php
       </a>
<a class="text-link" href="{{route('sobre')}}">
        sobre.blade.php
       </a>
<a class="text-link" href="../403.html">
        403.html (Não implementado)
       </a>
<a class="text-link" href="../404.html">
        404.html (Não implementado)
       </a>
</div>
</section>
<section class="surface preview-map-card">
<h2>
       Autenticação
      </h2>
<h3> (3 de 5 Implementados)</h3>
<div class="preview-map-links">
<a class="text-link" href="{{route('cadastro')}}">
        auth/cadastro.blade.php
       </a>
<a class="text-link" href="{{route('login')}}">
        auth/login.blade.php
       </a>
<a class="text-link" href="{{route('recuperar')}}">
        auth/recuperar.blade.php
       </a>
<a class="text-link" href="../auth/redefinir.html">
        auth/redefinir.html (Não Implementado)
       </a>
<a class="text-link" href="../auth/completar-perfil.html">
        auth/completar-perfil.html (Não Implementado)
       </a>
</div>
</section>
<section class="surface preview-map-card">
<h2>
       Cliente
      </h2>
<h3>(10 de 10 Implementados)</h3>
<div class="preview-map-links">
<a class="text-link" href="{{route('cliente.index')}}">
        cliente/index.blade.php
       </a>
<a class="text-link" href="{{ route('cliente.perfil') }}">
        cliente/perfil.blade.php
       </a>
<h4>Pets</h4>
<a class="text-link" href="{{ route('cliente.pets.detalhes') }}">
        cliente/pet-detalhes.blade.php
       </a>
<a class="text-link" href="{{ route('cliente.pets.editar') }}">
        cliente/pet-editar.blade.php
       </a>
<a class="text-link" href="{{ route('cliente.pets.novo') }}">
        cliente/pet-novo.blade.php
       </a>
<a class="text-link" href="{{ route('cliente.pets.index') }}">
        cliente/pets.blade.php
       </a>
<h4>Agendamentos</h4>
<a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}">
        cliente/agendamento-detalhes.blade.php
       </a>
<a class="text-link" href="{{route('cliente.agendamentos.index')}}">
        cliente/agendamentos.blade.php
       </a>
<a class="text-link" href="{{route('cliente.agendamentos.agendar')}}">
        cliente/agendar.blade.php
       </a>
<a class="text-link" href="{{ route('cliente.agendamentos.reagendar') }}">
        cliente/reagendar.blade.php
       </a>

</div>
</section>
<section class="surface preview-map-card">
<h2>
       Administração
      </h2>
<h3>(0 de 24 Implementados)</h3>
<div class="preview-map-links">
<a class="text-link" href="admin/agendamento-detalhes.html">
        admin/agendamento-detalhes.html
       </a>
<a class="text-link" href="admin/agendamentos.html">
        admin/agendamentos.html
       </a>
<a class="text-link" href="admin/animais.html">
        admin/animais.html
       </a>
<a class="text-link" href="admin/animal-detalhes.html">
        admin/animal-detalhes.html
       </a>
<a class="text-link" href="admin/categorias.html">
        admin/categorias.html
       </a>
<a class="text-link" href="admin/categorias/detalhes.html">
        admin/categorias/detalhes.html
       </a>
<a class="text-link" href="admin/categorias/editar.html">
        admin/categorias/editar.html
       </a>
<a class="text-link" href="admin/categorias/novo.html">
        admin/categorias/novo.html
       </a>
<a class="text-link" href="admin/cliente-detalhes.html">
        admin/cliente-detalhes.html
       </a>
<a class="text-link" href="admin/clientes.html">
        admin/clientes.html
       </a>
<a class="text-link" href="admin/index.html">
        admin/index.html
       </a>
<a class="text-link" href="admin/marcas.html">
        admin/marcas.html
       </a>
<a class="text-link" href="admin/marcas/detalhes.html">
        admin/marcas/detalhes.html
       </a>
<a class="text-link" href="admin/marcas/editar.html">
        admin/marcas/editar.html
       </a>
<a class="text-link" href="admin/marcas/novo.html">
        admin/marcas/novo.html
       </a>
<a class="text-link" href="admin/perfil.html">
        admin/perfil.html
       </a>
<a class="text-link" href="admin/produtos.html">
        admin/produtos.html
       </a>
<a class="text-link" href="admin/produtos/detalhes.html">
        admin/produtos/detalhes.html
       </a>
<a class="text-link" href="admin/produtos/editar.html">
        admin/produtos/editar.html
       </a>
<a class="text-link" href="admin/produtos/novo.html">
        admin/produtos/novo.html
       </a>
<a class="text-link" href="admin/servicos.html">
        admin/servicos.html
       </a>
<a class="text-link" href="admin/servicos/detalhes.html">
        admin/servicos/detalhes.html
       </a>
<a class="text-link" href="admin/servicos/editar.html">
        admin/servicos/editar.html
       </a>
<a class="text-link" href="admin/servicos/novo.html">
        admin/servicos/novo.html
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
