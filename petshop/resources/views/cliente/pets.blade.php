<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Meus pets | PetSpace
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
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
@include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-cliente')
<main class="dash-main" id="main">
                <p class="preview-note" style="margin-bottom:18px">
                    @if (session('sucesso'))
                        {{ session('sucesso') }}
                    @elseif (session('status'))
                        {{ session('status') }}
                    @else
                        Seja Bem Vindo ao PetSpace
                    @endif
                </p>
<div class="page-heading">
<h1>
       Meus pets
      </h1>
<p>
       Gerencie os animais cadastrados na sua conta.
      </p>
</div>
<div class="actions-head">
<span class="muted">
       2 animais de exemplo
      </span>
<a class="button primary" href="{{route('cliente.pets.novo')}}">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M12 5v14M5 12h14">
</path>
</svg>
       Adicionar pet
      </a>
</div>
<div class="grid">
<article class="pet-card">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/cachorro.jpg" width="400"/>
<div class="pet-body">
<h3>
         Thor
        </h3>
<p class="muted">
         Cachorro · Golden Retriever
        </p>
<p>
         Macho · 3 anos · 28 kg
        </p>
<div class="cluster">
<a class="text-link" href="{{route('cliente.pets.detalhes')}}?exemplo=1">
          Ver ficha
         </a>
<a class="text-link" href="{{route('cliente.pets.editar')}}?exemplo=1">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m4 16 12-12 4 4L8 20H4v-4Zm10-10 4 4">
</path>
</svg>
          Editar
         </a>
<button aria-label="Excluir Thor" class="button danger" data-confirm="Excluir o pet Thor? O histórico deverá ser preservado." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7">
</path>
</svg>
</button>
</div>
<a class="button primary full" href="{{route('cliente.agendamentos.agendar')}}?pet=1">
         Agendar serviço
        </a>
</div>
</article>
<article class="pet-card">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/gato.jpg" width="400"/>
<div class="pet-body">
<h3>
         Luna
        </h3>
<p class="muted">
         Gato · Sem raça definida
        </p>
<p>
         Fêmea · 2 anos · 4 kg
        </p>
<div class="cluster">
<a class="text-link" href="{{route('cliente.pets.detalhes')}}?exemplo=2">
          Ver ficha
         </a>
<a class="text-link" href="{{route('cliente.pets.editar')}}?exemplo=2">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="m4 16 12-12 4 4L8 20H4v-4Zm10-10 4 4">
</path>
</svg>
          Editar
         </a>
<button aria-label="Excluir Luna" class="button danger" data-confirm="Excluir o pet Luna? O histórico deverá ser preservado." type="button">
<svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
<path d="M3 6h18M9 6V3h6v3M6 6l1 15h10l1-15M10 10v7m4-7v7">
</path>
</svg>
</button>
</div>
<a class="button primary full" href="{{route('cliente.agendamentos.agendar')}}?pet=2">
         Agendar serviço
        </a>
</div>
</article>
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
<script defer="" src="../../js/main.js">
</script>
</body>
</html>
