<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Serviços | PetSpace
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
<a href="{{ route('produtos')}}">
      Produtos
     </a>
<a aria-current="page" href="{{ route('servicos')}}">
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
      Serviços
     </h1>
<p>
      Escolha o cuidado que seu pet precisa e agende um horário.
     </p>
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
<div class="two section">
<section class="surface stack">
<h2>
       Horários de funcionamento
      </h2>
<div class="hours">
<div>
<strong>
         Segunda a sábado
        </strong>
<span>
         08h–12h e 14h–18h
        </span>
</div>
<div>
<strong>
         Domingo
        </strong>
<span>
         Fechado
        </span>
</div>
<p class="small muted">
        Intervalo: 12h–14h. Atendimento mediante agendamento.
       </p>
</div>
</section>
<section class="surface stack">
<h2>
       Como funciona
      </h2>
<p>
       Escolha um serviço, entre na sua conta, selecione seu pet e reserve um horário disponível.
      </p>
<p class="muted">
       Pagamento presencial. Não há cobrança online. Serviços e valores ilustram o projeto acadêmico.
      </p>
</section>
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
</body>
</html>
