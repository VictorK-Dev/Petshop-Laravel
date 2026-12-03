

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Cadastro | PetSpace</title>

    <link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
    <script src="../../js/theme.js"></script>

    <link href="../../css/tokens.css" rel="stylesheet"/>
    <link href="../../css/base.css" rel="stylesheet"/>
    <link href="../../css/layout.css" rel="stylesheet"/>
    <link href="../../css/pages.css" rel="stylesheet"/>
    <link href="../../css/auth-alinhamento.css" rel="stylesheet"/>
</head>

<body>
    <a class="skip" href="#main">Ir para o conteúdo</a>

    <div class="container cluster" style="justify-content:space-between;padding-block:12px">
        <a class="text-link" href="{{ route('index') }}">
            Voltar à PetSpace
        </a>

        <label class="theme-select">
            <svg aria-hidden="true" class="icon" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="4"></circle>
                <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"></path>
            </svg>

            <span class="sr-only">Tema visual</span>

            <select aria-label="Tema visual" data-theme-select>
                <option value="auto">Automático</option>
                <option value="light">Claro</option>
                <option value="dark">Escuro</option>
            </select>
        </label>
    </div>

    <main class="auth-shell auth-balanced" id="main">

        <!-- Identidade visual -->
        <aside class="auth-art auth-art--brand">
            <div aria-label="PetSpace" class="auth-brand-mark" role="img">
                <img
                    alt=""
                    class="auth-brand-logo logo-light"
                    height="157"
                    src="../../assets/logos/petspace-vertical-claro.svg"
                    width="203"
                />

                <img
                    alt=""
                    class="auth-brand-logo logo-dark"
                    height="157"
                    src="../../assets/logos/petspace-vertical-escuro.svg"
                    width="203"
                />
            </div>

            <p class="auth-brand-slogan">
                Um universo de cuidado para seu pet.
            </p>
        </aside>

        <!-- Card de cadastro -->
        <section class="auth-card stack surface">

            <a aria-label="PetSpace, início" class="brand" href="{{ route('index') }}">
                <img
                    alt="PetSpace"
                    class="logo logo-light"
                    height="62"
                    src="../../assets/logos/petspace-horizontal-claro.svg"
                    width="180"
                />

                <img
                    alt="PetSpace"
                    class="logo logo-dark"
                    height="62"
                    src="../../assets/logos/petspace-horizontal-escuro.svg"
                    width="180"
                />
            </a>

            <div class="page-heading">
                <h1>Crie sua conta</h1>
                <p>Faça parte do universo PetSpace.</p>
            </div>

            <div class="auth-fields stack">

                <!-- Abas -->
                <div
                    aria-label="Tipo de conta"
                    class="tabs"
                    data-role-tabs
                    data-role-mode="panels"
                    data-initial-role="{{ old('tipo_conta', 'cliente') }}"
                    role="tablist"
                >
                    <button
                        aria-controls="panel-cliente"
                        aria-selected="true"
                        data-role-tab="cliente"
                        id="tab-cliente"
                        role="tab"
                        type="button"
                    >
                        Cliente
                    </button>

                    <button
                        aria-controls="panel-funcionario"
                        aria-selected="false"
                        data-role-tab="funcionario"
                        id="tab-funcionario"
                        role="tab"
                        tabindex="-1"
                        type="button"
                    >
                        Funcionário
                    </button>
                </div>

                <!-- Cadastro de cliente -->
                <div
                    aria-labelledby="tab-cliente"
                    class="stack"
                    id="panel-cliente"
                    role="tabpanel"
                >
                    <form
                        class="stack"
                        action="{{ route('cliente.cadastro.processar') }}"
                        method="POST"
                    >
                        @csrf

                        <input type="hidden" name="tipo_conta" value="cliente">

                        @if (old('tipo_conta', 'cliente') === 'cliente' && $errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $erro)
                                    <p>{{ $erro }}</p>
                                @endforeach
                            </div>
                        @endif

                        <div class="field">
                            <label for="cliente-name">Nome completo *</label>
                            <input
                                autocomplete="name"
                                id="cliente-name"
                                name="name"
                                required
                                type="text"
                                value="{{ old('tipo_conta') === 'cliente' ? old('name') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="cliente-email">E-mail *</label>
                            <input
                                autocomplete="email"
                                id="cliente-email"
                                name="email"
                                required
                                type="email"
                                value="{{ old('tipo_conta') === 'cliente' ? old('email') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="cliente-telefone">Telefone *</label>
                            <input
                                autocomplete="tel"
                                id="cliente-telefone"
                                name="telefone"
                                placeholder="(00) 00000-0000"
                                required
                                type="tel"
                                value="{{ old('tipo_conta') === 'cliente' ? old('telefone') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="cliente-password">Senha *</label>

                            <div class="password-wrap">
                                <input
                                    autocomplete="new-password"
                                    id="cliente-password"
                                    name="password"
                                    required
                                    type="password"
                                />

                                <button
                                    aria-label="Mostrar senha"
                                    aria-pressed="false"
                                    class="icon-button password-toggle"
                                    data-password-toggle="cliente-password"
                                    title="Mostrar senha"
                                    type="button"
                                >
                                    <svg aria-hidden="true" class="icon" data-eye-open viewBox="0 0 24 24">
                                        <path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <svg aria-hidden="true" class="icon" data-eye-closed hidden viewBox="0 0 24 24">
                                        <path d="m3 3 18 18"></path>
                                        <path d="M10.6 10.7a3 3 0 0 0 4 4"></path>
                                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path>
                                        <path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path>
                                    </svg>

                                    <span class="sr-only" data-password-label>Mostrar senha</span>
                                </button>
                            </div>
                        </div>

                        <div class="field">
                            <label for="cliente-confirm">Confirme sua senha *</label>

                            <div class="password-wrap">
                                <input
                                    autocomplete="new-password"
                                    data-password-confirm="cliente-password"
                                    id="cliente-confirm"
                                    name="password_confirmation"
                                    required
                                    type="password"
                                />

                                <button
                                    aria-label="Mostrar senha"
                                    aria-pressed="false"
                                    class="icon-button password-toggle"
                                    data-password-toggle="cliente-confirm"
                                    title="Mostrar senha"
                                    type="button"
                                >
                                    <svg aria-hidden="true" class="icon" data-eye-open viewBox="0 0 24 24">
                                        <path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <svg aria-hidden="true" class="icon" data-eye-closed hidden viewBox="0 0 24 24">
                                        <path d="m3 3 18 18"></path>
                                        <path d="M10.6 10.7a3 3 0 0 0 4 4"></path>
                                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path>
                                        <path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path>
                                    </svg>

                                    <span class="sr-only" data-password-label>Mostrar senha</span>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button class="button primary" type="submit">
                                Criar conta
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Cadastro de funcionário -->
                <div
                    aria-labelledby="tab-funcionario"
                    class="stack"
                    hidden
                    id="panel-funcionario"
                    role="tabpanel"
                >
                    <form
                        class="stack"
                        action="{{ route('funcionario.cadastro.processar') }}"
                        method="POST"
                    >
                        @csrf

                        <input type="hidden" name="tipo_conta" value="funcionario">

                        @if (old('tipo_conta') === 'funcionario' && $errors->any())
                            <div class="alert alert-danger" role="alert">
                                @foreach ($errors->all() as $erro)
                                    <p>{{ $erro }}</p>
                                @endforeach
                            </div>
                        @endif

                        <div class="field">
                            <label for="funcionario-name">Nome completo *</label>
                            <input
                                autocomplete="name"
                                id="funcionario-name"
                                name="name"
                                required
                                type="text"
                                value="{{ old('tipo_conta') === 'funcionario' ? old('name') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="funcionario-email">E-mail *</label>
                            <input
                                autocomplete="email"
                                id="funcionario-email"
                                name="email"
                                required
                                type="email"
                                value="{{ old('tipo_conta') === 'funcionario' ? old('email') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="funcionario-telefone">Telefone *</label>
                            <input
                                autocomplete="tel"
                                id="funcionario-telefone"
                                name="telefone"
                                placeholder="(00) 00000-0000"
                                required
                                type="tel"
                                value="{{ old('tipo_conta') === 'funcionario' ? old('telefone') : '' }}"
                            />
                        </div>

                        <div class="field">
                            <label for="codigo-funcionario">Código de convite *</label>
                            <input
                                autocomplete="off"
                                id="codigo-funcionario"
                                name="codigo_funcionario"
                                required
                                type="password"
                            />
                            <p class="small muted">
                                Solicite este código à administração da PetSpace.
                            </p>
                        </div>

                        <div class="field">
                            <label for="funcionario-password">Senha *</label>

                            <div class="password-wrap">
                                <input
                                    autocomplete="new-password"
                                    id="funcionario-password"
                                    name="password"
                                    required
                                    type="password"
                                />

                                <button
                                    aria-label="Mostrar senha"
                                    aria-pressed="false"
                                    class="icon-button password-toggle"
                                    data-password-toggle="funcionario-password"
                                    title="Mostrar senha"
                                    type="button"
                                >
                                    <svg aria-hidden="true" class="icon" data-eye-open viewBox="0 0 24 24">
                                        <path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <svg aria-hidden="true" class="icon" data-eye-closed hidden viewBox="0 0 24 24">
                                        <path d="m3 3 18 18"></path>
                                        <path d="M10.6 10.7a3 3 0 0 0 4 4"></path>
                                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path>
                                        <path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path>
                                    </svg>

                                    <span class="sr-only" data-password-label>Mostrar senha</span>
                                </button>
                            </div>
                        </div>

                        <div class="field">
                            <label for="funcionario-confirm">Confirme sua senha *</label>

                            <div class="password-wrap">
                                <input
                                    autocomplete="new-password"
                                    data-password-confirm="funcionario-password"
                                    id="funcionario-confirm"
                                    name="password_confirmation"
                                    required
                                    type="password"
                                />

                                <button
                                    aria-label="Mostrar senha"
                                    aria-pressed="false"
                                    class="icon-button password-toggle"
                                    data-password-toggle="funcionario-confirm"
                                    title="Mostrar senha"
                                    type="button"
                                >
                                    <svg aria-hidden="true" class="icon" data-eye-open viewBox="0 0 24 24">
                                        <path d="M2.5 12s3.6-6.5 9.5-6.5S21.5 12 21.5 12s-3.6 6.5-9.5 6.5S2.5 12 2.5 12Z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <svg aria-hidden="true" class="icon" data-eye-closed hidden viewBox="0 0 24 24">
                                        <path d="m3 3 18 18"></path>
                                        <path d="M10.6 10.7a3 3 0 0 0 4 4"></path>
                                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c5.9 0 9.5 7 9.5 7a18.8 18.8 0 0 1-3.2 4.2"></path>
                                        <path d="M6.6 6.6C4.2 8.1 2.5 12 2.5 12s3.6 6.5 9.5 6.5a10.6 10.6 0 0 0 3-.4"></path>
                                    </svg>

                                    <span class="sr-only" data-password-label>Mostrar senha</span>
                                </button>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button class="button primary" type="submit">
                                Criar conta
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <p>
                Já possui conta?
                <a class="text-link" href="{{ route('login') }}">Entrar</a>
            </p>

        </section>
    </main>

    <div aria-live="polite" class="toast" hidden id="toast" role="status"></div>

    <dialog aria-labelledby="confirm-title" id="confirm-dialog">
        <h2 id="confirm-title">Confirmar ação</h2>
        <p data-confirm-text></p>

        <div class="form-actions">
            <button class="button secondary" data-dialog-cancel type="button">
                Voltar
            </button>

            <button class="button danger" data-dialog-confirm type="button">
                Confirmar
            </button>
        </div>
    </dialog>

    <script defer src="../../js/main.js"></script>
    <script defer src="../../js/auth.js"></script>
</body>

</html>
