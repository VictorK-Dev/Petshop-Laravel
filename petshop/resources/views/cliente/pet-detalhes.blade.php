<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Ficha do pet | PetSpace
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
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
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
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/cachorro.jpg" width="400"/>
<dl class="data-list">
<dt>
         Nome
        </dt>
<dd>
         Thor
        </dd>
<dt>
         Espécie
        </dt>
<dd>
         Cachorro
        </dd>
<dt>
         Raça
        </dt>
<dd>
         Golden Retriever
        </dd>
<dt>
         Sexo
        </dt>
<dd>
         Macho
        </dd>
<dt>
         Idade
        </dt>
<dd>
         3 anos
        </dd>
<dt>
         Peso
        </dt>
<dd>
         28 kg
        </dd>
<dt>
         Porte
        </dt>
<dd>
         Grande
        </dd>
<dt>
         Observações
        </dt>
<dd>
         Não informadas
        </dd>
</dl>
</div>
<a class="button primary" href="{{route('cliente.pets.editar')}}?exemplo=1">
       Editar pet
      </a>
</div>
<div class="surface stack" data-example="2" hidden="">
<div class="two">
<img alt="" class="" height="280" loading="lazy" src="../../assets/images/fotos/gato.jpg" width="400"/>
<dl class="data-list">
<dt>
         Nome
        </dt>
<dd>
         Luna
        </dd>
<dt>
         Espécie
        </dt>
<dd>
         Gato
        </dd>
<dt>
         Raça
        </dt>
<dd>
         Sem raça definida
        </dd>
<dt>
         Sexo
        </dt>
<dd>
         Fêmea
        </dd>
<dt>
         Idade
        </dt>
<dd>
         2 anos
        </dd>
<dt>
         Peso
        </dt>
<dd>
         4 kg
        </dd>
<dt>
         Porte
        </dt>
<dd>
         Pequeno
        </dd>
<dt>
         Observações
        </dt>
<dd>
         Não informadas
        </dd>
</dl>
</div>
<a class="button primary" href="{{route('cliente.pets.editar')}}?exemplo=2">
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
<script defer="" src="../../js/main.js">
</script>
<script defer="" src="../../js/example.js">
</script>
</body>
</html>
