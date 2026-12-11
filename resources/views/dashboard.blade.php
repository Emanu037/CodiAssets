@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Título -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">CodiAssets</h1>
            <p class="text-muted mb-0">Início</p>
        </div>
    </div>

    <!-- Linha de Cards Superiores -->
    <div class="row mb-4">
        <!-- Card: Patrimônios -->
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Patrimônios</h6>
                    <div class="row">
                        <div class="col-6">
                            @php
                                $totalNotebooks = DB::table('patrimonios')->where('tipo', 'notebook')->count();
                                $totalOutros = DB::table('patrimonios')->where('tipo', 'outros_equipamentos')->count();
                            @endphp
                            <div class="mb-3">
                                <small class="text-muted d-block">Notebook</small>
                                <h3 class="fw-bold mb-0">{{ $totalNotebooks }}</h3>
                            </div>
                            <div>
                                <small class="text-muted d-block">Outros</small>
                                <h3 class="fw-bold mb-0">{{ $totalOutros }}</h3>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <div class="mb-4">
                                @php
                                    $totalPatrimonios = DB::table('patrimonios')->count();
                                @endphp
                                <small class="text-muted d-block">Total</small>
                                <h1 class="fw-bold mb-0">{{ $totalPatrimonios }}</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Status dos Patrimônios -->
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Status dos Patrimônios</h6>
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <span class="badge bg-success" style="width: 20px; height: 20px;"></span>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted">Ativos</small>
                        </div>
                        <div>
                            @php
                                $ativos = DB::table('patrimonios')->where('status', 'ATIVO')->count();
                            @endphp
                            <strong>{{ $ativos }}</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-3">
                            <span class="badge bg-warning" style="width: 20px; height: 20px;"></span>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted">Manutenção</small>
                        </div>
                        <div>
                            @php
                                $manutencao = DB::table('patrimonios')->where('status', 'MANUTENCAO')->count();
                            @endphp
                            <strong>{{ $manutencao }}</strong>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <span class="badge bg-danger" style="width: 20px; height: 20px;"></span>
                        </div>
                        <div class="flex-grow-1">
                            <small class="text-muted">Inativos</small>
                        </div>
                        <div>
                            @php
                                $inativos = DB::table('patrimonios')->where('status', 'INATIVO')->count();
                            @endphp
                            <strong>{{ $inativos }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card: Chamados -->
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Chamados</h6>
                    @php
                        $totalChamados = DB::table('chamados')->count();
                        $resolvidos = DB::table('chamados')->where('status', 'RESOLVIDO')->count();
                        $emAndamento = DB::table('chamados')->where('status', 'EM_ANDAMENTO')->count();
                        $abertos = DB::table('chamados')->where('status', 'ABERTO')->count();
                    @endphp
                    <div class="mb-4">
                        <h1 class="fw-bold text-center mb-1">{{ $totalChamados }}</h1>
                        <small class="text-muted d-block text-center">Total</small>
                    </div>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="mb-2">
                                <h4 class="fw-bold mb-0">{{ $resolvidos }}</h4>
                                <small class="text-muted d-block">Resolvidos</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-2">
                                <h4 class="fw-bold mb-0">{{ $emAndamento }}</h4>
                                <small class="text-muted d-block">Em Andamento</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-2">
                                <h4 class="fw-bold mb-0">{{ $abertos }}</h4>
                                <small class="text-muted d-block">Abertos</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="small text-muted text-center">
                        Última atualização: {{ now()->format('d/m/Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Linha de Tabelas Inferiores -->
    <div class="row">
        <!-- Tabela: Últimos Chamados -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Últimos Chamados</h6>
                    <div class="table-responsive">
                        @php
                            $ultimosChamados = DB::table('chamados as c')
                                ->select('c.id', 'c.titulo', 'c.status', 'p.nome as proprietario')
                                ->leftJoin('proprietarios as p', 'c.proprietario_id', '=', 'p.id')
                                ->orderBy('c.created_at', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th class="border-0"><small class="text-muted">Proprietário</small></th>
                                    <th class="border-0"><small class="text-muted">Tipo</small></th>
                                    <th class="border-0"><small class="text-muted">Status</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ultimosChamados as $chamado)
                                    <tr>
                                        <td class="border-0">
                                            <small>{{ $chamado->proprietario ?? 'Não informado' }}</small>
                                        </td>
                                        <td class="border-0">
                                            <small>Chamado</small>
                                        </td>
                                        <td class="border-0">
                                            <span class="badge bg-{{ $chamado->status == 'RESOLVIDO' ? 'success' : ($chamado->status == 'EM_ANDAMENTO' ? 'warning' : 'danger') }}">
                                                {{ $chamado->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="border-0 text-center text-muted py-3">
                                            <small>Nenhum chamado encontrado</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela: Últimos Patrimônios -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="card-title text-muted mb-3">Últimos Patrimônios</h6>
                    <div class="table-responsive">
                        @php
                            $ultimosPatrimonios = DB::table('patrimonios as pat')
                                ->select('pat.numero', 'pat.marca_modelo', 'pat.tipo', 'pat.status', 'prop.nome as proprietario')
                                ->leftJoin('proprietarios as prop', 'pat.proprietario_atual_id', '=', 'prop.id')
                                ->orderBy('pat.created_at', 'desc')
                                ->limit(5)
                                ->get();
                        @endphp
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th class="border-0"><small class="text-muted">Proprietário</small></th>
                                    <th class="border-0"><small class="text-muted">Tipo</small></th>
                                    <th class="border-0"><small class="text-muted">Status</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ultimosPatrimonios as $patrimonio)
                                    <tr>
                                        <td class="border-0">
                                            <small>{{ $patrimonio->proprietario ?? 'Não atribuído' }}</small>
                                        </td>
                                        <td class="border-0">
                                            <small>{{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Equipamento' }}</small>
                                        </td>
                                        <td class="border-0">
                                            <span class="badge bg-{{ $patrimonio->status == 'ATIVO' ? 'success' : ($patrimonio->status == 'MANUTENCAO' ? 'warning' : 'danger') }}">
                                                {{ $patrimonio->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="border-0 text-center text-muted py-3">
                                            <small>Nenhum patrimônio encontrado</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }
    
    .card {
        border-radius: 8px;
    }
    
    .card-body {
        padding: 1.25rem;
    }
    
    .table th, .table td {
        border: none;
        padding: 0.5rem;
    }
    
    .table tbody tr {
        border-bottom: 1px solid #dee2e6;
    }
    
    .table tbody tr:last-child {
        border-bottom: none;
    }
    
    h1 {
        color: #333;
        font-size: 2rem;
    }
    
    h3, h4, h6 {
        color: #333;
    }
    
    .text-muted {
        color: #6c757d !important;
    }
    
    .badge {
        font-size: 0.75em;
        font-weight: 500;
        padding: 0.25em 0.6em;
    }
    
    .badge.bg-success {
        background-color: #28a745 !important;
    }
    
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #000;
    }
    
    .badge.bg-danger {
        background-color: #dc3545 !important;
    }
    
    hr {
        opacity: 0.2;
        margin: 1rem 0;
    }
    
    @media (max-width: 768px) {
        .card-body {
            padding: 1rem;
        }
        
        h1 {
            font-size: 1.5rem;
        }
        
        h3 {
            font-size: 1.25rem;
        }
        
        .table-sm th, .table-sm td {
            padding: 0.25rem;
        }
    }
</style>
@endsection