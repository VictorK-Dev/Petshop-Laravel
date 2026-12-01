<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Client;
use App\Models\Pet;

class ServicesController extends Controller
{
    // CADASTRAR SERVIÇO
    public function cadastrar(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:client,id',
            'pet_id' => 'required|exists:pet,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'type' => 'required|string|max:255',
            'is_completed' => 'sometimes|boolean',
        ]);

        // Verifica se o pet pertence ao cliente informado
        $pet = Pet::where('id', $request->pet_id)
            ->where('client_id', $request->client_id)
            ->first();

        if (!$pet) {
            return response()->json([
                'codigo' => 1,
                'mensagem' => 'Este pet não pertence ao cliente informado.'
            ], 422);
        }

        $service = Service::create([
            'client_id' => $request->client_id,
            'pet_id' => $request->pet_id,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'type' => $request->type,
            'is_completed' => $request->is_completed ?? false,
        ]);

        return response()->json([
            'codigo' => 2,
            'mensagem' => 'Serviço cadastrado com sucesso!',
            'service' => $service
        ], 201);
    }

    // LISTAR TODOS OS SERVIÇOS
    public function listar()
    {
        $services = Service::with(['client', 'pet'])->get();

        return response()->json([
            'codigo' => 3,
            'mensagem' => 'Serviços encontrados!',
            'services' => $services
        ]);
    }

    // BUSCAR SERVIÇO POR ID
    public function buscar($id)
    {
        $service = Service::with(['client', 'pet'])->find($id);

        if (!$service) {
            return response()->json([
                'codigo' => 4,
                'mensagem' => 'Serviço não encontrado.'
            ], 404);
        }

        return response()->json([
            'codigo' => 5,
            'mensagem' => 'Serviço encontrado!',
            'service' => $service
        ]);
    }

    // ATUALIZAR SERVIÇO
    public function atualizar(Request $request, $id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'codigo' => 6,
                'mensagem' => 'Serviço não encontrado.'
            ], 404);
        }

        $request->validate([
            'client_id' => 'sometimes|required|exists:client,id',
            'pet_id' => 'sometimes|required|exists:pet,id',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'sometimes|required|date|after:start_time',
            'type' => 'sometimes|required|string|max:255',
            'is_completed' => 'sometimes|boolean',
        ]);

        $clientId = $request->input('client_id', $service->client_id);
        $petId = $request->input('pet_id', $service->pet_id);

        $pet = Pet::where('id', $petId)
            ->where('client_id', $clientId)
            ->first();

        if (!$pet) {
            return response()->json([
                'codigo' => 7,
                'mensagem' => 'Este pet não pertence ao cliente informado.'
            ], 422);
        }

        $dados = $request->only([
            'client_id',
            'pet_id',
            'start_time',
            'end_time',
            'type',
            'is_completed'
        ]);

        $startTime = $dados['start_time'] ?? $service->start_time;
        $endTime = $dados['end_time'] ?? $service->end_time;

        if ($endTime <= $startTime) {
            return response()->json([
                'codigo' => 8,
                'mensagem' => 'O horário de término deve ser posterior ao horário de início.'
            ], 422);
        }

        $service->update($dados);

        return response()->json([
            'codigo' => 9,
            'mensagem' => 'Serviço atualizado com sucesso!',
            'service' => $service->fresh()
        ]);
    }

    // EXCLUIR SERVIÇO
    public function excluir($id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'codigo' => 10,
                'mensagem' => 'Serviço não encontrado.'
            ], 404);
        }

        $service->delete();

        return response()->json([
            'codigo' => 11,
            'mensagem' => 'Serviço excluído com sucesso!'
        ]);
    }
}

