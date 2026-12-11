<?php

namespace App\Http\Controllers;

use App\Models\Escola;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscolaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $escolas = Escola::withCount('turmas')
            ->orderBy('nome')
            ->get();

        return view('google-workspace.escolas.index', compact('escolas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('google-workspace.escolas.create');
    }

    /**     
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:escolas,nome',
        ], [
            'nome.required' => 'O nome da escola é obrigatório.',
            'nome.unique' => 'Já existe uma escola com este nome.',
        ]);

        try {
            DB::beginTransaction();

            Escola::create([
                'nome' => $request->nome
            ]);

            DB::commit();

            return redirect()->route('escolas.index')
                ->with('success', 'Escola cadastrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao cadastrar escola: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Escola $escola)
    {
        $escola->load(['turmas' => function ($query) {
            $query->orderBy('nome');
        }]);

        return view('google-workspace.escolas.show', compact('escola'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Escola $escola)
    {
        return view('google-workspace.escolas.edit', compact('escola'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Escola $escola)
    {
        $request->validate([
            'nome' => 'required|string|max:255|unique:escolas,nome,' . $escola->id,
        ], [
            'nome.required' => 'O nome da escola é obrigatório.',
            'nome.unique' => 'Já existe uma escola com este nome.',
        ]);

        try {
            DB::beginTransaction();

            $escola->update([
                'nome' => $request->nome
            ]);

            DB::commit();

            return redirect()->route('escolas.index')
                ->with('success', 'Escola atualizada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar escola: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Escola $escola)
    {
        try {
            DB::beginTransaction();

            // Verificar se a escola tem turmas antes de excluir
            if ($escola->turmas()->exists()) {
                return redirect()->route('escolas.index')
                    ->with('error', 'Não é possível excluir a escola pois ela possui turmas vinculadas.');
            }

            $escola->delete();

            DB::commit();

            return redirect()->route('escolas.index')
                ->with('success', 'Escola excluída com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('escolas.index')
                ->with('error', 'Erro ao excluir escola: ' . $e->getMessage());
        }
    }
}