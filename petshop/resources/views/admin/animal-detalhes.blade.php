<!DOCTYPE html>

<html lang="pt-BR">
<head>
<meta charset="utf-8"/>
<!-- Bloqueio de envio nesta prévia estática; remover ao integrar ao Laravel. -->

<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>
   Ficha do animal | PetSpace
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
@include('components.dashboard.sidebar-admin', ['assetPrefix' => '../../'])
<button aria-label="Fechar menu" class="overlay" type="button">
</button>
<div class="dash-content">
@include('components.dashboard.topbar-admin')
<main class="dash-main" id="main">

<div class="page-heading">
<h1>
       Ficha do animal
      </h1>
<p>
       Consulta administrativa dos dados e histórico.
      </p>
</div>
<div class="stack">
<section class="surface stack">
<h2>
        Dados do animal
       </h2>
<div class="two">
<dl class="data-list">
<dt>
          Nome
         </dt>
<dd>
         {{ $pet->name }}
         </dd>
<dt>
          Espécie
         </dt>
<dd>
         {{ $pet->species }}
         </dd>
<dt>
          Raça
         </dt>
<dd>
          {{ $pet->race}}
         </dd>
<dt>
          Sexo
         </dt>
<dd>
          {{ $pet->sex }}
         </dd>
<dt>
          Idade
         </dt>
<dd>
          @if ($pet->age !== null)
              {{ intdiv((int) $pet->age, 12) }} anos e {{ (int) $pet->age % 12 }} meses
          @else
              Não informada
          @endif
         </dd>
<dt>
          Peso
         </dt>
<dd>
          {{ $pet->weight }} kg
         </dd>
<dt>
          Porte
         </dt>
<dd>
          {{ $pet->size }}
         </dd>
<dt>
          Observações
         </dt>
<dd>
          {{ $pet->observations }}
         </dd>
</dl>
</div>
</section>
<section class="surface stack">
<h2>
        Proprietário
       </h2>
<a class="text-link" href="{{route('admin.clientes.detalhes', $pet->client)}}">
        {{ $pet->client->name }}
       </a>
</section>
<section class="surface stack">
<h2>
        Histórico de atendimentos
       </h2>
<div class="table-wrap">
<table id="pet-history-0">
<thead>
<tr>
<th scope="col">
            Código
           </th>
<th scope="col">
            Pet
           </th>
<th scope="col">
            Serviço
           </th>
<th scope="col">
            Data e horário
           </th>
<th scope="col">
            Valor
           </th>
<th scope="col">
            Status
           </th>
<th scope="col">
            Ações
           </th>
</tr>
</thead>
<tbody>
@forelse ($pet->agendamentos as $agendamento)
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
        <td>{{ $pet->name }}</td>
        <td>{{ $agendamento->service->name ?? 'Serviço não encontrado' }}</td>
        <td>{{ $agendamento->start_time->format('d/m/Y') }} · {{ $agendamento->start_time->format('H\h') }}–{{ $agendamento->end_time->format('H\h') }}</td>
        <td>
            @if ($agendamento->service)
                R$ {{ number_format($agendamento->service->price, 2, ',', '.') }}
            @else
                —
            @endif
        </td>
        <td><span class="status {{ $status }}">{{ $statusLabels[$status] ?? 'Indefinido' }}</span></td>
        <td>
            <a class="text-link" href="{{ route('admin.agendamentos.detalhes', $agendamento->id) }}">
                Ver detalhes
            </a>
        </td>
    </tr>
@empty
    <tr><td colspan="7">Este animal ainda não possui agendamentos.</td></tr>
@endforelse
<tr data-table-empty hidden><td colspan="7">Nenhum resultado encontrado.</td></tr>
</tbody>
</table>
</div>
</section>
</div>
<a class="text-link" href="{{route('admin.animais.index')}}">
      Voltar aos animais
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
<script defer="" src="{{ asset('js/main.js') }}">
</script>
<script defer="" src="{{ asset('js/example.js') }}">
</script>
</body>
</html>
