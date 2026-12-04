<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Detalhes do atendimento | PetSpace</title>
    <link href="{{ asset('assets/icons/favicon.svg') }}" rel="icon" type="image/svg+xml"/>
    <script src="{{ asset('js/theme.js') }}"></script>
    <link href="{{ asset('css/tokens.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/base.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet"/>
    <link href="{{ asset('css/pages.css') }}" rel="stylesheet"/>
</head>
<body>
<a class="skip" href="#main">Ir para o conteúdo</a>

<div class="dashboard">
    @include('components.dashboard.sidebar-admin', ['assetPrefix' => '../../'])
    <button aria-label="Fechar menu" class="overlay" type="button"></button>

    <div class="dash-content">
        @include('components.dashboard.topbar-admin')

        <main class="dash-main" id="main">
            <div class="page-heading">
                <h1>Detalhes do atendimento</h1>
                <p>Dados da reserva, do cliente e do animal.</p>
            </div>

            @if (session('sucesso'))
                <div class="notice">{{ session('sucesso') }}</div>
            @endif

            @php
                $status = $agendamento->status ?? ($agendamento->is_completed ? 'concluido' : 'agendado');

                $statusLabels = [
                    'agendado' => 'Agendado',
                    'em_atendimento' => 'Em atendimento',
                    'concluido' => 'Concluído',
                    'cancelado' => 'Cancelado',
                    'nao_compareceu' => 'Não compareceu',
                ];
            @endphp

            <div class="stack">
                <div class="two">
                    <section class="surface stack">
                        <h2>Informações do atendimento</h2>

                        <dl class="data-list">
                            <dt>Código</dt>
                            <dd>#{{ str_pad($agendamento->id, 4, '0', STR_PAD_LEFT) }}</dd>

                            <dt>Pet</dt>
                            <dd>{{ $agendamento->pet->name ?? 'Pet não encontrado' }}</dd>

                            <dt>Serviço</dt>
                            <dd>{{ $agendamento->service->name ?? 'Serviço não encontrado' }}</dd>

                            <dt>Data</dt>
                            <dd>{{ $agendamento->start_time->format('d/m/Y') }}</dd>

                            <dt>Horário</dt>
                            <dd>
                                {{ $agendamento->start_time->format('H\h') }}
                                –
                                {{ $agendamento->end_time->format('H\h') }}
                            </dd>

                            <dt>Duração</dt>
                            <dd>{{ $agendamento->start_time->diffInMinutes($agendamento->end_time) }} minutos</dd>

                            <dt>Valor reservado</dt>
                            <dd>
                                @if ($agendamento->service)
                                    R$ {{ number_format($agendamento->service->price, 2, ',', '.') }}
                                @else
                                    Não disponível
                                @endif
                            </dd>

                            <dt>Status</dt>
                            <dd>
                                <span class="status {{ $status }}">
                                    {{ $statusLabels[$status] ?? 'Indefinido' }}
                                </span>
                            </dd>
                        </dl>
                    </section>

                    <section class="surface stack">
                        <h2>Cliente responsável</h2>

                        <dl class="data-list">
                            <dt>Nome</dt>
                            <dd>{{ $agendamento->client->name ?? 'Cliente não encontrado' }}</dd>

                            <dt>E-mail</dt>
                            <dd>{{ $agendamento->client->email ?? 'Não informado' }}</dd>

                            <dt>Telefone</dt>
                            <dd>{{ $agendamento->client->cellphone ?? 'Não informado' }}</dd>
                        </dl>

                        @if ($agendamento->client)
                            <a class="text-link"
                               href="{{ route('admin.clientes.detalhes', $agendamento->client->id) }}">
                                Visualizar perfil do cliente
                            </a>
                        @endif
                    </section>
                </div>

                <section class="surface stack">
                    <h2>Ficha do animal</h2>

                    @if ($agendamento->pet)
                        <dl class="data-list">
                            <dt>Nome</dt>
                            <dd>{{ $agendamento->pet->name }}</dd>

                            <dt>Espécie</dt>
                            <dd>{{ $agendamento->pet->species }}</dd>

                            <dt>Raça</dt>
                            <dd>{{ $agendamento->pet->race ?: 'Não informada' }}</dd>

                            <dt>Sexo</dt>
                            <dd>{{ $agendamento->pet->sex ?: 'Não informado' }}</dd>

                            <dt>Idade</dt>
                            <dd>
                                @if ($agendamento->pet->age !== null)
                                    {{ intdiv((int) $agendamento->pet->age, 12) }} anos
                                    e
                                    {{ (int) $agendamento->pet->age % 12 }} meses
                                @else
                                    Não informada
                                @endif
                            </dd>

                            <dt>Peso</dt>
                            <dd>
                                {{ $agendamento->pet->weight !== null ? $agendamento->pet->weight . ' kg' : 'Não informado' }}
                            </dd>

                            <dt>Porte</dt>
                            <dd>{{ $agendamento->pet->size ?: 'Não informado' }}</dd>

                            <dt>Observações</dt>
                            <dd>{{ $agendamento->pet->observations ?: 'Nenhuma observação' }}</dd>
                        </dl>

                        <a class="text-link"
                           href="{{ route('admin.animais.detalhes', $agendamento->pet->id) }}">
                            Visualizar ficha completa
                        </a>
                    @else
                        <p class="muted">Não foi possível localizar o pet associado a este agendamento.</p>
                    @endif
                </section>

                <form class="surface stack"
                      action="{{ route('admin.agendamentos.status', $agendamento->id) }}"
                      method="POST">
                    @csrf
                    @method('PATCH')

                    <h2>Gerenciar atendimento</h2>

                    <div class="field">
                        <label for="status">Status *</label>

                        <select id="status" name="status" required>
                            <option value="agendado" @selected(old('status', $status) === 'agendado')>
                                Agendado
                            </option>
                            <option value="em_atendimento" @selected(old('status', $status) === 'em_atendimento')>
                                Em atendimento
                            </option>
                            <option value="concluido" @selected(old('status', $status) === 'concluido')>
                                Concluído
                            </option>
                            <option value="cancelado" @selected(old('status', $status) === 'cancelado')>
                                Cancelado
                            </option>
                            <option value="nao_compareceu" @selected(old('status', $status) === 'nao_compareceu')>
                                Não compareceu
                            </option>
                        </select>

                        @error('status')
                            <small class="error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <button class="button primary" type="submit">
                            Atualizar status
                        </button>
                    </div>
                </form>
            </div>

            <a class="text-link" href="{{ route('admin.agendamentos.index') }}">
                Voltar aos agendamentos
            </a>
        </main>
    </div>
</div>

<div aria-live="polite" class="toast" hidden id="toast" role="status"></div>

<dialog aria-labelledby="confirm-title" id="confirm-dialog">
    <h2 id="confirm-title">Confirmar ação</h2>
    <p data-confirm-text></p>
    <div class="form-actions">
        <button class="button secondary" data-dialog-cancel type="button">Voltar</button>
        <button class="button danger" data-dialog-confirm type="button">Confirmar</button>
    </div>
</dialog>

<script defer src="{{ asset('js/main.js') }}"></script>
</body>
</html>
