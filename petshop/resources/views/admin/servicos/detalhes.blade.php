<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Detalhes de serviço | PetSpace
  </title>
<link href="../../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
<script src="../../../js/theme.js">
</script>
<link href="../../../css/tokens.css" rel="stylesheet"/>
<link href="../../../css/base.css" rel="stylesheet"/>
<link href="../../../css/layout.css" rel="stylesheet"/>
<link href="../../../css/pages.css" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">
   Ir para o conteúdo
  </a>
<!-- Navegação do painel e conteúdo -->
<div class="dashboard">
@include('components.dashboard.sidebar-admin', ['assetPrefix' => '../../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-admin')
<main class="dash-main" id="main">
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Detalhes de serviço
      </h1>
<p>
       Visualize as informações do registro.
      </p>
</div>
<section class="surface stack" data-example="1">
<img alt="" class="preview-photo" height="280" loading="lazy" src="../../../assets/images/fotos/banho.jpg" width="400"/>
<dl class="data-list">
<dt>
        Nome
       </dt>
<dd>
        Banho
       </dd>
<dt>
        Situação
       </dt>
<dd>
        Ativo
       </dd>
<dt>
        Descrição
       </dt>
<dd>
        Higienização e secagem do pet.
       </dd>
<dt>
        Preço
       </dt>
<dd>
        R$ 30,00
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
</dl>
<a class="button primary" href="{{route('admin.servicos.editar')}}?exemplo=1">
       Editar
      </a>
</section>
<section class="surface stack" data-example="2" hidden="">
<img alt="" class="preview-photo" height="280" loading="lazy" src="../../../assets/images/fotos/tosa.jpg" width="400"/>
<dl class="data-list">
<dt>
        Nome
       </dt>
<dd>
        Tosa
       </dd>
<dt>
        Situação
       </dt>
<dd>
        Ativo
       </dd>
<dt>
        Descrição
       </dt>
<dd>
        Corte e manutenção da pelagem.
       </dd>
<dt>
        Preço
       </dt>
<dd>
        R$ 40,00
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
</dl>
<a class="button primary" href="{{route('admin.servicos.editar')}}?exemplo=2">
       Editar
      </a>
</section>
<section class="surface stack" data-example="3" hidden="">
<img alt="" class="preview-photo" height="280" loading="lazy" src="../../../assets/images/fotos/banho-tosa.jpg" width="400"/>
<dl class="data-list">
<dt>
        Nome
       </dt>
<dd>
        Banho e tosa
       </dd>
<dt>
        Situação
       </dt>
<dd>
        Ativo
       </dd>
<dt>
        Descrição
       </dt>
<dd>
        Higienização e cuidados com a pelagem.
       </dd>
<dt>
        Preço
       </dt>
<dd>
        R$ 70,00
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
</dl>
<a class="button primary" href="{{route('admin.servicos.editar')}}?exemplo=3">
       Editar
      </a>
</section>
<section class="surface stack" data-example="4" hidden="">
<img alt="" class="preview-photo" height="280" loading="lazy" src="../../../assets/images/fotos/consulta.jpg" width="400"/>
<dl class="data-list">
<dt>
        Nome
       </dt>
<dd>
        Consulta veterinária
       </dd>
<dt>
        Situação
       </dt>
<dd>
        Ativo
       </dd>
<dt>
        Descrição
       </dt>
<dd>
        Avaliação de saúde e orientação veterinária.
       </dd>
<dt>
        Preço
       </dt>
<dd>
        R$ 100,00
       </dd>
<dt>
        Duração
       </dt>
<dd>
        60 minutos
       </dd>
</dl>
<a class="button primary" href="{{route('admin.servicos.editar')}}?exemplo=4">
       Editar
      </a>
</section>
<a class="text-link" href="{{route('admin.servicos.index')}}">
      Voltar à lista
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
<script defer="" src="../../../js/main.js">
</script>
<script defer="" src="../../../js/example.js">
</script>
</body>
</html>
