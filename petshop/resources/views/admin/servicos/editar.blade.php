<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
<meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Editar serviço | PetSpace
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
       Editar serviço
      </h1>
<p>
       Edite os dados do registro. A ausência de um novo arquivo mantém a imagem atual.
      </p>
</div>
<form class="surface stack" data-laravel-action="/admin/servicos/{id}" data-laravel-method="PATCH" data-preview-form="" enctype="multipart/form-data" method="post">
<div class="form-grid">
<div class="field">
<label for="nome">
         Nome *
        </label>
<input id="nome" name="nome" required="" type="text" value="Banho"/>
</div>
<div class="field span">
<label for="descricao">
         Descrição *
        </label>
<textarea id="descricao" name="descricao" required="">Higienização e secagem do pet.</textarea>
</div>
<div class="field">
<label for="imagem">
         Imagem do serviço
        </label>
<input accept="image/jpeg,image/png,image/webp" data-image-preview="preview-imagem" id="imagem" name="imagem" type="file"/>
</div>
<img alt="Prévia do arquivo selecionado" class="preview-photo" hidden="" id="preview-imagem"/>
<div class="field">
<label for="preco">
         Preço (R$) *
        </label>
<input id="preco" min="0" name="preco" required="" step="0.01" type="number" value="30"/>
</div>
<div class="field">
<label for="duracao_minutos">
         Duração (minutos) *
        </label>
<input id="duracao_minutos" max="240" min="1" name="duracao_minutos" required="" step="1" type="number" value="60"/>
</div>
<label class="check">
<input checked="" name="ativo" type="checkbox" value="1"/>
        Registro ativo
       </label>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<a class="button secondary" href="{{route('admin.servicos.index')}}">
        Voltar
       </a>
<button class="button primary" type="submit">
        Salvar alterações
       </button>
</div>
</form>
<script id="example-data" type="application/json">
      [{"nome": "Banho", "ativo": true, "descricao": "Higienização e secagem do pet.", "preco": 30, "duracao_minutos": 60}, {"nome": "Tosa", "ativo": true, "descricao": "Corte e manutenção da pelagem.", "preco": 40, "duracao_minutos": 60}, {"nome": "Banho e tosa", "ativo": true, "descricao": "Higienização e cuidados com a pelagem.", "preco": 70, "duracao_minutos": 60}, {"nome": "Consulta veterinária", "ativo": true, "descricao": "Avaliação de saúde e orientação veterinária.", "preco": 100, "duracao_minutos": 60}]
     </script>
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
