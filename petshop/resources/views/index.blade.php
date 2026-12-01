<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Início | PetSpace
  </title>
<link href="../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../js/theme.js">
</script>
<link href="../css/tokens.css" rel="stylesheet"/>
<link href="../css/base.css" rel="stylesheet"/>
<link href="../css/layout.css" rel="stylesheet"/>
<link href="../css/pages.css" rel="stylesheet"/>
<link href="../css/home-especies.css" rel="stylesheet"/>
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
<a aria-current="page" href="{{ route('index')}}">
      Início
     </a>
<a href="{{ route('produtos')}}">
      Produtos
     </a>
<a href="{{ route('servicos')}}">
      Serviços
     </a>
<a href="{{ route('sobre')}}">
      Sobre nós
     </a>
</div>
</nav>
</header>
<main id="main">
<section class="container hero">
<div class="hero-panel">
<div class="hero-copy">
<span class="eyebrow">
       Tudo para quem você ama
      </span>
<h1>
       Um universo de
       <span>
        cuidado
       </span>
       para seu pet.
      </h1>
<p>
       Encontre produtos para o dia a dia e agende os cuidados que fazem a diferença na vida do seu companheiro.
      </p>
<div class="cluster">
<a class="button primary" href="{{ route('produtos')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 12h15m-6-6 6 6-6 6">
</path>
</svg>
        Explorar produtos
       </a>
<a class="button secondary" href="{{ route('servicos')}}">
        Conhecer serviços
       </a>
</div>
</div>
<img alt="" class="hero-art" fetchpriority="high" height="500" src="../assets/images/fotos/hero.jpg" width="800"/>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Explore por espécie
      </h2>
<p>
       Encontre o que combina com seu companheiro.
      </p>
</div>
</div>
<!-- Navegação do catálogo por espécie -->
<div class="species-grid species-grid--icons">
<a class="species-card" href="{{ route('produtos')}}?especie=cachorro">
<img alt="" class="species-icon species-icon--light" height="56" src="../assets/icons/especies/claro/cachorro.svg" width="56"/>
<img alt="" class="species-icon species-icon--dark" height="56" src="../assets/icons/especies/escuro/cachorro.svg" width="56"/>
<span>Cachorros</span>
</a>
<a class="species-card" href="{{ route('produtos')}}?especie=gato">
<img alt="" class="species-icon species-icon--light" height="56" src="../assets/icons/especies/claro/gato.svg" width="56"/>
<img alt="" class="species-icon species-icon--dark" height="56" src="../assets/icons/especies/escuro/gato.svg" width="56"/>
<span>Gatos</span>
</a>
<a class="species-card" href="{{ route('produtos')}}?especie=ave">
<img alt="" class="species-icon species-icon--light" height="56" src="../assets/icons/especies/claro/ave.svg" width="56"/>
<img alt="" class="species-icon species-icon--dark" height="56" src="../assets/icons/especies/escuro/ave.svg" width="56"/>
<span>Aves</span>
</a>
<a class="species-card" href="{{ route('produtos')}}?especie=peixe">
<img alt="" class="species-icon species-icon--light" height="56" src="../assets/icons/especies/claro/peixe.svg" width="56"/>
<img alt="" class="species-icon species-icon--dark" height="56" src="../assets/icons/especies/escuro/peixe.svg" width="56"/>
<span>Peixes</span>
</a>
<a class="species-card" href="{{ route('produtos')}}?especie=outros">
<img alt="" class="species-icon species-icon--light species-icon--brand" height="56" src="../assets/logos/petspace-simbolo-claro.svg" width="56"/>
<img alt="" class="species-icon species-icon--dark species-icon--brand" height="56" src="../assets/logos/petspace-simbolo-escuro.svg" width="56"/>
<span>Outros</span>
</a>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Produtos em destaque
      </h2>
<p>
       Uma seleção de produtos para a rotina do seu pet.
      </p>
</div>
<a class="text-link" href="{{ route('produtos')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 12h15m-6-6 6 6-6 6">
</path>
</svg>
      Ver catálogo
     </a>
</div>
<div class="product-grid">
<article class="product-card" data-brand="5" data-category="1" data-id="1" data-name="GoldeN Formula Adultos" data-product="" data-species="cachorro" data-store="Petz">
<img alt="GoldeN Formula Adultos" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/GoldenN.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
        Golden · Alimentação
       </span>
<h3>
        GoldeN Formula Adultos
       </h3>
<p>
        Ração seca para cães adultos.
       </p>
<p>
        Frango e arroz
       </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-golden-formula-para-caes-adultos-sabor-frango-e-arroz?id=71457" rel="noopener noreferrer" target="_blank">
        Acessar loja
        <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
<span class="sr-only">
         (nova aba)
        </span>
</a>
</div>
</article>
<article class="product-card" data-brand="4" data-category="1" data-id="2" data-name="Whiskas Sachê Adultos" data-product="" data-species="gato" data-store="Petz">
<img alt="Whiskas Sachê Adultos" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Whiskas%20Sach%C3%AA.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
        Whiskas · Alimentação
       </span>
<h3>
        Whiskas Sachê Adultos
       </h3>
<p>
        Alimento úmido para gatos adultos.
       </p>
<p>
        Frango ao molho · 85 g
       </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-umida-whiskas-sache-para-gatos-adultos-sabor-frango-ao-molho-85g" rel="noopener noreferrer" target="_blank">
        Acessar loja
        <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
