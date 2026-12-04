<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Services;

class ServicesController extends Controller
{
    public function index()
    {
        $services = Services::where('is_deleted', false)
            ->orderBy('name')
            ->get();
        return view('admin.servicos.servicos', compact('services'));
    }
    public function store(Request $request)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:0',
        ],[
            'name.required' => 'Informe o nome do serviço.',
            'description.required' => 'Informe a descrição do serviço.',
            'price.required' => 'Informe o preço do serviço.',
            'price.numeric' => 'O preço deve ser um número válido.',
            'price.min' => 'O preço não pode ser negativo.',
            'duration.required' => 'Informe a duração do serviço.',
            'duration.integer' => 'A duração deve ser um número inteiro.',
            'duration.min' => 'A duração não pode ser negativa.',
        ]);

        Services::create([
            'name' => $dados['name'],
            'description' => $dados['description'],
            'price' => $dados['price'],
            'duration' => $dados['duration'],
        ]);

        return redirect()->route('admin.servicos.index')
            ->with('sucesso', 'Serviço cadastrado com sucesso!');
    }

    public function show(Services $service)
    {
        return view('admin.servicos.detalhes', compact('service'));
    }

    public function editar(Services $service)
    {
        return view('admin.servicos.editar', compact('service'));
    }

    public function update(Request $request, Services $service)
    {
        $dados = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:0',
        ],[
            'name.required' => 'Informe o nome do serviço.',
            'description.required' => 'Informe a descrição do serviço.',
            'price.required' => 'Informe o preço do serviço.',
            'price.numeric' => 'O preço deve ser um número válido.',
            'price.min' => 'O preço não pode ser negativo.',
            'duration.required' => 'Informe a duração do serviço.',
            'duration.integer' => 'A duração deve ser um número inteiro.',
            'duration.min' => 'A duração não pode ser negativa.',
        ]);

        $service->update([
            'name' => $dados['name'],
            'description' => $dados['description'],
            'price' => $dados['price'],
            'duration' => $dados['duration'],
        ]);

        return redirect()->route('admin.servicos.index')
            ->with('sucesso', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Services $service)
    {
        $service->update([
            'is_deleted' => true
        ]);

        return redirect()->route('admin.servicos.index')
            ->with('sucesso', 'Serviço excluído com sucesso!');
    }
}

