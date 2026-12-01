<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Meu perfil | PetSpace
  </title>
<link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../../js/theme.js">
</script>
<link href="../../css/tokens.css" rel="stylesheet"/>
<link href="../../css/base.css" rel="stylesheet"/>
<link href="../../css/layout.css" rel="stylesheet"/>
<link href="../../css/pages.css" rel="stylesheet"/>
<link href="../../assets/restritas.css" rel="stylesheet"/></head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
<aside class="sidebar" id="sidebar">
<a aria-label="PetSpace, início" class="brand" href="{{route('index')}}">
<img alt="PetSpace" class="logo logo-light" height="62" src="../../assets/logos/petspace-horizontal-claro.svg" width="180"/>
<img alt="PetSpace" class="logo logo-dark" height="62" src="../../assets/logos/petspace-horizontal-escuro.svg" width="180"/>
</a>
<div class="sidebar-title">
     Área do cliente
    </div>
<nav aria-label="Menu da área">
<a href="{{route('cliente.index')}}">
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
<a href="{{route('cliente.pets.index')}}">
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
      Meus pets
     </a>
<a href="{{route('cliente.agendamentos.index')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<rect height="16" rx="2" width="18" x="3" y="5">
</rect>
<path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3">
</path>
</svg>
      Meus agendamentos
     </a>
<a href="{{route('cliente.agendamentos.agendar')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 5v14M5 12h14">
</path>
</svg>
      Agendar serviço
     </a>
<a aria-current="page" href="{{route('cliente.perfil')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.5">
</circle>
<path d="M5 20v-2a7 7 0 0 1 14 0v2">
</path>
</svg>
      Meu perfil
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
       Área do cliente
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
<a aria-label="Meu perfil" class="icon-button" href="{{route('cliente.perfil')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<circle cx="12" cy="8" r="3.5">
</circle>
<path d="M5 20v-2a7 7 0 0 1 14 0v2">
</path>
</svg>
</a>
</div>
</header>
<main class="dash-main" id="main">
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Meu perfil
      </h1>
<p>
       Gerencie seus dados de acesso.
      </p>
</div>
<div class="two">
<form class="surface stack" data-laravel-action="/cliente/perfil" data-laravel-method="PATCH" data-preview-form="" method="post">
<h2>
        Dados pessoais
       </h2>
<div class="field">
<label for="name">
         Nome completo *
        </label>
<input id="name" name="name" required="" type="text" value="Cliente de exemplo"/>
</div>
<div class="field">
<label for="email">
         E-mail *
        </label>
<input id="email" name="email" required="" type="email" value="exemplo@example.com"/>
</div>
<div class="field">
<label for="telefone">
         Telefone *
        </label>
<input id="telefone" name="telefone" required="" type="tel" value="(00) 00000-0000"/>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<button class="button primary" type="submit">
         Salvar alterações
        </button>
</div>
</form>
<form class="surface stack" data-laravel-action="/cliente/perfil/senha" data-laravel-method="PATCH" data-preview-form="" method="post">
<h2>
        Alterar senha
       </h2>
<div class="field">
<label for="profile-current">
         Senha atual *
        </label>
<div class="password-wrap">
<input autocomplete="current-password" id="profile-current" name="current_password" required="" type="password"/>
<button aria-label="Mostrar senha" aria-pressed="false" class="icon-button password-toggle-icon" data-password-toggle="profile-current" title="Mostrar senha" type="button"><svg aria-hidden="true" class="icon" data-eye-open="" viewbox="0 0 24 24"><path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg><svg aria-hidden="true" class="icon" data-eye-closed="" hidden="" viewbox="0 0 24 24"><path d="m3 3 18 18"></path><path d="M10.6 10.7a3 3 0 0 0 4 4"></path><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path><path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path></svg><span class="label-hidden" data-password-label="">Mostrar senha</span></button>
</div>
</div>
<div class="field">
<label for="profile-password">
         Nova senha *
        </label>
<div class="password-wrap">
<input autocomplete="new-password" id="profile-password" name="password" required="" type="password"/>
<button aria-label="Mostrar senha" aria-pressed="false" class="icon-button password-toggle-icon" data-password-toggle="profile-password" title="Mostrar senha" type="button"><svg aria-hidden="true" class="icon" data-eye-open="" viewbox="0 0 24 24"><path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg><svg aria-hidden="true" class="icon" data-eye-closed="" hidden="" viewbox="0 0 24 24"><path d="m3 3 18 18"></path><path d="M10.6 10.7a3 3 0 0 0 4 4"></path><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path><path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path></svg><span class="label-hidden" data-password-label="">Mostrar senha</span></button>
</div>
</div>
<div class="field">
<label for="profile-confirm">
         Confirme a nova senha *
        </label>
<div class="password-wrap">
<input autocomplete="new-password" data-password-confirm="profile-password" id="profile-confirm" name="password_confirmation" required="" type="password"/>
<button aria-label="Mostrar senha" aria-pressed="false" class="icon-button password-toggle-icon" data-password-toggle="profile-confirm" title="Mostrar senha" type="button"><svg aria-hidden="true" class="icon" data-eye-open="" viewbox="0 0 24 24"><path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg><svg aria-hidden="true" class="icon" data-eye-closed="" hidden="" viewbox="0 0 24 24"><path d="m3 3 18 18"></path><path d="M10.6 10.7a3 3 0 0 0 4 4"></path><path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path><path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path></svg><span class="label-hidden" data-password-label="">Mostrar senha</span></button>
</div>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<button class="button primary" type="submit">
         Alterar senha
        </button>
</div>
</form>
</div>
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
<script defer="" src="../../assets/restritas.js"></script><script defer="" src="../../js/main.js">
</script>
</body>
</html>