<span class="sr-only">
         (nova aba)
        </span>
</a>
</div>
</article>
<article class="product-card" data-brand="1" data-category="1" data-id="3" data-name="Royal Canin Mini Adult" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Royal Canin Mini Adult" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Royal%20Canin%20Mini%20Adult.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
        Royal Canin · Alimentação
       </span>
<h3>
        Royal Canin Mini Adult
       </h3>
<p>
        Ração seca para cães adultos de porte pequeno.
       </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-royal-canin-mini-adult-para-caes-adultos-de-porte-pequeno?id=99447" rel="noopener noreferrer" target="_blank">
        Acessar loja
        <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
<span class="sr-only">
         (nova aba)
        </span>
</a>
</div>
</article>
<article class="product-card" data-brand="7" data-category="4" data-id="4" data-name="Chalesco Bola de Pelúcia" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Chalesco Bola de Pelúcia" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Chalesco%20Pel%C3%BAcia%20Bola.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
        Chalesco · Brinquedos
       </span>
<h3>
        Chalesco Bola de Pelúcia
       </h3>
<p>
        Brinquedo de pelúcia para cães.
       </p>
<p>
        Cores sortidas
       </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/brinquedo-de-pelucia-chalesco-bola" rel="noopener noreferrer" target="_blank">
        Acessar loja
        <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M13 4h7v7m0-7-10 10M10 5H5v14h14v-5">
</path>
</svg>
<span class="sr-only">
         (nova aba)
        </span>
</a>
</div>
</article>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Nossos serviços
      </h2>
<p>
       Cuidados para o bem-estar do seu animal.
      </p>
</div>
<a class="text-link" href="{{ route('servicos')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M4 12h15m-6-6 6 6-6 6">
</path>
</svg>
      Ver serviços
     </a>
</div>
<div class="grid">
<article class="service-card">
<img alt="" class="" height="280" loading="lazy" src="../assets/images/fotos/banho.jpg" width="400"/>
<div class="service-body">
<h3>
        Banho
       </h3>
<p>
        Higienização e secagem do pet.
       </p>
<div class="service-meta">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
         60 min
        </span>
<span class="money">
         R$ 30,00
        </span>
</div>
<a class="button primary full" href="{{ route('login')}}?servico=1">
        Agendar serviço
       </a>
</div>
</article>
<article class="service-card">
<img alt="" class="" height="280" loading="lazy" src="../assets/images/fotos/tosa.jpg" width="400"/>
<div class="service-body">
<h3>
        Tosa
       </h3>
<p>
        Corte e manutenção da pelagem.
       </p>
<div class="service-meta">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
         60 min
        </span>
<span class="money">
         R$ 40,00
        </span>
</div>
<a class="button primary full" href="{{ route('login')}}?servico=2">
        Agendar serviço
       </a>
</div>
</article>
<article class="service-card">
<img alt="" class="" height="280" loading="lazy" src="../assets/images/fotos/banho-tosa.jpg" width="400"/>
<div class="service-body">
<h3>
        Banho e tosa
       </h3>
<p>
        Higienização e cuidados com a pelagem.
       </p>
<div class="service-meta">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
         60 min
        </span>
<span class="money">
         R$ 70,00
        </span>
</div>
<a class="button primary full" href="{{ route('login')}}?servico=3">
        Agendar serviço
       </a>
</div>
</article>
<article class="service-card">
<img alt="" class="" height="280" loading="lazy" src="../assets/images/fotos/consulta.jpg" width="400"/>
<div class="service-body">
<h3>
        Consulta veterinária
       </h3>
<p>
        Avaliação de saúde e orientação veterinária.
       </p>
<div class="service-meta">
<span class="inline-icon muted">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="12" r="9">
</circle>
<path d="M12 6v6l4 2">
</path>
</svg>
         60 min
        </span>
<span class="money">
         R$ 100,00
        </span>
</div>
<a class="button primary full" href="{{ route('login')}}?servico=4">
        Agendar serviço
       </a>
</div>
</article>
</div>
</section>
<section class="section container">
<div class="section-head">
<div>
<h2>
       Marcas no catálogo
      </h2>
<p>
       Explore marcas de produtos para animais.
      </p>
</div>
</div>
<div class="brand-strip">
<a href="{{ route('produtos')}}?marca=1">
      Royal Canin
     </a>
<a href="{{ route('produtos')}}?marca=2">
      Premier Pet
     </a>
<a href="{{ route('produtos')}}?marca=3">
      Pedigree
     </a>
<a href="{{ route('produtos')}}?marca=4">
      Whiskas
     </a>
<a href="{{ route('produtos')}}?marca=5">
      Golden
     </a>
<a href="{{ route('produtos')}}?marca=6">
      Purina
     </a>
<a href="{{ route('produtos')}}?marca=7">
      Chalesco
     </a>
<a href="{{ route('produtos')}}?marca=8">
      Zee.Dog
     </a>
</div>
</section>
<section class="container section">
<div class="about-band">
<div>
<h2>
       Mais que um catálogo.
      </h2>
<p>
       A PetSpace reúne produtos e serviços em um só lugar, em uma experiência pensada para todos.
      </p>
</div>
<a class="button secondary" href="{{ route('sobre')}}">
      Conheça a PetSpace
     </a>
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
