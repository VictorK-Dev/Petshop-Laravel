<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Sobre nós | PetSpace
  </title>
<link href="../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../js/theme.js">
</script>
<link href="../css/tokens.css" rel="stylesheet"/>
<link href="../css/base.css" rel="stylesheet"/>
<link href="../css/layout.css" rel="stylesheet"/>
<link href="../css/pages.css" rel="stylesheet"/>
<link href="../css/sobre-marca.css" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Cabeçalho e conteúdo público -->
<header class="site-header">
<div class="container header-main">
<a aria-label="PetSpace, início" class="brand" href="{{ route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<form action="{{ route('produtos')}}" class="search-box" method="get" role="search">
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
<a aria-label="Minha conta" class="button secondary account-link" href="{{ route('login')}}">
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
<a href="{{ route('index')}}">
      Início
     </a>
<a href="{{ route('produtos')}}">
      Produtos
     </a>
<a href="{{ route('servicos')}}">
      Serviços
     </a>
<a aria-current="page" href="{{ route('sobre')}}">
      Sobre nós
     </a>
</div>
</nav>
</header>
<main id="main">
<section class="container section">
<div class="hero-panel">
<div class="hero-copy">
<span class="eyebrow">
       Sobre a PetSpace
      </span>
<h1>
       Um universo de cuidado para seu pet.
      </h1>
<p>
       Um projeto acadêmico que une tecnologia, praticidade e bem-estar animal.
      </p>
</div>
<img alt="" class="hero-art" fetchpriority="high" height="500" src="../assets/images/fotos/hero.jpg" width="800"/>
</div>
</section>
<!-- Nossa proposta e identidade visual -->
<section aria-labelledby="proposal-heading" class="section container">
<div class="section-head">
<div>
<h2 id="proposal-heading">Nossa proposta</h2>
<p>Produtos e cuidados em uma experiência integrada.</p>
</div>
</div>
<div class="proposal-grid">
<div class="surface proposal-copy">
<h3>Um espaço para todos os pets</h3>
<p>A PetSpace foi idealizada como uma plataforma para encontrar produtos em lojas externas, gerenciar animais de estimação e organizar atendimentos.</p>
<p>Este é um projeto acadêmico, sem estabelecimento comercial real e sem vínculos comerciais com as marcas exibidas.</p>
</div>
<div class="proposal-brand">
<div aria-label="PetSpace" class="proposal-brand__mark" role="img">
<img alt="" class="proposal-brand__logo logo-light" height="157" src="../assets/logos/petspace-vertical-claro.svg" width="203"/>
<img alt="" class="proposal-brand__logo logo-dark" height="157" src="../assets/logos/petspace-vertical-escuro.svg" width="203"/>
</div>
<p class="proposal-brand__slogan">Um universo de cuidado para seu pet.</p>
</div>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Nossos valores
      </h2>
<p>
       O que orienta o desenvolvimento da plataforma.
      </p>
</div>
</div>
<div class="grid">
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m12 2 9 4v6c0 5-5 8-9 10-4-2-9-5-9-10V6l9-4Zm-4 10 3 3 5-6">
</path>
</svg>
<h3>
       Acessibilidade
      </h3>
<p>
       Uma experiência inclusiva, com navegação clara e adaptável.
      </p>
</article>
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 21 4 13C-1 8 6 1 12 7c6-6 13 1 8 6Z">
</path>
</svg>
<h3>
       Bem-estar animal
      </h3>
<p>
       O cuidado com os animais no centro da proposta.
      </p>
</article>
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
<h3>
       Praticidade
      </h3>
<p>
       Informações organizadas e agendamento em poucos passos.
      </p>
</article>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Nossa equipe
      </h2>
<p>
       Desenvolvimento colaborativo em Ciência da Computação.
      </p>
</div>
</div>
<div class="grid">
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="13" rx="2" width="18" x="3" y="4">
</rect>
<path d="M12 17v4m-5 0h10">
</path>
</svg>
<h3>
       Front-end
      </h3>
<ul>
<li>
        Arthur Guimarães Lima
       </li>
<li>
        Thales Pereira Pechir
       </li>
</ul>
</article>
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<ellipse cx="12" cy="5" rx="8" ry="3">
</ellipse>
<path d="M4 5v14c0 4 16 4 16 0V5M4 12c0 4 16 4 16 0">
</path>
</svg>
<h3>
       Back-end, Laravel e banco de dados
      </h3>
<ul>
<li>
        Victor Gabriel Batista dos Santos Keller
       </li>
<li>
        João Victor Coelho de Oliveira
       </li>
</ul>
</article>
<article class="surface team-card">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="6" cy="5" r="2">
</circle>
<circle cx="6" cy="19" r="2">
</circle>
<circle cx="18" cy="8" r="2">
</circle>
<path d="M6 7v10m12-7c0 7-12 7-12 7">
</path>
</svg>
<h3>
       Integração Front-end + Back-end
      </h3>
<ul>
<li>
        Kelson Alves Moreira
       </li>
</ul>
</article>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Identificação acadêmica
      </h2>
<p>
       Projeto desenvolvido para a disciplina de Programação para Internet.
      </p>
</div>
</div>
<div class="surface institution">
<div class="institution-mark institution-mark--logo"><img alt="Logomarca oficial da UFVJM" decoding="async" loading="lazy" onerror="this.hidden=true;this.nextElementSibling.hidden=false;" src="../assets/logos/Logo%20UFVJM.png"/><strong hidden="">UFVJM</strong><small>Identificação acadêmica</small><a href="https://portal.ufvjm.edu.br/dicom/central-de-conteudo/identidade-visual/marcas-ufvjm/padrao" rel="noopener noreferrer" target="_blank">Ver identidade visual</a></div>
<dl class="data-list">
<dt>
       Instituição
      </dt>
<dd>
       Universidade Federal dos Vales do Jequitinhonha e Mucuri
      </dd>
<dt>
       Campus
      </dt>
<dd>
       Mucuri — Teófilo Otoni/MG
      </dd>
<dt>
       Curso
      </dt>
<dd>
       Bacharelado em Ciência da Computação
      </dd>
<dt>
       Disciplina
      </dt>
<dd>
       Programação para Internet
      </dd>
<dt>
       Professor
      </dt>
<dd>
       Igor Dias Costa de Jesus
      </dd>
</dl>
</div>
</section>
</main>
<!-- Rodapé e navegação de prévia -->
<footer class="site-footer">
<div class="container">
<div class="footer-main">
<div>
<a aria-label="PetSpace, início" class="brand" href="{{ route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<p class="small muted">
       Um universo de cuidado para seu pet.
      </p>
</div>
<nav aria-label="Rodapé">
<a class="text-link" href="{{ route('produtos')}}">
       Produtos
      </a>
<a class="text-link" href="{{ route('servicos')}}">
       Serviços
      </a>
<a class="text-link" href="{{ route('sobre')}}">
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
