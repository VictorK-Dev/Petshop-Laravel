<!DOCTYPE html>


<html lang="pt-BR">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title>Cadastrar pet | PetSpace</title>
        <link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
        <script src="../../js/theme.js">
        </script>
        <link href="../../css/tokens.css" rel="stylesheet"/>
        <link href="../../css/base.css" rel="stylesheet"/>
        <link href="../../css/layout.css" rel="stylesheet"/>
        <link href="../../css/pages.css" rel="stylesheet"/>
    </head>
    <body>
        <a class="skip" href="#main">Ir para o conteúdo</a>

        <!-- Navegação do painel e conteúdo -->

        <div class="dashboard">
            @include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../'])
            <button aria-label="Fechar menu" class="overlay" type="button"></button>
            <div class="dash-content">
                @include('components.dashboard.topbar-cliente')
                    <main class="dash-main" id="main">
                    <p class="preview-note" style="margin-bottom:18px">Seja Bem Vindo ao PetSpace.</p>
                    <div class="page-heading">
                        <h1>Cadastrar pet</h1>
                        <p>Preencha os dados do animal. Os campos com * são obrigatórios.</p>
                    </div>
                    <form class="surface stack"
                    action="{{ route('cliente.pets.store') }}"
                    method="POST">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                @if ($errors->any())
                                    <div class="error-messages">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <label for="nome"> Nome do pet *</label>
                                <input id="nome" name="name" required="" type="text"/>
                            </div>
                            <div class="field">
                                <label for="especie">Espécie *</label>
                                <select id="especie" name="species" required="">
                                    <option selected="" value="">Selecione</option>
                                    <option value="Cachorro">Cachorros</option>
                                    <option value="Gato">Gatos</option>
                                    <option value="Ave">Aves</option>
                                    <option value="Peixe">Peixes</option>
                                    <option value="Roedor">Roedores</option>
                                    <option value="Réptil">Répteis</option>
                                    <option value="Outros">Outros</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="raca">Raça</label>
                                <input id="raca" name="race" type="text"/>
                            </div>
                            <div class="field">
                                <label for="sexo"> Sexo *</label>
                                <select id="sexo" name="sex" required="">
                                    <option selected="" value="">Selecione</option>
                                    <option value="Macho">Macho</option>
                                    <option value="Fêmea">Fêmea</option>
                                    <option value="Não Informado">Não informado</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="idade_anos">Idade (anos)</label>
                                <input id="idade_anos" min="0" name="age_years" step="1" type="number"/>
                            </div>
                            <div class="field">
                                <label for="idade_meses">Idade (meses)</label>
                                <input id="idade_meses" max="11" min="0" name="age_months" step="1" type="number"/>
                            </div>
                            <div class="field">
                                <label for="peso_kg">Peso (kg)</label>
                                <input id="peso_kg" min="0.01" name="weight" step="0.01" type="number"/>
                            </div>
                            <div class="field">
                                <label for="porte">Porte</label>
                                <select id="porte" name="size">
                                    <option selected="" value="">Selecione</option>
                                    <option value="pequeno">Pequeno</option>
                                    <option value="medio">Médio</option>
                                    <option value="grande">Grande</option>
                                </select>
                            </div>
                            <div class="field span">
                                <label for="observacoes">Observações</label>
                                <textarea id="observacoes" name="observations"></textarea>
                            </div>
                        </div>
                        <div class="notice" data-form-result="" hidden="" role="status" tabindex="-1"></div>
                        <div class="form-actions">
                            <a class="button secondary" href="{{route('cliente.pets.index')}}">Voltar</a>
                            <button class="button primary" type="submit">Cadastrar pet</button>
                        </div>
                    </form>
                </main>
            </div>
        </div>

        <!-- Mensagens e confirmações -->

        <div aria-live="polite" class="toast" hidden="" id="toast" role="status"></div>
        <dialog aria-labelledby="confirm-title" id="confirm-dialog">
            <h2 id="confirm-title">Confirmar ação</h2>
            <p data-confirm-text=""></p>
            <div class="form-actions">
                <button class="button secondary" data-dialog-cancel="" type="button">Voltar</button>
                <button class="button danger" data-dialog-confirm="" type="button">Confirmar</button>
            </div>
        </dialog>
        <script defer="" src="../../js/main.js">
        </script>
    </body>
</html>
