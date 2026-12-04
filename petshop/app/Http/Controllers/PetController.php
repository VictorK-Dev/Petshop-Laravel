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
            'age_years' => 'required|integer|min:0|max:255',
            'age_months' => 'nullable|integer|min:0|max:11',
            'sex' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string',
        ], [
            'name.required' => 'O nome do pet é obrigatório.',
            'species.required' => 'A espécie do pet é obrigatória.',
            'race.required' => 'A raça do pet é obrigatória.',
            'size.required' => 'O tamanho do pet é obrigatório.',
            'age_years.integer' => 'A idade do pet deve ser um número inteiro.',
            'age_years.min' => 'A idade do pet não pode ser negativa.',
            'age_months.integer' => 'Os meses de idade do pet devem ser um número inteiro.',
            'age_months.min' => 'Os meses de idade do pet não podem ser negativos.',
            'age_months.max' => 'Os meses de idade do pet não podem ser maiores que 11.',
            'age_years.required' => 'A idade do pet é obrigatória.',
            'sex.required' => 'O sexo do pet é obrigatório.',
            'weight.numeric' => 'O peso do pet deve ser um número.',
            'weight.min' => 'O peso do pet não pode ser negativo.',
        ]);

        $age = $validated['age_years'] * 12 + $validated['age_months'];

        $pet = Pet::create([
            'name' => $validated['name'],
            'species' => $validated['species'],
            'race' => $validated['race'],
            'size' => $validated['size'],
            'age' => $age,
            'sex' => $validated['sex'],
            'weight' => $validated['weight'],
            'observations' => $validated['observations'] ?? 'Não possui Observações.',
            'client_id' => $clienteId,
        ]);

        if($pet){
            return redirect()->route('cliente.pets.index')
                ->with('sucesso', 'Pet cadastrado com sucesso!');
        }

        return redirect()->route('cliente.pets.index')
            ->with('status',' Não foi possível salvar o Pet no Banco!');


    }

    public function showAll(){
        $pets = Pet::where('is_deleted', false)
            ->with('client')
            ->get();

        return view('cliente.pets.index', compact('pets'));
    }

    public function show(Pet $pet)
    {
        return view('cliente/pet-detalhes', compact('pet'));
    }

    public function editar(Pet $pet)
    {
        return view('cliente/pet-editar', compact('pet'));
    }

    public function update(Request $request, Pet $pet)
    {
        if (!$pet) {
            return response()->json([
                'message' => 'Pet não encontrado!'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'race' => 'required|string|max:255',
            'size' => 'required|string|max:255',
            'age_years' => 'required|integer|min:0|max:255',
            'age_months' => 'nullable|integer|min:0|max:11',
            'sex' => 'required|string|max:255',
            'weight' => 'nullable|numeric|min:0',
            'observations' => 'nullable|string',
        ], [
            'name.required' => 'O nome do pet é obrigatório.',
            'species.required' => 'A espécie do pet é obrigatória.',
            'race.required' => 'A raça do pet é obrigatória.',
            'size.required' => 'O tamanho do pet é obrigatório.',
            'age_years.integer' => 'A idade do pet deve ser um número inteiro.',
            'age_years.min' => 'A idade do pet não pode ser negativa.',
            'age_months.integer' => 'Os meses de idade do pet devem ser um número inteiro.',
            'age_months.min' => 'Os meses de idade do pet não podem ser negativos.',
            'age_months.max' => 'Os meses de idade do pet não podem ser maiores que 11.',
            'age_years.required' => 'A idade do pet é obrigatória.',
            'sex.required' => 'O sexo do pet é obrigatório.',
            'weight.numeric' => 'O peso do pet deve ser um número.',
            'weight.min' => 'O peso do pet não pode ser negativo.',
        ]);

        $age = $validated['age_years'] * 12 + $validated['age_months'];

        $pet ->update([
            'name' => $validated['name'],
            'species' => $validated['species'],
            'race' => $validated['race'],
            'size' => $validated['size'],
            'age' => $age,
            'sex' => $validated['sex'],
            'weight' => $validated['weight'],
            'observations' => $validated['observations'],
        ]);

        return redirect()->route('cliente.pets.index')
            ->with('sucesso', 'Pet atualizado com sucesso!');
    }

    /**
     * Excluir um pet (exclusão lógica).
     */
    public function destroy(Pet $pet)
    {
        if (!$pet) {
            return response()->json([
                'message' => 'Pet não encontrado!'
            ], 404);
        }

        $pet->update([
            'is_deleted' => true
        ]);

        return redirect()->route('cliente.pets.index')
            ->with('sucesso', 'Pet excluído com sucesso!');
    }
}
