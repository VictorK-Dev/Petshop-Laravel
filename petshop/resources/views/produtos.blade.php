<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Produtos | PetSpace
  </title>
<link href="../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../js/theme.js">
</script>
<link href="../css/tokens.css" rel="stylesheet"/>
<link href="../css/base.css" rel="stylesheet"/>
<link href="../css/layout.css" rel="stylesheet"/>
<link href="../css/pages.css" rel="stylesheet"/>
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
<a aria-current="page" href="{{ route('produtos')}}">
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
<div class="container section">
<div class="page-heading">
<h1>
      Produtos
     </h1>
<p>
      Encontre produtos e acesse a loja de sua preferência. A PetSpace não vende diretamente.
     </p>
</div>
<div class="catalog-layout">
<div>
<button aria-controls="catalog-filters" aria-expanded="false" class="button secondary filter-toggle full" data-toggle="catalog-filters" type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M3 5h18l-7 8v6l-4 2v-8Z">
</path>
</svg>
       Filtros
      </button>
<form action="{{ route('produtos')}}" class="surface catalog-filters" id="catalog-filters" method="get">
<h2>
        Filtrar
       </h2>
<div class="field">
<label for="q">
         Buscar produtos
        </label>
<input id="q" name="q" placeholder="Nome do produto" type="search"/>
</div>
<div class="field">
<label for="especie">
         Espécie
        </label>
<select id="especie" name="especie">
<option selected="" value="">
          Todas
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
<div class="field">
<label for="categoria">
         Categoria
        </label>
<select id="categoria" name="categoria">
<option selected="" value="">
          Todas
         </option>
<option value="1">
          Alimentação
         </option>
<option value="2">
          Higiene e limpeza
         </option>
<option value="3">
          Saúde e cuidados
         </option>
<option value="4">
          Brinquedos
         </option>
<option value="5">
          Acessórios
         </option>
<option value="6">
          Camas e conforto
         </option>
<option value="7">
          Transporte
         </option>
<option value="8">
          Aquarismo
         </option>
</select>
</div>
<div class="field">
<label for="marca">
         Marca
        </label>
<select id="marca" name="marca">
<option selected="" value="">
          Todas
         </option>
<option value="1">
          Royal Canin
         </option>
<option value="2">
          Premier Pet
         </option>
<option value="3">
          Pedigree
         </option>
<option value="4">
          Whiskas
         </option>
<option value="5">
          Golden
         </option>
<option value="6">
          Purina
         </option>
<option value="7">
          Chalesco
         </option>
<option value="8">
          Zee.Dog
         </option>
</select>
</div>
<div class="field">
<label for="loja">
         Loja externa
        </label>
<select id="loja" name="loja">
<option selected="" value="">
          Todas
         </option>
<option value="Petz">
          Petz
         </option>
<option value="Cobasi">
          Cobasi
         </option>
<option value="Petlove">
          Petlove
         </option>
<option value="Amazon">
          Amazon
         </option>
</select>
</div>
<button class="button primary" type="submit">
        Aplicar filtros
       </button>
<a class="button secondary" href="{{ route('produtos')}}">
        Limpar filtros
       </a>
</form>
</div>
<div>
<div class="catalog-toolbar">
<p id="catalog-count" role="status">
        10 produtos
       </p>
<div class="field">
<label for="ordem">
         Ordenar por
        </label>
<select id="ordem" name="ordem">
<option selected="" value="recentes">
          Mais recentes
         </option>
<option value="relevancia">
          Relevância
         </option>
<option value="az">
          Nome A–Z
         </option>
<option value="za">
          Nome Z–A
         </option>
</select>
</div>
</div>
<div class="product-grid" id="product-grid">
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
<article class="product-card" data-brand="8" data-category="5" data-id="5" data-name="Coleira Zee.Dog Sand" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Coleira Zee.Dog Sand" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Coleira%20Zee.Dog%20Sand.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Zee.Dog · Acessórios
         </span>
<h3>
          Coleira Zee.Dog Sand
         </h3>
<p>
          Coleira para passeios.
         </p>
