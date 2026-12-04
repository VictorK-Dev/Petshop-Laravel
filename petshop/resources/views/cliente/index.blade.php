<!DOCTYPE html>

<html lang="pt-BR">
    <head>
        <meta charset="utf-8"/>
        <!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->
        <meta content="form-action 'none'" http-equiv="Content-Security-Policy"/>
        <meta content="width=device-width, initial-scale=1" name="viewport"/>
        <title> Visão geral | PetSpace</title>
        <link href="../../assets/icons/favicon.svg" rel="icon" type="image/svg+xml"/>
        <script src="../../js/theme.js"></script>
        <link href="../../css/tokens.css" rel="stylesheet"/>
        <link href="../../css/base.css" rel="stylesheet"/>
        <link href="../../css/layout.css" rel="stylesheet"/>
        <link href="../../css/pages.css" rel="stylesheet"/>
    </head>
    <body>
    <a class="skip" href="#main"> Ir para o conteúdo </a>

    <!-- Navegação do painel e conteúdo -->

    <div class="dashboard">
        @include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../'])
        <button aria-label="Fechar menu" class="overlay" type="button"></button>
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
                    <h1>Olá, cliente!</h1>
                    <p>Cuide de seus companheiros e acompanhe seus atendimentos.</p>
                </div>
                <div class="stats">
                    <div class="surface stat">
                        <span class="inline-icon muted">
                            <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
                                <ellipse cx="6" cy="8" rx="2" ry="3"></ellipse>
                                <ellipse cx="11" cy="5.5" rx="2" ry="3"></ellipse>
                                <ellipse cx="16" cy="6" rx="2" ry="3"></ellipse>
                                <ellipse cx="20" cy="10" rx="2" ry="3"></ellipse>
                                <path d="M12 11c-3 0-8 5-7 8 1 3 5 0 7 0s6 3 7 0c1-3-4-8-7-8Z"></path>
                            </svg>
                            Pets cadastrados
                        </span>
                        <strong>2</strong>
                    </div>
                    <div class="surface stat">
                        <span class="inline-icon muted">
                            <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
                                <rect height="16" rx="2" width="18" x="3" y="5"></rect>
                                <path d="M7 3v4m10-4v4M3 10h18m-13 4h3m3 0h3m-9 4h3"></path>
                            </svg>
                            Próximos atendimentos
                        </span>
                    <strong>2</strong>
                    </div>
                    <div class="surface stat">
                        <span class="inline-icon muted">
                            <svg aria-hidden="true" class="icon" viewbox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 6v6l4 2"></path>
                            </svg>
                            Atendimentos concluídos
                        </span>
                        <strong>1</strong>
                    </div>
                </div>
                <div class="stack">
                    <section class="surface stack">
                        <h2>Próximos agendamentos</h2>
                        <div class="table-wrap">
                            <table id="appointments">
                                <thead>
                                    <tr>
                                        <th scope="col">Código</th>
                                        <th scope="col">Pet</th>
                                        <th scope="col">Serviço</th>
                                        <th scope="col">Data e horário</th>
                                        <th scope="col">Valor</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr data-filter="agendado" data-row="">
                                        <td>#0001</td>
                                        <td>Thor</td>
                                        <td>Banho e tosa</td>
                                        <td>01/12/2026 · 09h–10h</td>
                                        <td>R$ 70,00</td>
                                        <td>
                                            <span class="status agendado">Agendado</span>
                                        </td>
                                        <td>
                                            <a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0002">
                                                Ver detalhes
                                            </a>
                                        </td>
                                    </tr>
                                    <tr data-filter="agendado" data-row="">
                                        <td>#0002</td>
                                        <td>Luna</td>
                                        <td>Consulta veterinária</td>
                                        <td>03/12/2026 · 14h–15h</td>
                                        <td>R$ 100,00</td>
                                        <td>
                                            <span class="status agendado">Agendado</span>
                                        </td>
                                        <td>
                                            <a class="text-link" href="{{route('cliente.agendamentos.detalhes')}}?exemplo=0002">
                                                Ver detalhes
                                            </a>
                                        </td>
                                    </tr>
                                    <tr data-table-empty="" hidden="">
                                        <td colspan="7">Nenhum resultado encontrado.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <a class="text-link" href="{{route('cliente.agendamentos.index')}}">Ver todos os agendamentos</a>
                    </section>
                    <section class="surface stack">
                        <h2>Meus pets</h2>
                        <div class="grid">
                            @foreach ($pets as $pet)

                                <article class="pet-card">
                                    <div class="pet-body">
                                        <h3>{{ $pet->name }}</h3>

                                        <p class="muted">
                                            {{ $pet->species }}
                                        </p>

                                        <p>
                                            {{ $pet->race }}
                                        </p>
                                        <p>
                                            {{ $pet->sex }}
                                        </p>
                                        <p>
                                            {{ $pet->weight }} kg
                                        </p>
                                        <p>
                                            {{ $pet->species }}
                                        </p>
                                        <p>
                                            {{ (($pet->age %12) -($pet->age))/12  }} anos e {{ $pet->age %12 }} meses
                                        </p>

                                        <div class="cluster">

                                            <a class="text-link"
                                                href="{{ route('cliente.pets.detalhes', $pet->id) }}">
                                                Ver ficha
                                            </a>

                                            <a class="text-link"
                                                href="{{ route('cliente.pets.editar', $pet->id) }}">
                                                Editar
                                            </a>

                                        </div>

                                        <a class="button primary full"
                                            href="{{ route('cliente.agendamentos.agendar', ['pet' => $pet->id]) }}">
                                            Agendar serviço
                                        </a>

                                    </div>

                                </article>

                            @endforeach
                        </div>
                        <a class="text-link" href="{{route('cliente.pets.index')}}">Gerenciar pets</a>
                    </section>
                </div>
            </main>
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
        </div>
    </body>
</html>
