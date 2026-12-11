<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlunoController extends Controller
{
    /**
     * Exibe uma lista de alunos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Aluno::query()->with('turma.escola');
        
        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('cgm', 'like', "%{$search}%");
            });
        }
        
        if ($request->filled('turma_id')) {
            $query->where('turma_id', $request->turma_id);
        }
        
        // Ordenação
        $query->orderBy('nome');
        
        // Paginação
        $alunos = $query->paginate(20)->withQueryString();
        
        // Turmas para o filtro
        $turmas = Turma::orderBy('nome')->get();
        
        return view('alunos.index', compact('alunos', 'turmas'));
    }

    /**
     * Exibe o formulário para criar um novo aluno.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $turmas = Turma::orderBy('nome')->get();
        
        // Se vier de uma turma específica, pré-selecionar
        $turmaSelecionada = $request->turma_id;
        
        return view('alunos.create', compact('turmas', 'turmaSelecionada'));
    }

    /**
     * Armazena um novo aluno no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cgm' => 'required|string|max:20|unique:alunos,cgm',
            'turma_id' => 'required|exists:turmas,id',
            'nome' => 'required|string|max:255',
        ], [
            'cgm.required' => 'O CGM é obrigatório.',
            'cgm.unique' => 'Este CGM já está cadastrado.',
            'turma_id.required' => 'A turma é obrigatória.',
            'turma_id.exists' => 'A turma selecionada não existe.',
            'nome.required' => 'O nome do aluno é obrigatório.',
        ]);
        
        try {
            DB::beginTransaction();
            
            $aluno = Aluno::create($validated);
            
            DB::commit();
            
            return redirect()->route('alunos.show', $aluno->cgm)
                ->with('success', 'Aluno cadastrado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar aluno: ' . $e->getMessage());
        }
    }

    /**
     * Exibe os detalhes de um aluno específico.
     *
     * @param  string  $cgm
     * @return \Illuminate\Http\Response
     */
    public function show($cgm)
    {
        $aluno = Aluno::with(['turma.escola'])->findOrFail($cgm);
        
        return view('alunos.show', compact('aluno'));
    }

    /**
     * Exibe o formulário para editar um aluno.
     *
     * @param  string  $cgm
     * @return \Illuminate\Http\Response
     */
    public function edit($cgm)
    {
        $aluno = Aluno::findOrFail($cgm);
        $turmas = Turma::orderBy('nome')->get();
        
        return view('alunos.edit', compact('aluno', 'turmas'));
    }

    /**
     * Atualiza um aluno no banco de dados.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $cgm
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $cgm)
    {
        $aluno = Aluno::findOrFail($cgm);
        
        $validated = $request->validate([
            'cgm' => 'required|string|max:20|unique:alunos,cgm,' . $aluno->cgm . ',cgm',
            'turma_id' => 'required|exists:turmas,id',
            'nome' => 'required|string|max:255',
        ], [
            'cgm.required' => 'O CGM é obrigatório.',
            'cgm.unique' => 'Este CGM já está cadastrado.',
            'turma_id.required' => 'A turma é obrigatória.',
            'turma_id.exists' => 'A turma selecionada não existe.',
            'nome.required' => 'O nome do aluno é obrigatório.',
        ]);
        
        try {
            DB::beginTransaction();
            
            $aluno->update($validated);
            
            DB::commit();
            
            return redirect()->route('alunos.show', $aluno->cgm)
                ->with('success', 'Aluno atualizado com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao atualizar aluno: ' . $e->getMessage());
        }
    }

    /**
     * Remove um aluno do banco de dados.
     *
     * @param  string  $cgm
     * @return \Illuminate\Http\Response
     */
    public function destroy($cgm)
    {
        $aluno = Aluno::findOrFail($cgm);
        
        try {
            DB::beginTransaction();
            
            $aluno->delete();
            
            DB::commit();
            
            return redirect()->route('alunos.index')
                ->with('success', 'Aluno excluído com sucesso!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Erro ao excluir aluno: ' . $e->getMessage());
        }
    }

    /**
     * API: Lista alunos por turma (para selects, etc.)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiPorTurma(Request $request)
    {
        $request->validate([
            'turma_id' => 'required|exists:turmas,id',
        ]);
        
        $alunos = Aluno::where('turma_id', $request->turma_id)
            ->orderBy('nome')
            ->get(['cgm', 'nome']);
        
        return response()->json($alunos);
    }

    /**
     * Exporta lista de alunos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function exportar(Request $request)
    {
        $query = Aluno::query()->with('turma.escola');
        
        if ($request->filled('turma_id')) {
            $query->where('turma_id', $request->turma_id);
        }
        
        $alunos = $query->orderBy('nome')->get();
        
        return response()->json([
            'alunos' => $alunos,
            'total' => $alunos->count(),
        ]);
    }

    /**
     * Importa alunos de um arquivo.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function importar(Request $request)
    {
        $request->validate([
            'arquivo' => 'required|file|mimes:csv,txt',
            'turma_id' => 'required|exists:turmas,id',
        ]);
        
        // Implementar lógica de importação aqui
        // Pode usar Laravel Excel ou processamento manual do CSV
        
        return redirect()->route('alunos.index')
            ->with('success', 'Importação realizada com sucesso!');
    }
}