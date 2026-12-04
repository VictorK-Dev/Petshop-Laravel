<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1" name="viewport"/>
    <title>Agendamentos | PetSpace</title>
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
                <h1>Agendamentos</h1>
                <p>Pesquise atendimentos, atualize situações e consulte o histórico.</p>
            </div>

            @if (session('sucesso'))
                <div class="notice">{{ session('sucesso') }}</div>
            @endif

            <section class="surface stack">
                <h2>Lista de agendamentos</h2>

                <div class="filters-line">
                    <div class="field">
                        <label for="pesquisa">Pesquisar</label>
                        <input
                            data-table-search="appointments"
                            id="pesquisa"
                            name="pesquisa"
                            placeholder="Pesquise por código, cliente, pet ou serviço"
                            type="search"
                        />
                    </div>

                    <div class="field">
                        <label for="filtro">Filtrar por situação</label>
                        <select data-table-filter id="filtro" name="filtro">
                            <option value="">Todos</option>
                            <option value="agendado">Agendado</option>
                            <option value="em_atendimento">Em atendimento</option>
                            <option value="concluido">Concluído</option>
                            <option value="cancelado">Cancelado</option>
                            <option value="nao_compareceu">Não compareceu</option>
                        </select>
                    </div>
                </div>

                <div class="table-wrap">
                    <table id="appointments">
                        <thead>
                            <tr>
                                <th scope="col">Código</th>
                                <th scope="col">Cliente</th>
                                <th scope="col">Pet</th>
                                <th scope="col">Serviço</th>
                                <th scope="col">Data e horário</th>
                                <th scope="col">Valor</th>
                                <th scope="col">Status</th>
                                <th scope="col">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($agendamentos as $agendamento)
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

                                <tr data-filter="{{ $status }}" data-row>
                                    <td>#{{ str_pad($agendamento->id, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $agendamento->client->name ?? 'Cliente não encontrado' }}</td>
                                    <td>{{ $agendamento->pet->name ?? 'Pet não encontrado' }}</td>
                                    <td>{{ $agendamento->service->name ?? 'Serviço não encontrado' }}</td>
                                    <td>
                                        {{ $agendamento->start_time->format('d/m/Y') }}
                                        ·
                                        {{ $agendamento->start_time->format('H\h') }}–{{ $agendamento->end_time->format('H\h') }}
                                    </td>
                                    <td>
                                        @if ($agendamento->service)
                                            R$ {{ number_format($agendamento->service->price, 2, ',', '.') }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status {{ $status }}">
                                            {{ $statusLabels[$status] ?? 'Indefinido' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a class="text-link"
                                           href="{{ route('admin.agendamentos.detalhes', $agendamento->id) }}">
                                            Ver detalhes
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">Nenhum agendamento cadastrado.</td>
                                </tr>
                            @endforelse

                            <tr data-table-empty hidden>
                                <td colspan="8">Nenhum resultado encontrado.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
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
