<?php

namespace App\Http\Controllers;

use App\Models\Patrimonio;
use App\Models\Chamado;
use App\Models\Proprietario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class PatrimonioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Patrimonio::with('proprietarioAtual');

        // Obter o tipo da requisição
        $tipo = $request->get('tipo', 'notebook'); // Valor padrão: notebook

        // Filtro por tipo
        if ($request->has('tipo') && $request->tipo != '') {
            $query->where('tipo', $tipo);
        } else {
            // Se não especificou tipo, usa o padrão
            $query->where('tipo', $tipo);
        }

        // Filtro por status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filtro por pesquisa
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('numero', 'like', "%{$search}%")
                  ->orWhere('marca_modelo', 'like', "%{$search}%")
                  ->orWhere('service_tag', 'like', "%{$search}%");
            });
        }

        $patrimonios = $query->orderBy('numero')->paginate(20);

        return view('patrimonios.index', compact('patrimonios', 'tipo'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $tipo = $request->get('tipo', 'notebook');
        $proprietarios = Proprietario::orderBy('nome')->get();
        
        return view('patrimonios.create', compact('proprietarios', 'tipo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'numero' => 'required|integer|unique:patrimonios,numero',
                'marca_modelo' => 'required|string|max:255',
                'tipo' => 'required|in:notebook,outros_equipamentos',
                'categoria' => 'required_if:tipo,outros_equipamentos|string|max:255',
                'service_tag' => 'nullable|string|max:255',
                'status' => 'required|in:ATIVO,INATIVO,MANUTENCAO',
                'proprietario_atual_id' => 'nullable|exists:proprietarios,id',
            ]);

            $patrimonio = Patrimonio::create($validated);

            // Se foi informado um proprietário, criar o vínculo histórico
            if (!empty($validated['proprietario_atual_id'])) {
                DB::table('patrimonio_proprietarios')->insert([
                    'patrimonio_numero' => $patrimonio->numero,
                    'proprietario_id' => $validated['proprietario_atual_id'],
                    'data_inicio' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            return redirect()->route('patrimonios.show', $patrimonio->numero)
                ->with('success', 'Patrimônio criado com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao criar patrimônio: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($numero)
    {
        $patrimonio = Patrimonio::with([
            'patrimonioProprietarios.proprietario', 
            'proprietarioAtual'
        ])->where('numero', $numero)->firstOrFail();

        // Carregar chamados atuais do patrimônio
        $chamadosAtuais = Chamado::where('patrimonio_numero', $patrimonio->numero)
            ->where('status', '!=', 'RESOLVIDO')
            ->with('proprietario')
            ->get();

        // Carregar histórico completo de chamados (todos os chamados já associados)
        $historicoChamados = Chamado::where('patrimonio_numero', $patrimonio->numero)
            ->with('proprietario')
            ->orderBy('data_abertura', 'desc')
            ->get();

        return view('patrimonios.show', compact(
            'patrimonio', 
            'chamadosAtuais', 
            'historicoChamados'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patrimonio $patrimonio)
    {
        $patrimonio->load('proprietarioAtual');
        $proprietarios = Proprietario::orderBy('nome')->get();

        return view('patrimonios.edit', compact('patrimonio', 'proprietarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patrimonio $patrimonio)
{
    try {
        DB::beginTransaction();

        // Validação corrigida
        $validated = $request->validate([
            'marca_modelo' => 'required|string|max:255',
            // 'tipo' => 'required|in:notebook,outros_equipamentos', // REMOVER esta linha
            'categoria' => $patrimonio->tipo == 'outros_equipamentos' ? 'required|string|max:255' : 'nullable',
            'service_tag' => 'nullable|string|max:255',
            'status' => 'required|in:ATIVO,INATIVO,MANUTENCAO',
            'proprietario_atual_id' => 'nullable|exists:proprietarios,id',
        ]);

        // DEBUG: Verifique o que está chegando
        \Log::info('Dados recebidos no update:', $request->all());
        \Log::info('Patrimônio sendo atualizado:', ['numero' => $patrimonio->numero]);

        // Verificar se o proprietário foi alterado
        $proprietarioAntigo = $patrimonio->proprietario_atual_id;
        $proprietarioNovo = $validated['proprietario_atual_id'] ?? null;

        // Atualizar o patrimônio
        $patrimonio->update($validated);

        // Se o proprietário foi alterado, atualizar o histórico
        if ($proprietarioAntigo != $proprietarioNovo) {
            // Finalizar o vínculo anterior se existia
            if ($proprietarioAntigo) {
                DB::table('patrimonio_proprietarios')
                    ->where('patrimonio_numero', $patrimonio->numero)
                    ->where('proprietario_id', $proprietarioAntigo)
                    ->whereNull('data_fim')
                    ->update(['data_fim' => now()]);
            }

            // Criar novo vínculo se foi informado um novo proprietário
            if ($proprietarioNovo) {
                DB::table('patrimonio_proprietarios')->insert([
                    'patrimonio_numero' => $patrimonio->numero,
                    'proprietario_id' => $proprietarioNovo,
                    'data_inicio' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        DB::commit();

        return redirect()->route('patrimonios.show', $patrimonio->numero)
            ->with('success', 'Patrimônio atualizado com sucesso!');

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        \Log::error('Erro de validação no update:', $e->errors());
        return back()->withErrors($e->validator)->withInput();
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Erro geral no update:', ['error' => $e->getMessage()]);
        return back()->with('error', 'Erro ao atualizar patrimônio: ' . $e->getMessage())->withInput();
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patrimonio $patrimonio)
    {
        try {
            DB::beginTransaction();

            // Verificar se existem chamados vinculados
            $chamadosVinculados = Chamado::where('patrimonio_numero', $patrimonio->numero)->exists();
            
            if ($chamadosVinculados) {
                return back()->with('error', 'Não é possível excluir este patrimônio pois existem chamados vinculados a ele.');
            }

            // Excluir histórico de proprietários
            DB::table('patrimonio_proprietarios')
                ->where('patrimonio_numero', $patrimonio->numero)
                ->delete();

            $patrimonio->delete();

            DB::commit();

            return redirect()->route('patrimonios.index', ['tipo' => $patrimonio->tipo])
                ->with('success', 'Patrimônio excluído com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir patrimônio: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar histórico completo de chamados
     */
    public function historicoCompleto($numero)
    {
        $patrimonio = Patrimonio::with(['proprietarioAtual'])->where('numero', $numero)->firstOrFail();

        $historicoChamados = Chamado::where('patrimonio_numero', $patrimonio->numero)
            ->with('proprietario')
            ->orderBy('data_abertura', 'desc')
            ->paginate(20);

        return view('patrimonios.historico-completo', compact('patrimonio', 'historicoChamados'));
    }

    /**
     * Associar chamado ao patrimônio
     */
    public function associarChamado(Request $request, $numero)
    {
        try {
            $validated = $request->validate([
                'chamado_id' => 'required|exists:chamados,id',
            ]);

            $chamado = Chamado::find($validated['chamado_id']);
            $chamado->update(['patrimonio_numero' => $numero]);

            return back()->with('success', 'Chamado associado ao patrimônio com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao associar chamado: ' . $e->getMessage());
        }
    }

    /**
     * Remover chamado do patrimônio
     */
    public function removerChamado($patrimonioNumero, $chamadoId)
    {
        try {
            $chamado = Chamado::where('id', $chamadoId)
                ->where('patrimonio_numero', $patrimonioNumero)
                ->firstOrFail();

            $chamado->update(['patrimonio_numero' => null]);

            return back()->with('success', 'Chamado removido do patrimônio com sucesso!');

        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao remover chamado: ' . $e->getMessage());
        }
    }

    /**
     * Buscar patrimônio para autocomplete
     */
    public function buscar(Request $request)
    {
        $query = $request->get('q');
        
        $patrimonios = Patrimonio::where('numero', 'like', "%{$query}%")
            ->orWhere('marca_modelo', 'like', "%{$query}%")
            ->select('numero', 'marca_modelo', 'tipo')
            ->limit(10)
            ->get();

        return response()->json($patrimonios);
    }

    /**
     * Atualizar proprietário do patrimônio
     */
    public function atualizarProprietario(Request $request, Patrimonio $patrimonio)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'proprietario_atual_id' => 'nullable|exists:proprietarios,id',
            ]);

            // Verificar se o proprietário foi alterado
            $proprietarioAntigo = $patrimonio->proprietario_atual_id;
            $proprietarioNovo = $validated['proprietario_atual_id'];

            // Atualizar o patrimônio
            $patrimonio->update($validated);

            // Se o proprietário foi alterado, atualizar o histórico
            if ($proprietarioAntigo != $proprietarioNovo) {
                // Finalizar o vínculo anterior se existia
                if ($proprietarioAntigo) {
                    DB::table('patrimonio_proprietarios')
                        ->where('patrimonio_numero', $patrimonio->numero)
                        ->where('proprietario_id', $proprietarioAntigo)
                        ->whereNull('data_fim')
                        ->update(['data_fim' => now()]);
                }

                // Criar novo vínculo se foi informado um novo proprietário
                if ($proprietarioNovo) {
                    DB::table('patrimonio_proprietarios')->insert([
                        'patrimonio_numero' => $patrimonio->numero,
                        'proprietario_id' => $proprietarioNovo,
                        'data_inicio' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();

            return back()->with('success', 'Proprietário atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao atualizar proprietário: ' . $e->getMessage());
        }
    }

    public function gerarTermoPermissao($numero)
    {
        $patrimonio = Patrimonio::with('proprietarioAtual')->where('numero', $numero)->firstOrFail();
        
        // Verificar se o patrimônio tem proprietário
        if (!$patrimonio->proprietarioAtual) {
            return redirect()->back()->with('error', 'Este patrimônio não possui um proprietário atribuído.');
        }

        $data = [
            'patrimonio' => $patrimonio,
            'data_emissao' => Carbon::now()->format('d/m/Y'),
            'ano' => Carbon::now()->year,
        ];

        $pdf = PDF::loadView('patrimonios.termo-permissao', $data);
        
        return $pdf->stream("termo-permissao-{$patrimonio->numero}.pdf");
    }
}

