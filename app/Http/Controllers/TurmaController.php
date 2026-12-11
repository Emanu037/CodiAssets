<?php

namespace App\Http\Controllers;

use App\Models\Turma;
use App\Models\Escola;
use App\Models\Aluno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TurmaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $escolaId = $request->get('escola_id');
        
        if ($escolaId) {
            $escola = Escola::findOrFail($escolaId);
            $turmas = Turma::where('escola_id', $escolaId)
                ->withCount('alunos')
                ->orderBy('nome')
                ->get();
        } else {
            $escola = null;
            $turmas = collect();
        }

        $escolas = Escola::orderBy('nome')->get();

        return view('google-workspace.turmas.index', compact('turmas', 'escolas', 'escola'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $escolaId = $request->get('escola_id');
        $escolas = Escola::orderBy('nome')->get();

        return view('google-workspace.turmas.create', compact('escolas', 'escolaId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'escola_id' => 'required|exists:escolas,id',
            'nome' => 'required|string|max:100',
            'nome_professor' => 'required|string|max:255',
            'matricula_professor' => 'nullable|string|max:50',
        ], [
            'escola_id.required' => 'A escola é obrigatória.',
            'nome.required' => 'O nome da turma é obrigatório.',
            'nome_professor.required' => 'O nome do professor é obrigatório.',
        ]);

        try {
            DB::beginTransaction();

            // Verificar se já existe turma com mesmo nome na mesma escola
            $turmaExistente = Turma::where('escola_id', $request->escola_id)
                ->where('nome', $request->nome)
                ->exists();

            if ($turmaExistente) {
                return redirect()->back()
                    ->with('error', 'Já existe uma turma com este nome na escola selecionada.')
                    ->withInput();
            }

            Turma::create($request->all());

            DB::commit();

            return redirect()->route('turmas.index', ['escola_id' => $request->escola_id])
                ->with('success', 'Turma cadastrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao cadastrar turma: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Turma $turma)
    {
        $turma->load(['escola', 'alunos' => function ($query) {
            $query->orderBy('nome');
        }]);

        return view('google-workspace.turmas.show', compact('turma'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turma $turma)
    {
        $escolas = Escola::orderBy('nome')->get();

        return view('google-workspace.turmas.edit', compact('turma', 'escolas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Turma $turma)
    {
        $request->validate([
            'escola_id' => 'required|exists:escolas,id',
            'nome' => 'required|string|max:100',
            'nome_professor' => 'required|string|max:255',
            'matricula_professor' => 'nullable|string|max:50',
        ], [
            'escola_id.required' => 'A escola é obrigatória.',
            'nome.required' => 'O nome da turma é obrigatório.',
            'nome_professor.required' => 'O nome do professor é obrigatório.',
        ]);

        try {
            DB::beginTransaction();

            // Verificar se já existe outra turma com mesmo nome na mesma escola
            $turmaExistente = Turma::where('escola_id', $request->escola_id)
                ->where('nome', $request->nome)
                ->where('id', '!=', $turma->id)
                ->exists();

            if ($turmaExistente) {
                return redirect()->back()
                    ->with('error', 'Já existe uma turma com este nome na escola selecionada.')
                    ->withInput();
            }

            $turma->update($request->all());

            DB::commit();

            return redirect()->route('turmas.index', ['escola_id' => $request->escola_id])
                ->with('success', 'Turma atualizada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao atualizar turma: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turma $turma)
    {
        try {
            DB::beginTransaction();

            // Verificar se a turma tem alunos antes de excluir
            if ($turma->alunos()->exists()) {
                return redirect()->route('turmas.index', ['escola_id' => $turma->escola_id])
                    ->with('error', 'Não é possível excluir a turma pois ela possui alunos vinculados.');
            }

            $escolaId = $turma->escola_id;
            $turma->delete();

            DB::commit();

            return redirect()->route('turmas.index', ['escola_id' => $escolaId])
                ->with('success', 'Turma excluída com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('turmas.index', ['escola_id' => $turma->escola_id])
                ->with('error', 'Erro ao excluir turma: ' . $e->getMessage());
        }
    }
}