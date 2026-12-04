<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Editar pet | PetSpace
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
<p class="preview-note" style="margin-bottom:18px">
      Prévia de interface · registros ilustrativos, sem sessão ou banco de dados.
     </p>
<div class="page-heading">
<h1>
       Editar pet
      </h1>
<p>
       Preencha os dados do animal. Os campos com * são obrigatórios.
      </p>
</div>
<form class="surface stack" action="{{ route('cliente.pets.update', $pet) }}" method="post">
<div class="form-grid">
<div class="field">
@csrf
@method('PUT')
<label for="nome">
         Nome do pet *
        </label>
<input id="nome" name="name" required="" type="text" value="{{ old('name', $pet->name) }}"/>
</div>
<div class="field">
<label for="especie">
         Espécie *
        </label>
<select id="especie" name="species" required>
    <option value="">Selecione</option>

    <option value="cachorro" @selected(old('species', $pet->species) == 'cachorro')>
        Cachorros
    </option>

    <option value="gato" @selected(old('species', $pet->species) == 'gato')>
        Gatos
    </option>

    <option value="ave" @selected(old('species', $pet->species) == 'ave')>
        Aves
    </option>

    <option value="peixe" @selected(old('species', $pet->species) == 'peixe')>
        Peixes
    </option>

    <option value="roedor" @selected(old('species', $pet->species) == 'roedor')>
        Roedores
    </option>

    <option value="reptil" @selected(old('species', $pet->species) == 'reptil')>
        Répteis
    </option>

    <option value="outros" @selected(old('species', $pet->species) == 'outros')>
        Outros
    </option>
</select>
</div>
<div class="field">
<label for="raca">
         Raça
        </label>
<input id="raca" name="race" type="text" value="{{ old('race', $pet->race) }}"/>
</div>
<div class="field">
<label for="sexo">
         Sexo *
        </label>
<select id="sexo" name="sex" required>
    <option value="">Selecione</option>

    <option value="macho" @selected(old('sex', $pet->sex) == 'macho')>
        Macho
    </option>

    <option value="femea" @selected(old('sex', $pet->sex) == 'femea')>
        Fêmea
    </option>

    <option value="nao_informado" @selected(old('sex', $pet->sex) == 'nao_informado')>
        Não informado
    </option>
</select>
</div>
<div class="field">
<label for="idade_anos">
         Idade (anos)
        </label>
<input id="idade_anos" min="0" name="age_years" step="1" type="number" value="{{ old('age_years', floor(($pet->age)/12)) }}"/>
</div>
<div class="field">
<label for="idade_meses">
         Idade (meses)
        </label>
<input id="idade_meses" max="11" min="0" name="age_months" step="1" type="number" value="{{ old('age_months', $pet->age %12) }}"/>
</div>
<div class="field">
<label for="peso_kg">
         Peso (kg)
        </label>
<input id="peso_kg" min="0.01" name="weight" step="0.01" type="number" value="{{ old('weight', $pet->weight) }}"/>
</div>
<div class="field">
<label for="porte">
         Porte
        </label>
<select id="porte" name="size">
    <option value="">Selecione</option>

    <option value="pequeno" @selected(old('size', $pet->size) == 'pequeno')>
        Pequeno
    </option>

    <option value="medio" @selected(old('size', $pet->size) == 'medio')>
        Médio
    </option>

    <option value="grande" @selected(old('size', $pet->size) == 'grande')>
        Grande
    </option>
</select>
</div>
<div class="field span">
<label for="observacoes">
         Observações
        </label>
<textarea
    id="observacoes"
    name="observations"
>{{ old('observations', $pet->observations) }}</textarea>
</div>
</div>
<div class="notice" data-form-result="" hidden="" role="status" tabindex="-1">
</div>
<div class="form-actions">
<a class="button secondary" href="{{route('cliente.pets.index')}}">
        Voltar
       </a>
<button class="button primary" type="submit">
        Salvar alterações
       </button>
</div>
</form>
<script id="example-data" type="application/json">
      [{"nome":"Thor","especie":"cachorro","raca":"Golden Retriever","sexo":"macho","idade_anos":3,"idade_meses":0,"peso_kg":28,"porte":"grande"},{"nome":"Luna","especie":"gato","raca":"Sem raça definida","sexo":"femea","idade_anos":2,"idade_meses":0,"peso_kg":4,"porte":"pequeno"}]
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
<script defer="" src="{{ asset('js/main.js') }}">
</script>
<script defer="" src="{{ asset('js/example.js') }}">
</script>
</body>
</html>
