<?php

namespace App\Http\Controllers;

use App\Models\Proprietario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProprietarioController extends Controller
{
    // Constantes para melhor manutenibilidade
    private const TIPOS_ESTABELECIMENTO = ['apae', 'cmei', 'escola', 'externo', 'appdf', 'aproaut', 'sme', 'caic'];
    private const ITENS_POR_PAGINA = 30;

    public function index(Request $request)
    {
        $tipo = $request->get('tipo', 'professor');
        $search = $request->get('search');

        $query = Proprietario::where('tipo', $tipo);
        
        if ($search) { 
            $query->where(function($query) use ($search) {
                $query->where('nome', 'like', "%{$search}%")
                      ->orWhere('matricula', 'like', "%{$search}%")
                      ->orWhere('lotacao', 'like', "%{$search}%")
                      ->orWhere('endereco', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $proprietarios = $query->paginate(self::ITENS_POR_PAGINA)
            ->appends($request->only(['tipo', 'search']));

        return view('proprietarios.index', compact('proprietarios', 'tipo', 'search'));
    }

    public function create()
    {
        $tipo = request()->get('tipo', 'professor');
        return view('proprietarios.create', compact('tipo'));
    }

    public function store(Request $request)
    {
        $rules = $this->getValidationRules($request);
        $validated = $request->validate($rules);

        Proprietario::create($validated);

        return redirect()
            ->route('proprietarios.index', ['tipo' => $request->tipo])
            ->with('success', 'Proprietário criado com sucesso!');
    }

    public function show(Proprietario $proprietario)
    {
        // Carregar relações necessárias para otimizar performance
        $proprietario->load([
            'patrimoniosAtuais.patrimonio',
            'patrimonioProprietarios.patrimonio'
        ]);

        return view('proprietarios.show', compact('proprietario'));
    }

    public function edit(Proprietario $proprietario)
    {
        return view('proprietarios.edit', compact('proprietario'));
    }

    public function update(Request $request, Proprietario $proprietario)
    {
        $rules = $this->getValidationRules($request, $proprietario);
        $validated = $request->validate($rules);

        $proprietario->update($validated);

        return redirect()
            ->route('proprietarios.index', ['tipo' => $proprietario->tipo])
            ->with('success', 'Proprietário atualizado com sucesso!');
    }

    public function destroy(Proprietario $proprietario)
    {
        // Verificar se existem patrimônios vinculados antes de excluir
        if ($proprietario->patrimoniosAtuais()->exists()) {
            return redirect()
                ->route('proprietarios.index', ['tipo' => $proprietario->tipo])
                ->with('error', 'Não é possível excluir um proprietário com patrimônios vinculados!');
        }

        $proprietario->delete();

        return redirect()
            ->route('proprietarios.index', ['tipo' => $proprietario->tipo])
            ->with('success', 'Proprietário excluído com sucesso!');
    }

    /**
     * Método usado pelo autocomplete no front-end
     */
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:50'
        ]);

        $term = $request->get('q');

        $proprietarios = Proprietario::where('nome', 'like', "%{$term}%")
            ->orWhere('matricula', 'like', "%{$term}%")
            ->limit(10)
            ->get(['id', 'nome', 'matricula', 'tipo']); // Adicionado tipo para front-end

        return response()->json($proprietarios);
    }

    /**
     * Método auxiliar para regras de validação
     */
    private function getValidationRules(Request $request, Proprietario $proprietario = null): array
    {
        $tipo = $proprietario ? $proprietario->tipo : $request->tipo;
        
        $rules = [
            'nome' => 'required|string|max:255',
        ];

        if (!$proprietario) {
            $rules['tipo'] = 'required|in:professor,estabelecimento';
        }

        if ($tipo == 'professor') {
            // CORREÇÃO AQUI: Usar array para as regras da matrícula
            $matriculaRules = ['required', 'string', 'max:255'];
            
            if ($proprietario) {
                $matriculaRules[] = Rule::unique('proprietarios')->ignore($proprietario->id);
            } else {
                $matriculaRules[] = 'unique:proprietarios';
            }

            $rules['matricula'] = $matriculaRules;
            $rules['lotacao'] = 'required|string|max:255';
            $rules['situacao'] = 'required|in:ativo,inativo';
            $rules['email'] = 'nullable|email|max:255';
        } else {
            $rules['tipo_estabelecimento'] = ['required', Rule::in(self::TIPOS_ESTABELECIMENTO)];
            $rules['endereco'] = 'required|string|max:500';
            $rules['ramal'] = 'required|string|max:20';
            $rules['email'] = 'required|email|max:255';
        }

        return $rules;
    }

    /**
     * Método para buscar proprietários por tipo (API)
     */
    public function porTipo(Request $request, string $tipo)
    {
        $request->validate([
            'tipo' => 'in:professor,estabelecimento'
        ]);

        $proprietarios = Proprietario::where('tipo', $tipo)
            ->where('situacao', 'ativo')
            ->orderBy('nome')
            ->get(['id', 'nome', 'matricula']);

        return response()->json($proprietarios);
    }
}