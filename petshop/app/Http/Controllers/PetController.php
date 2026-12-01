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
    public function index()
    {
        $pets = Pet::where('is_deleted', false)
            ->with('client')
            ->orderBy('name')
            ->get();

        return view('cliente/pets', compact('pets'));
    }

    /**
     * Cadastrar um novo pet.
     */
    public function store(Request $request)
    {
        $clienteId = session('cliente_id');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'race' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'age_years' => 'required|numeric|min:0|max:255',
            'age_months' => 'nullable|numeric|min:0|max:11',
            'sex' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string',
        ], [
            'name.required' => 'O nome do pet é obrigatório.',
            'species.required' => 'A espécie do pet é obrigatória.',
            'race.required' => 'A raça do pet é obrigatória.',
            'size.required' => 'O tamanho do pet é obrigatório.',
            'age_years.numeric' => 'A idade do pet deve ser um número.',
            'age_years.min' => 'A idade do pet não pode ser negativa.',
            'age_months.numeric' => 'Os meses de idade do pet devem ser um número.',
            'age_months.min' => 'Os meses de idade do pet não podem ser negativos.',
            'age_months.max' => 'Os meses de idade do pet não podem ser maiores que 11.',
            'age_years.required' => 'A idade do pet é obrigatória.',
            'sex.required' => 'O sexo do pet é obrigatório.',
            'weight.numeric' => 'O peso do pet deve ser um número.',
            'weight.min' => 'O peso do pet não pode ser negativo.',
        ]);

        $age = trim($validated['age_years'] . ' anos ' . $validated['age_months'] . ' meses');

        $pet = Pet::create([
            'name' => $validated['name'],
            'species' => $validated['species'],
            'race' => $validated['race'],
            'size' => $validated['size'],
            'age' => $age,
            'sex' => $validated['sex'],
            'weight' => $validated['weight'],
            'observations' => $validated['observations'],
            'client_id' => $clienteId,
        ]);

        return redirect()->route('cliente.pets.index')
            ->with('sucesso', 'Pet cadastrado com sucesso!');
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
