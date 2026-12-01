<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PetController extends Controller
{
    /**
     * Listar todos os pets ativos.
     */
    public function index(): JsonResponse
    {
        $pets = Pet::where('is_deleted', false)
            ->with('client')
            ->orderBy('name')
            ->get();

        return response()->json($pets, 200);
    }

    /**
     * Cadastrar um novo pet.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'race' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'age' => 'required|string|max:255',
            'sex' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string',
            'client_id' => 'nullable|exists:client,id',
        ]);

        $pet = Pet::create($validated);

        return response()->json([
            'message' => 'Pet cadastrado com sucesso!',
            'pet' => $pet
        ], 201);
    }

    /**
     * Exibir um pet específico.
     */
    public function show(string $id): JsonResponse
    {
        $pet = Pet::where('is_deleted', false)
            ->with('client')
            ->find($id);

        if (!$pet) {
            return response()->json([
                'message' => 'Pet não encontrado!'
            ], 404);
        }

        return response()->json($pet, 200);
    }

    /**
     * Atualizar os dados de um pet.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $pet = Pet::where('is_deleted', false)->find($id);

        if (!$pet) {
            return response()->json([
                'message' => 'Pet não encontrado!'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'species' => 'sometimes|required|string|max:255',
            'race' => 'sometimes|required|string|max:255',
            'size' => 'sometimes|required|string|max:255',
            'age' => 'sometimes|required|string|max:255',
            'sex' => 'sometimes|required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string',
            'client_id' => 'nullable|exists:client,id',
        ]);

        $pet->update($validated);

        return response()->json([
            'message' => 'Pet atualizado com sucesso!',
            'pet' => $pet->fresh()
        ], 200);
    }

    /**
     * Excluir um pet (exclusão lógica).
     */
    public function destroy(string $id): JsonResponse
    {
        $pet = Pet::where('is_deleted', false)->find($id);

        if (!$pet) {
            return response()->json([
                'message' => 'Pet não encontrado!'
            ], 404);
        }

        $pet->update([
            'is_deleted' => true
        ]);

        return response()->json([
            'message' => 'Pet excluído com sucesso!'
        ], 200);
    }
}
