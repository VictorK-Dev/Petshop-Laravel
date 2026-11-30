<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Recuperar senha | PetSpace
  </title>
<link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../../js/theme.js">
</script>
<link href="../../css/tokens.css" rel="stylesheet"/>
<link href="../../css/base.css" rel="stylesheet"/>
<link href="../../css/layout.css" rel="stylesheet"/>
<link href="../../css/pages.css" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Autenticação e identidade -->
<div class="container cluster" style="justify-content:space-between;padding-block:12px">
<a class="text-link" href="{{ route('index')}}">
    Voltar à PetSpace
   </a>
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
<main class="auth-shell" id="main">
<aside class="auth-art">
<div class="eyebrow">
     PetSpace
    </div>
<h2>
     Mais cuidado, mais momentos juntos.
    </h2>
<p class="muted">
     Um universo de cuidado para seu pet.
    </p>
<img alt="" class="" height="500" loading="lazy" src="../../assets/images/fotos/hero.jpg" width="800"/>
</aside>
<section class="auth-card stack">
<a aria-label="PetSpace, início" class="brand" href="{{ route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<div class="page-heading">
<h1>
      Recupere sua senha
     </h1>
<p>
      Informe seu e-mail de cliente para solicitar o link de redefinição.
     </p>
</div>
<form class="surface stack" data-laravel-action="/esqueci-minha-senha" data-laravel-method="POST" data-preview-form="" method="post">
<div class="field">
<label for="email">
       E-mail *
      </label>
<input autocomplete="email" id="email" name="email" required="" type="email"/>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<a class="button secondary" href="{{ route('login')}}">
       Voltar
      </a>
<button class="button primary" type="submit">
       Enviar link
      </button>
</div>
</form>
<p class="small muted">
     Se houver uma conta elegível, o Laravel enviará as instruções. A resposta não deve revelar a existência de contas.
    </p>
</section>
</main>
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
<script defer="" src="../../js/main.js">
</script>
</body>
</html>
