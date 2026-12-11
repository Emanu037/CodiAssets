<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\ProprietarioController;
use App\Http\Controllers\PatrimonioController;
use App\Http\Controllers\ChamadoController;
use App\Http\Controllers\EscolaController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\AlunoController;
use App\Http\Controllers\GoogleWorkspaceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('patrimonios.index', ['tipo' => 'notebook']);
});

// ================== ROTAS PÚBLICAS (SEM LOGIN) ==================
Route::prefix('admin')->group(function () {
    // Login - rotas públicas
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
});

// ================== ROTAS PROTEGIDAS (REQUEREM LOGIN) ==================
Route::middleware(['admin.auth'])->group(function () {
    
    // Logout
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ================== PERFIL DENTRO DO MIDDLEWARE ==================
    Route::get('/profile', function () {
        try {
            $admin = Auth::guard('admin')->user();
            
            if (!$admin) {
                return redirect('/admin/login');
            }
            
            return view('profile.show', compact('admin'));
        } catch (\Exception $e) {
            return "Erro ao carregar perfil: " . $e->getMessage();
        }
    })->name('profile.show');

    // ================== ROTAS DE PROPRIETÁRIOS ==================
    Route::resource('proprietarios', ProprietarioController::class);
    Route::get('/proprietarios/search', [ProprietarioController::class, 'search'])
        ->name('proprietarios.search');

    // ================== ROTAS DE PATRIMÔNIOS ==================
    Route::prefix('patrimonios')->group(function () {
        // Listagem
        Route::get('/', [PatrimonioController::class, 'index'])->name('patrimonios.index');
        
        // Criar patrimônio
        Route::get('/create', [PatrimonioController::class, 'create'])->name('patrimonios.create');
        Route::post('/', [PatrimonioController::class, 'store'])->name('patrimonios.store');
        
        // Show / Edit / Update / Delete
        Route::get('/{patrimonio}', [PatrimonioController::class, 'show'])->name('patrimonios.show');
        Route::get('/{patrimonio}/edit', [PatrimonioController::class, 'edit'])->name('patrimonios.edit');
        Route::put('/{patrimonio}', [PatrimonioController::class, 'update'])->name('patrimonios.update');
        Route::delete('/{patrimonio}', [PatrimonioController::class, 'destroy'])->name('patrimonios.destroy');
        
        // Atualizar proprietário
        Route::post('/{patrimonio}/atualizar-proprietario', [PatrimonioController::class, 'atualizarProprietario'])
            ->name('patrimonios.atualizar-proprietario');

        // Rotas para histórico e associação de chamados
        Route::get('/{patrimonio}/historico-completo', [PatrimonioController::class, 'historicoCompleto'])
            ->name('patrimonios.historico-completo');
        
        Route::post('/{patrimonio}/associar-chamado', [PatrimonioController::class, 'associarChamado'])
            ->name('patrimonios.associar-chamado');
        
        Route::delete('/{patrimonio}/remover-chamado/{chamado}', [PatrimonioController::class, 'removerChamado'])
            ->name('patrimonios.remover-chamado');

        // Busca de patrimônios
        Route::get('/buscar/patrimonios', [PatrimonioController::class, 'buscar'])
            ->name('patrimonios.buscar');

        // PDF de termo de permissão
        Route::get('/{numero}/termo-permissao', [PatrimonioController::class, 'gerarTermoPermissao'])
            ->name('patrimonios.termo-permissao');
    });

    // Alternativa para acessar diretamente por tipo 
    Route::get('/patrimonios/tipo/{tipo}', [PatrimonioController::class, 'index'])
        ->name('patrimonios.por-tipo');

    // ================== ROTAS DE CHAMADOS ==================
    Route::prefix('chamados')->group(function () {
        // Listagem
        Route::get('/', [ChamadoController::class, 'index'])->name('chamados.index');
        
        // Criar chamado
        Route::get('/create', [ChamadoController::class, 'create'])->name('chamados.create');
        Route::post('/', [ChamadoController::class, 'store'])->name('chamados.store');
        
        // Visualizar chamado
        Route::get('/{chamado}', [ChamadoController::class, 'show'])->name('chamados.show');
        
        // Editar chamado
        Route::get('/{chamado}/edit', [ChamadoController::class, 'edit'])->name('chamados.edit');
        Route::put('/{chamado}', [ChamadoController::class, 'update'])->name('chamados.update');
        
        // Excluir chamado
        Route::delete('/{chamado}', [ChamadoController::class, 'destroy'])->name('chamados.destroy');
        
        // Ações específicas
        Route::post('/{chamado}/fechar', [ChamadoController::class, 'fecharChamado'])
            ->name('chamados.fechar');
        
        Route::post('/{chamado}/reabrir', [ChamadoController::class, 'reabrirChamado'])
            ->name('chamados.reabrir');
        
        // Estatísticas
        Route::get('/estatisticas/geral', [ChamadoController::class, 'estatisticas'])
            ->name('chamados.estatisticas');
        
        // Busca de patrimônio para chamados
        Route::get('/buscar/patrimonio/{numero}', [ChamadoController::class, 'buscarPatrimonio'])
            ->name('chamados.buscar-patrimonio');
        
        // Chamados por patrimônio
        Route::get('/patrimonio/{patrimonioNumero}', [ChamadoController::class, 'porPatrimonio'])
            ->name('chamados.por-patrimonio');

        // PDF de chamado
        Route::get('/{id}/pdf', [ChamadoController::class, 'gerarPdf'])->name('chamados.pdf');
    });

    // ================== ROTAS DO GOOGLE WORKSPACE ==================
    // Rotas principais sem prefixo (para compatibilidade com o menu)
    Route::resource('escolas', EscolaController::class);
    Route::resource('turmas', TurmaController::class);
    Route::resource('alunos', AlunoController::class);

    // Rotas com prefixo google-workspace (alternativas)
    Route::prefix('google-workspace')->name('google-workspace.')->group(function () {
        // Sincronização com Google Workspace
        Route::get('/sync', [GoogleWorkspaceController::class, 'index'])->name('sync');
        Route::post('/sync-escolas', [GoogleWorkspaceController::class, 'syncEscolas'])->name('sync.escolas');
        Route::post('/sync-turmas', [GoogleWorkspaceController::class, 'syncTurmas'])->name('sync.turmas');
        Route::post('/sync-alunos', [GoogleWorkspaceController::class, 'syncAlunos'])->name('sync.alunos');
        Route::post('/sync-completa', [GoogleWorkspaceController::class, 'syncCompleta'])->name('sync.completa');
        
        // Rotas alternativas para escolas, turmas e alunos
        Route::get('/escolas', [EscolaController::class, 'index'])->name('escolas.index');
        Route::get('/turmas', [TurmaController::class, 'index'])->name('turmas.index');
        Route::get('/alunos', [AlunoController::class, 'index'])->name('alunos.index');
    });

    // Rota alternativa para sync
    Route::get('/google-workspace-sync', [GoogleWorkspaceController::class, 'index'])->name('google-workspace.sync');

    // ================== ROTAS DE API/BUSCA ==================
    Route::prefix('api')->group(function () {
        Route::get('/patrimonios/buscar', [PatrimonioController::class, 'buscar'])
            ->name('api.patrimonios.buscar');
        
        Route::get('/chamados/patrimonio/{numero}', [ChamadoController::class, 'buscarPatrimonio'])
            ->name('api.chamados.buscar-patrimonio');
    });
});

// ================== ROTA DE FALLBACK ==================
Route::fallback(function () {
    return redirect()->route('admin.login');
});

// Rotas para Alunos
Route::resource('alunos', AlunoController::class);

// Rotas adicionais para API
Route::get('/api/alunos/por-turma', [AlunoController::class, 'apiPorTurma'])
    ->name('alunos.api.por-turma');

Route::get('/alunos/exportar', [AlunoController::class, 'exportar'])
    ->name('alunos.exportar');

Route::post('/alunos/importar', [AlunoController::class, 'importar'])
    ->name('alunos.importar');

