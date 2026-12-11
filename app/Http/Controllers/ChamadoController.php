<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use App\Models\Patrimonio;
use App\Models\Proprietario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ChamadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Chamado::with(['proprietario', 'patrimonio']);

        // Filtro por pesquisa
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('titulo', 'like', "%{$search}%")
                  ->orWhere('descricao', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('telefone', 'like', "%{$search}%"); // ADICIONEI TELEFONE NA BUSCA
            });
        }

        // Filtro por status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filtro por patrimônio
        if ($request->has('patrimonio') && $request->patrimonio != '') {
            $query->where('patrimonio_numero', $request->patrimonio);
        }

        // Ordenação padrão por data de abertura decrescente
        $query->orderBy('data_abertura', 'desc');

        $chamados = $query->paginate(15);

        return view('chamados.index', compact('chamados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $patrimonios = Patrimonio::with('proprietarioAtual')
            ->orderBy('numero')
            ->get();
        
        return view('chamados.create', compact('patrimonios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'patrimonio_numero' => 'required|integer|exists:patrimonios,numero',
                'proprietario_id' => 'required|exists:proprietarios,id',
                'titulo' => 'required|string|max:255',
                'descricao' => 'required|string',
                'telefone' => 'required|string|max:20', // ADICIONEI VALIDAÇÃO DO TELEFONE
                'status' => 'required|in:ABERTO,EM_ANDAMENTO,AGUARDANDO_RETORNO,RESOLVIDO',
                'data_abertura' => 'required|date',
                'data_fechamento' => 'nullable|date|after_or_equal:data_abertura',
            ]);

            // Verificar se o patrimônio existe
            $patrimonio = Patrimonio::find($validated['patrimonio_numero']);
            if (!$patrimonio) {
                return back()->with('error', 'Patrimônio não encontrado.')->withInput();
            }

            // Verificar se o proprietário existe
            $proprietario = Proprietario::find($validated['proprietario_id']);
            if (!$proprietario) {
                return back()->with('error', 'Proprietário não encontrado.')->withInput();
            }

            // Se status for RESOLVIDO, garantir que data_fechamento está preenchida
            if ($validated['status'] == 'RESOLVIDO' && empty($validated['data_fechamento'])) {
                $validated['data_fechamento'] = now();
            }

            // Se status não for RESOLVIDO, garantir que data_fechamento está vazia
            if ($validated['status'] != 'RESOLVIDO' && !empty($validated['data_fechamento'])) {
                $validated['data_fechamento'] = null;
            }

            $chamado = Chamado::create($validated);

            // ✅ ATUALIZAR STATUS DO PATRIMÔNIO BASEADO NOS CHAMADOS
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return redirect()->route('chamados.show', $chamado->id)
                ->with('success', 'Chamado criado com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao criar chamado: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Chamado $chamado)
    {
        $chamado->load(['proprietario', 'patrimonio.proprietarioAtual']);
        
        $patrimonio = Patrimonio::with('proprietarioAtual')->find($chamado->patrimonio_numero);

        return view('chamados.show', compact('chamado', 'patrimonio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chamado $chamado)
    {
        $chamado->load(['proprietario', 'patrimonio']);
        $proprietarios = Proprietario::orderBy('nome')->get();

        return view('chamados.edit', compact('chamado', 'proprietarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chamado $chamado)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'patrimonio_numero' => 'required|integer|exists:patrimonios,numero',
                'proprietario_id' => 'required|exists:proprietarios,id',
                'titulo' => 'required|string|max:255',
                'descricao' => 'required|string',
                'telefone' => 'required|string|max:20', // ADICIONEI VALIDAÇÃO DO TELEFONE
                'status' => 'required|in:ABERTO,EM_ANDAMENTO,AGUARDANDO_RETORNO,RESOLVIDO',
                'data_abertura' => 'required|date',
                'data_fechamento' => 'nullable|date|after_or_equal:data_abertura',
            ]);

            // Verificar se o patrimônio existe
            $patrimonio = Patrimonio::find($validated['patrimonio_numero']);
            if (!$patrimonio) {
                return back()->with('error', 'Patrimônio não encontrado.')->withInput();
            }

            // Verificar se o proprietário existe
            $proprietario = Proprietario::find($validated['proprietario_id']);
            if (!$proprietario) {
                return back()->with('error', 'Proprietário não encontrado.')->withInput();
            }

            // Guardar patrimônio antigo para atualização
            $patrimonioAntigoNumero = $chamado->patrimonio_numero;
            $patrimonioAntigo = $patrimonioAntigoNumero ? Patrimonio::find($patrimonioAntigoNumero) : null;

            // Lógica para data_fechamento baseada no status
            if ($validated['status'] == 'RESOLVIDO') {
                // Se está marcando como RESOLVIDO e não tem data_fechamento, usar data atual
                if (empty($validated['data_fechamento'])) {
                    $validated['data_fechamento'] = now();
                }
            } else {
                // Se não é RESOLVIDO, remover data_fechamento
                $validated['data_fechamento'] = null;
            }

            $chamado->update($validated);

            // ✅ ATUALIZAR STATUS DOS PATRIMÔNIOS (antigo e novo)
            if ($patrimonioAntigo && $patrimonioAntigo->numero !== $validated['patrimonio_numero']) {
                $patrimonioAntigo->atualizarStatusBaseadoEmChamados();
            }
            
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return redirect()->route('chamados.show', $chamado->id)
                ->with('success', 'Chamado atualizado com sucesso!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return back()->withErrors($e->validator)->withInput();
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao atualizar chamado: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chamado $chamado)
    {
        try {
            DB::beginTransaction();

            // Guardar patrimônio para atualização após exclusão
            $patrimonio = $chamado->patrimonio;

            $chamado->delete();

            // ✅ ATUALIZAR STATUS DO PATRIMÔNIO APÓS EXCLUSÃO
            if ($patrimonio) {
                $patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return redirect()->route('chamados.index')
                ->with('success', 'Chamado excluído com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir chamado: ' . $e->getMessage());
        }
    }

    /**
     * Método para fechar um chamado
     */
    public function fecharChamado(Chamado $chamado)
    {
        try {
            DB::beginTransaction();

            $chamado->update([
                'status' => 'RESOLVIDO',
                'data_fechamento' => now()
            ]);

            // ✅ ATUALIZAR STATUS DO PATRIMÔNIO
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return back()->with('success', 'Chamado fechado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao fechar chamado: ' . $e->getMessage());
        }
    }

    /**
     * Método para reabrir um chamado
     */
    public function reabrirChamado(Chamado $chamado)
    {
        try {
            DB::beginTransaction();

            $chamado->update([
                'status' => 'EM_ANDAMENTO',
                'data_fechamento' => null
            ]);

            // ✅ ATUALIZAR STATUS DO PATRIMÔNIO
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return back()->with('success', 'Chamado reaberto com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao reabrir chamado: ' . $e->getMessage());
        }
    }

    /**
     * Método para obter estatísticas dos chamados
     */
    public function estatisticas()
    {
        $totalChamados = Chamado::count();
        $chamadosAbertos = Chamado::where('status', 'ABERTO')->count();
        $chamadosEmAndamento = Chamado::where('status', 'EM_ANDAMENTO')->count();
        $chamadosAguardandoRetorno = Chamado::where('status', 'AGUARDANDO_RETORNO')->count();
        $chamadosResolvidos = Chamado::where('status', 'RESOLVIDO')->count();
        
        $chamadosRecentes = Chamado::with(['proprietario', 'patrimonio'])
            ->orderBy('data_abertura', 'desc')
            ->limit(10)
            ->get();

        $tempoMedioResolucao = Chamado::where('status', 'RESOLVIDO')
            ->whereNotNull('data_fechamento')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, data_abertura, data_fechamento)) as tempo_medio')
            ->first();

        // Patrimônios com mais chamados
        $patrimoniosComMaisChamados = Patrimonio::withCount(['chamados as total_chamados'])
            ->orderBy('total_chamados', 'desc')
            ->limit(5)
            ->get();

        return view('chamados.estatisticas', compact(
            'totalChamados',
            'chamadosAbertos',
            'chamadosEmAndamento',
            'chamadosAguardandoRetorno',
            'chamadosResolvidos',
            'chamadosRecentes',
            'tempoMedioResolucao',
            'patrimoniosComMaisChamados'
        ));
    }

    /**
     * Método para buscar patrimônio via AJAX
     */
    public function buscarPatrimonio($numero)
    {
        $patrimonio = Patrimonio::with('proprietarioAtual')->find($numero);
        
        if (!$patrimonio) {
            return response()->json([
                'success' => false,
                'message' => 'Patrimônio não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'patrimonio' => [
                'numero' => $patrimonio->numero,
                'marca_modelo' => $patrimonio->marca_modelo,
                'tipo' => $patrimonio->tipo,
                'status' => $patrimonio->status,
                'status_real' => $patrimonio->status_real,
                'proprietario' => $patrimonio->proprietarioAtual ? [
                    'id' => $patrimonio->proprietarioAtual->id,
                    'nome' => $patrimonio->proprietarioAtual->nome,
                    'tipo' => $patrimonio->proprietarioAtual->tipo,
                    'telefone' => $patrimonio->proprietarioAtual->telefone // ADICIONEI TELEFONE DO PROPRIETÁRIO
                ] : null
            ]
        ]);
    }

    /**
     * Método para obter chamados por patrimônio
     */
    public function porPatrimonio($patrimonioNumero)
    {
        $chamados = Chamado::with(['proprietario', 'patrimonio'])
            ->where('patrimonio_numero', $patrimonioNumero)
            ->orderBy('data_abertura', 'desc')
            ->get();

        $patrimonio = Patrimonio::find($patrimonioNumero);

        return view('chamados.por-patrimonio', compact('chamados', 'patrimonio'));
    }

    /**
     * Método para atualizar status de chamado rapidamente
     */
    public function atualizarStatusRapido(Request $request, Chamado $chamado)
    {
        try {
            DB::beginTransaction();

            $validated = $request->validate([
                'status' => 'required|in:ABERTO,EM_ANDAMENTO,AGUARDANDO_RETORNO,RESOLVIDO',
            ]);

            $dadosAtualizacao = ['status' => $validated['status']];

            // Lógica para data_fechamento baseada no status
            if ($validated['status'] == 'RESOLVIDO') {
                $dadosAtualizacao['data_fechamento'] = now();
            } else {
                $dadosAtualizacao['data_fechamento'] = null;
            }

            $chamado->update($dadosAtualizacao);

            // ✅ ATUALIZAR STATUS DO PATRIMÔNIO
            if ($chamado->patrimonio) {
                $chamado->patrimonio->atualizarStatusBaseadoEmChamados();
            }

            DB::commit();

            return back()->with('success', 'Status do chamado atualizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao atualizar status: ' . $e->getMessage());
        }
    }

    public function gerarPdf($id)
{
    // CORREÇÃO: Carregar explicitamente todos os relacionamentos necessários
    $chamado = Chamado::with([
        'proprietario', 
        'patrimonio' // Isso deve carregar o patrimônio relacionado
    ])->findOrFail($id);
    
    // DEBUG: Verificar se o patrimônio está sendo carregado
    // dd($chamado->patrimonio); // Descomente para testar
    
    // Gerar número do protocolo (ano atual + ID)
    $anoAtual = Carbon::now()->year;
    $numeroProtocolo = str_pad($chamado->id, 3, '0', STR_PAD_LEFT) . '/' . $anoAtual;
    
    $data = [
        'chamado' => $chamado,
        'numeroProtocolo' => $numeroProtocolo,
        'dataSolicitacao' => Carbon::now()->format('d/m/Y'),
    ];
    
    $pdf = PDF::loadView('chamados.pdf-protocolo', $data);
    
    // Configurar o papel para A4 e orientação retrato
    $pdf->setPaper('a4', 'portrait');
    
    // Baixar o PDF com nome personalizado
    return $pdf->download('protocolo-chamado-' . $chamado->id . '.pdf');
}
}