<p>
          Confira o tamanho na loja
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/coleira-zeedog-sand-para-caes-171831" rel="noopener noreferrer" target="_blank">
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
<article class="product-card" data-brand="6" data-category="1" data-id="6" data-name="Friskies Sachê Adultos" data-product="" data-species="gato" data-store="Petz">
<img alt="Friskies Sachê Adultos" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Purina%20Friskies%20Sach%C3%AA.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Purina · Alimentação
         </span>
<h3>
          Friskies Sachê Adultos
         </h3>
<p>
          Alimento úmido para gatos adultos.
         </p>
<p>
          Salmão ao molho · 85 g
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-umida-friskies-sache-para-gatos-adultos-sabor-salmao-ao-molho-85g" rel="noopener noreferrer" target="_blank">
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
<article class="product-card" data-brand="1" data-category="1" data-id="7" data-name="Royal Canin Mini Adult 8+" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Royal Canin Mini Adult 8+" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Royal%20Canin%20Mini%20Adult%208%2B.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Royal Canin · Alimentação
         </span>
<h3>
          Royal Canin Mini Adult 8+
         </h3>
<p>
          Ração para cães pequenos a partir de oito anos.
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-royal-canin-mini-adult-8-para-caes-adultos-de-porte-pequeno-71753?id=71755" rel="noopener noreferrer" target="_blank">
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
<article class="product-card" data-brand="8" data-category="5" data-id="8" data-name="Coleira Zee.Dog Gotham" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Coleira Zee.Dog Gotham" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Coleira%20Zee.Dog%20Gotham.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Zee.Dog · Acessórios
         </span>
<h3>
          Coleira Zee.Dog Gotham
         </h3>
<p>
          Coleira para cães.
         </p>
<p>
          Preta
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/coleira-zeedog-gotham-preta-para-caes" rel="noopener noreferrer" target="_blank">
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
<article class="product-card" data-brand="1" data-category="1" data-id="9" data-name="Royal Canin Sachê Mini Adult" data-product="" data-species="cachorro" data-store="Petz">
<img alt="Royal Canin Sachê Mini Adult" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Royal%20Canin%20Sach%C3%AA.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Royal Canin · Alimentação
         </span>
<h3>
          Royal Canin Sachê Mini Adult
         </h3>
<p>
          Alimento úmido para cães adultos pequenos.
         </p>
<p>
          85 g
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-umida-royal-canin-mini-adult-para-caes-adultos-de-porte-pequeno-85g" rel="noopener noreferrer" target="_blank">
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
<article class="product-card" data-brand="6" data-category="1" data-id="10" data-name="Friskies Delícias da Granja" data-product="" data-species="gato" data-store="Petz">
<img alt="Friskies Delícias da Granja" class="product-image" height="280" loading="lazy" onerror="this.onerror=null;this.src='../assets/images/fotos/produto-pendente.jpg';this.alt='Foto do produto indisponível';this.closest('.product-card').querySelector('[data-image-pending]').hidden=false;" src="../assets/images/produtos/Purina%20Friskies.jpg" width="400"/>
<div class="product-body">
<span class="small muted">
          Purina · Alimentação
         </span>
<h3>
          Friskies Delícias da Granja
         </h3>
<p>
          Ração para gatos adultos.
         </p>
<p>
          Frango, peru e cenoura
         </p>
<span class="small muted">Loja: Petz</span><span class="small muted" data-image-pending="" hidden="">Fotografia pendente</span>
<a class="button secondary full" href="https://www.petz.com.br/produto/racao-friskies-delicias-da-granja-para-gatos-adultos-sabor-frango-peru-e-cenoura" rel="noopener noreferrer" target="_blank">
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
<div class="surface empty" hidden="" id="catalog-empty">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="10.5" cy="10.5" r="6.5">
</circle>
<path d="m16 16 5 5">
</path>
</svg>
<h3>
        Nenhum produto encontrado
       </h3>
<p>
        Experimente outros filtros ou termos.
       </p>
<a class="button secondary" href="{{ route('produtos')}}">
        Limpar filtros
       </a>
</div>
<nav aria-label="Paginação do catálogo" class="pagination" id="pagination">
</nav>
</div>
</div>
</div>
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
<script defer="" src="../js/catalog.js">
</script>
</body>
</html>
