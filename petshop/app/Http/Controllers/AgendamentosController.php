<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Agendamentos;
use App\Models\Pet;
use App\Models\Services;
use Carbon\Carbon;

class AgendamentosController extends Controller
{
    public function store(Request $request)
    {
        // Verifica se existe um cliente autenticado
        $clienteId = session('cliente_id');

        if (!$clienteId || session('auth_tipo') !== 'cliente') {
            return redirect()->route('login')
                ->with('erro', 'Você precisa estar logado como cliente para agendar.');
        }

        // Validação dos dados enviados pelo formulário
        $dados = $request->validate([
            'pet_id' => 'required|integer|exists:pet,id',
            'servico_id' => 'required|integer|exists:services,id',
            'data' => 'required|date_format:Y-m-d|after_or_equal:today',
            'horario' => 'required|date_format:H:i',
        ]);

        // Verifica se o pet pertence ao cliente autenticado
        $pet = Pet::where('id', $dados['pet_id'])
            ->where('client_id', $clienteId)
            ->first();

        if (!$pet) {
            return back()
                ->withInput()
                ->withErrors(['pet_id' => 'O pet selecionado não pertence à sua conta.']);
        }

        // Busca o serviço selecionado
        $servico = Services::where('id', $dados['servico_id'])
            ->where('is_deleted', false)
            ->first();

        if (!$servico) {
            return back()
                ->withInput()
                ->withErrors(['servico_id' => 'O serviço selecionado não está disponível.']);
        }

        // Combina a data e o horário selecionados
        $inicio = Carbon::createFromFormat(
            'Y-m-d H:i',
            $dados['data'] . ' ' . $dados['horario']
        );

        // Impede agendamentos em horários passados
        if ($inicio->lessThanOrEqualTo(now())) {
            return back()
                ->withInput()
                ->withErrors(['horario' => 'Selecione um horário futuro.']);
        }

        // Calcula o horário final com base na duração do serviço
        $fim = $inicio->copy()->addMinutes($servico->duration);

        // Verifica se existe algum agendamento no mesmo intervalo
        $conflito = Agendamentos::where('status', '!=', 'cancelado')
            ->where('start_time', '<', $fim)
            ->where('end_time', '>', $inicio)
            ->exists();

        if ($conflito) {
            return back()
                ->withInput()
                ->withErrors(['horario' => 'Esse horário não está mais disponível. Selecione outro.']);
        }

        // Salva o agendamento
        Agendamentos::create([
            'client_id' => $clienteId,
            'pet_id' => $pet->id,
            'services_id' => $servico->id,
            'start_time' => $inicio,
            'end_time' => $fim,
            'is_completed' => false,
            'status' => 'agendado',
        ]);

        return redirect()
            ->route('cliente.agendamentos.index')
            ->with('sucesso', 'Agendamento realizado com sucesso!');
    }
}