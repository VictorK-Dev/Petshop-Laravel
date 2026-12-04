<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Ficha do pet | PetSpace
  </title>
<link href="{{ asset('assets/icons/favicon.svg') }}" rel="icon" type="image/svg+xml"/>
<script src="{{ asset('js/theme.js') }}">
</script>
<link href="{{ asset('css/tokens.css') }}" rel="stylesheet"/>
<link href="{{ asset('css/base.css') }}" rel="stylesheet"/>
<link href="{{ asset('css/layout.css') }}" rel="stylesheet"/>
<link href="{{ asset('css/pages.css') }}" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
@include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-cliente')
<main class="dash-main" id="main">
<div class="page-heading">
<h1>
       Ficha do pet
      </h1>
<p>
       Informações cadastradas do seu companheiro.
      </p>
</div>
<div class="surface stack" data-example="1">
<div class="two">
<dl class="data-list">
<dt>
         Nome
        </dt>
<dd>
         {{ $pet->name }}
        </dd>
<dt>
         Espécie
        </dt>
<dd>
         {{ $pet->species }}
        </dd>
<dt>
         Raça
        </dt>
<dd>
         {{ $pet->race}}
        </dd>
<dt>
         Sexo
        </dt>
<dd>
         {{  $pet->sex }}
        </dd>
<dt>
         Idade
        </dt>
<dd>
         {{ floor(($pet->age)/12)  }} anos e {{ $pet->age %12 }} meses
        </dd>
<dt>
         Peso
        </dt>
<dd>
         {{ $pet->weight }} kg
        </dd>
<dt>
         Porte
        </dt>
<dd>
         {{ $pet->size }}
        </dd>
<dt>
         Observações
        </dt>
<dd>
         {{ $pet->observations ?? 'Não informada' }}
        </dd>
</dl>
</div>
<a class="button primary" href="{{route('cliente.pets.editar', $pet)}}">
       Editar pet
      </a>
</div>
<a class="text-link" href="{{route('cliente.pets.index')}}">
      Voltar aos pets
     </a>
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
<script defer src="{{ asset('js/main.js') }}"></script>
<script defer src="{{ asset('js/example.js') }}"></script>
</body>
</html>
