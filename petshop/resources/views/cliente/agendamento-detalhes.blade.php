
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>

    <title>Detalhes do agendamento | PetSpace</title>

    <link href="{{ asset('assets/icons/favicon.svg') }}"
          rel="icon"
          type="image/svg+xml"/>

    <script src="{{ asset('js/theme.js') }}"></script>

    <link href="{{ asset('css/tokens.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/base.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/pages.css') }}" rel="stylesheet"/>
</head>

<body>

<a class="skip" href="#main">
    Ir para o conteúdo
</a>

<div class="dashboard">

    @include('components.dashboard.sidebar-cliente', ['assetPrefix' => '../../'])

    <button aria-label="Fechar menu"
            class="overlay"
            type="button">
    </button>

    <div class="dash-content">

        @include('components.dashboard.topbar-cliente')

        <main class="dash-main" id="main">

            <div class="page-heading">

                <h1>Detalhes do agendamento</h1>

                <p>
                    Confira os dados da sua reserva.
                </p>

            </div>

            <section class="surface stack">

                <dl class="data-list">

                    <dt>Código</dt>
                    <dd>
                        #{{ str_pad($agendamento->id, 4, '0', STR_PAD_LEFT) }}
                    </dd>

                    <dt>Pet</dt>
                    <dd>
                        {{ $agendamento->pet->name ?? 'Pet não encontrado' }}
                    </dd>

                    <dt>Serviço</dt>
                    <dd>
                        {{ $agendamento->service->name ?? 'Serviço não encontrado' }}
                    </dd>

                    <dt>Data</dt>
                    <dd>
                        {{ $agendamento->start_time->format('d/m/Y') }}
                    </dd>

                    <dt>Horário</dt>
                    <dd>
                        {{ $agendamento->start_time->format('H\h') }}
                        –
                        {{ $agendamento->end_time->format('H\h') }}
                    </dd>

                    <dt>Duração</dt>
                    <dd>
                        {{ $agendamento->start_time->diffInMinutes($agendamento->end_time) }}
                        minutos
                    </dd>

                    <dt>Valor reservado</dt>
                    <dd>
                        @if ($agendamento->service)
                            R$
                            {{ number_format($agendamento->service->price, 2, ',', '.') }}
                        @else
                            Não disponível
                        @endif
                    </dd>

                    <dt>Status</dt>
                    <dd>
                        @if ($agendamento->is_completed)

                            <span class="status concluido">
                                Concluído
                            </span>

                        @else

                            <span class="status agendado">
                                Agendado
                            </span>

                        @endif
                    </dd>

                </dl>

                @if ($agendamento->is_completed)

                    <p class="muted">
                        Atendimento encerrado. O histórico será preservado.
                    </p>

                @else

                    <p class="muted">
                        Este agendamento ainda está aguardando a realização do atendimento.
                    </p>

                @endif

            </section>

            <a class="text-link"
               href="{{ route('cliente.agendamentos.index') }}">

                Voltar aos agendamentos

            </a>

        </main>

    </div>
</div>

<div aria-live="polite"
     class="toast"
     hidden
     id="toast"
     role="status">
</div>

<dialog aria-labelledby="confirm-title" id="confirm-dialog">

    <h2 id="confirm-title">
        Confirmar ação
    </h2>

    <p data-confirm-text></p>

    <div class="form-actions">

        <button class="button secondary"
                data-dialog-cancel
                type="button">
            Voltar
        </button>

        <button class="button danger"
                data-dialog-confirm
                type="button">
            Confirmar
        </button>

    </div>

</dialog>

<script defer src="{{ asset('js/main.js') }}"></script>

</body>
</html>
