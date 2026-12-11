@extends('layouts.app')

@section('title', 'CodiAssets - Detalhes do Patrimônio')

@section('content')
<style>
    :root {
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;
        --accent-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --success-color: #10b981;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--gray-600);
        border: 1px solid var(--gray-200);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--gray-800);
    }
    
    .page-subtitle {
        color: var(--gray-500);
        font-size: 1rem;
    }
    
    .card-main {
        border: none;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    
    .card-main:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-custom {
        background-color: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        padding: 1.25rem 1.5rem;
        color: var(--gray-800);
    }
    
    .info-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid var(--gray-100);
    }
    
    .info-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--gray-200);
    }
    
    .info-label {
        font-weight: 500;
        color: var(--gray-600);
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }
    
    .info-value {
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
        font-size: 1rem;
    }
    
    .badge-custom {
        padding: 0.4em 0.7em;
        font-size: 0.75em;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .equipment-avatar {
        width: 140px;
        height: 140px;
        background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .equipment-icon {
        font-size: 4rem;
        color: var(--gray-600);
        opacity: 0.9;
    }
    
    .equipment-icon-notebook {
        font-size: 3.5rem;
        color: var(--gray-600);
        opacity: 0.9;
    }
    
    .equipment-icon-other {
        font-size: 3.8rem;
        color: var(--gray-600);
        opacity: 0.9;
    }
    
    .btn-outline-primary-custom {
        border: 1px solid var(--gray-600);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--gray-700);
        background-color: transparent;
    }
    
    .btn-outline-primary-custom:hover {
        background-color: var(--gray-700);
        color: white;
        transform: translateY(-1px);
        border-color: var(--gray-700);
    }
    
    .btn-outline-secondary-custom {
        border: 1px solid var(--gray-400);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--gray-600);
        background-color: transparent;
    }
    
    .btn-outline-secondary-custom:hover {
        background-color: var(--gray-600);
        color: white;
        transform: translateY(-1px);
        border-color: var(--gray-600);
    }
    
    .table-custom {
        margin-bottom: 0;
        border-color: var(--gray-200);
    }
    
    .table-custom thead th {
        background-color: var(--gray-50);
        color: var(--gray-800);
        border: none;
        padding: 1rem 0.75rem;
        font-weight: 500;
        border-bottom: 1px solid var(--gray-300);
    }
    
    .table-custom tbody tr {
        transition: all 0.2s;
    }
    
    .table-custom tbody tr:hover {
        background-color: rgba(75, 85, 99, 0.04);
    }
    
    .table-custom tbody td {
        padding: 0.85rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid var(--gray-100);
    }
    
    .btn[aria-expanded="true"] .bi-chevron-down {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }
    
    .btn[aria-expanded="true"] .expand-text {
        display: none;
    }
    
    .btn[aria-expanded="true"]::after {
        content: "Recolher";
    }
    
    .equipment-name {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }
    
    .equipment-type {
        font-size: 1rem;
        color: var(--gray-500);
        margin-bottom: 1rem;
        font-weight: 500;
    }
    
    .equipment-details {
        background: var(--gray-50);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        border: 1px solid var(--gray-200);
    }
    
    .equipment-detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        color: var(--gray-700);
    }
    
    .equipment-detail-item:last-child {
        margin-bottom: 0;
    }
    
    .equipment-detail-icon {
        width: 20px;
        margin-right: 0.5rem;
        color: var(--gray-600);
    }
    
    .stats-card {
        background: var(--gray-50);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
        border: 1px solid var(--gray-200);
    }
    
    .stats-title {
        font-size: 0.9rem;
        color: var(--gray-500);
        margin-bottom: 0.5rem;
        text-align: center;
    }
    
    .stats-value {
        font-size: 1.5rem;
        font-weight: 600;
        text-align: center;
        margin-bottom: 0;
        color: var(--gray-800);
    }
    
    .stats-subtitle {
        font-size: 0.8rem;
        color: var(--gray-500);
        text-align: center;
    }
    
    .alert-info {
        background-color: #dbeafe;
        border-color: #bfdbfe;
        color: #1e40af;
    }
    
    .alert-info .bi-info-circle {
        color: #3b82f6;
    }
    
    .table-warning {
        background-color: #fef3c7;
    }
    
    .bg-info {
        background-color: var(--gray-500) !important;
    }
    
    .bg-secondary {
        background-color: var(--gray-400) !important;
    }
    
    .bg-primary {
        background-color: var(--gray-600) !important;
    }
    
    .bg-warning {
        background-color: var(--warning-color) !important;
    }
    
    .bg-success {
        background-color: var(--success-color) !important;
    }
    
    .bg-danger {
        background-color: var(--danger-color) !important;
    }
    
    .text-primary {
        color: var(--gray-700) !important;
    }
    
    .text-info {
        color: var(--gray-600) !important;
    }
    
    .text-warning {
        color: var(--warning-color) !important;
    }
    
    .text-success {
        color: var(--success-color) !important;
    }
    
    .text-danger {
        color: var(--danger-color) !important;
    }
    
    .text-dark {
        color: var(--gray-900) !important;
    }
    
    .btn-info {
        background-color: var(--gray-500);
        border-color: var(--gray-500);
    }
    
    .btn-info:hover {
        background-color: var(--gray-600);
        border-color: var(--gray-600);
    }
    
    .btn-warning {
        background-color: var(--warning-color);
        border-color: var(--warning-color);
        color: #000;
    }
    
    .btn-warning:hover {
        background-color: #e69e0c;
        border-color: #e69e0c;
    }
    
    .btn-success {
        background-color: var(--success-color);
        border-color: var(--success-color);
    }
    
    .btn-success:hover {
        background-color: #0da271;
        border-color: #0da271;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .info-section {
            padding: 1rem;
        }
        
        .btn-outline-primary-custom, .btn-outline-secondary-custom {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .equipment-avatar {
            width: 120px;
            height: 120px;
        }
        
        .equipment-icon {
            font-size: 3.5rem;
        }
        
        .equipment-icon-notebook {
            font-size: 3rem;
        }
        
        .equipment-icon-other {
            font-size: 3.3rem;
        }
        
        .equipment-name {
            font-size: 1.2rem;
        }
    }
    
    @media (max-width: 576px) {
        .equipment-avatar {
            width: 100px;
            height: 100px;
        }
        
        .equipment-icon {
            font-size: 3rem;
        }
        
        .equipment-icon-notebook {
            font-size: 2.5rem;
        }
        
        .equipment-icon-other {
            font-size: 2.8rem;
        }
    }

    .btn-outline-success-custom {
        border: 1px solid var(--success-color);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--success-color);
        background-color: transparent;
    }

    .btn-outline-success-custom:hover {
        background-color: var(--success-color);
        color: white;
        transform: translateY(-1px);
        border-color: var(--success-color);
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="page-title">
                    <i class="bi bi-info-circle me-2"></i>
                    Detalhes do Patrimônio
                </h1>
                <p class="page-subtitle mb-0">
                    Informações completas do patrimônio #{{ $patrimonio->numero }}
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('patrimonios.index', ['tipo' => $patrimonio->tipo]) }}" 
                class="btn btn-outline-secondary-custom me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar para Lista
                </a>
                
                <a href="{{ route('patrimonios.termo-permissao', $patrimonio->numero) }}" 
                class="btn btn-outline-success-custom" target="_blank">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Gerar Termo de Permissão
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Coluna Principal -->
        <div class="col-md-8">
            <!-- Card Principal -->
            <div class="card card-main mb-4">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0 fw-medium">
                        <i class="bi bi-pc-display me-2"></i>
                        Informações do {{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Equipamento' }}
                    </h5>
                </div>
                
                <div class="card-body">
                    <!-- Informações Básicas -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-card-text me-2"></i>
                            Dados Básicos
                        </h6>
                        
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="info-label">Número do Patrimônio</div>
                                <div class="info-value">{{ $patrimonio->numero }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Tipo</div>
                                <div class="info-value">
                                    <span class="badge badge-custom bg-primary">
                                        {{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Outro Equipamento' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="info-label">Marca/Modelo</div>
                                <div class="info-value">{{ $patrimonio->marca_modelo }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    @if($patrimonio->status_real == 'ATIVO')
                                        <span class="badge badge-custom bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Ativo
                                        </span>
                                    @elseif($patrimonio->status_real == 'INATIVO')
                                        <span class="badge badge-custom bg-danger">
                                            <i class="bi bi-x-circle me-1"></i> Inativo
                                        </span>
                                    @else
                                        <span class="badge badge-custom bg-warning text-dark">
                                            <i class="bi bi-tools me-1"></i> 
                                            @if($patrimonio->esta_em_manutencao_automatica)
                                                Manutenção (Automática)
                                            @else
                                                Manutenção
                                            @endif
                                        </span>
                                    @endif
                                    
                                    @if($patrimonio->esta_em_manutencao_automatica && $patrimonio->status != 'MANUTENCAO')
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-info-circle"></i> Status automático por chamados ativos
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if($patrimonio->tipo == 'notebook')
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-label">Service Tag</div>
                                    <div class="info-value">{{ $patrimonio->service_tag ?? 'Não informado' }}</div>
                                </div>
                            </div>
                        @else
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-label">Categoria</div>
                                    <div class="info-value">
                                        <span class="badge badge-custom bg-secondary">
                                            {{ $patrimonio->categoria_display ?? $patrimonio->categoria }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Informações de Proprietário -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-person-badge me-2"></i>
                            Informações de Proprietário
                        </h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="info-label">Proprietário Atual</div>
                                <div class="info-value">
                                    @if($patrimonio->proprietarioAtual)
                                        {{ $patrimonio->proprietarioAtual->nome }}
                                    @else
                                        <span class="text-muted">Não atribuído</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Tipo de Proprietário</div>
                                <div class="info-value">
                                    @if($patrimonio->proprietarioAtual)
                                        <span class="badge badge-custom bg-info">
                                            {{ $patrimonio->proprietarioAtual->tipo == 'professor' ? 'Professor' : 'Estabelecimento' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informações do Sistema -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-gear me-2"></i>
                            Informações do Sistema
                        </h6>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="info-label">Data de Cadastro</div>
                                <div class="info-value">
                                    <i class="bi bi-calendar-plus me-1 text-muted"></i>
                                    {{ $patrimonio->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Última Atualização</div>
                                <div class="info-value">
                                    <i class="bi bi-arrow-clockwise me-1 text-muted"></i>
                                    {{ $patrimonio->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Chamados Ativos do Patrimônio -->
            <div class="card card-main mb-4">
                <div class="card-header card-header-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-headset me-2"></i>
                            Chamados Ativos do Patrimônio
                            <span class="badge badge-custom bg-warning ms-2">{{ $chamadosAtuais->count() }}</span>
                        </h5>
                        <div>
                            
                            @if($chamadosAtuais->count() > 0)
                            <button class="btn btn-sm btn-outline-secondary" 
                                    type="button" 
                                    data-bs-toggle="collapse" 
                                    data-bs-target="#chamadosAtuais"
                                    aria-expanded="false" 
                                    aria-controls="chamadosAtuais">
                                <i class="bi bi-chevron-down"></i>
                                <span class="expand-text">Expandir</span>
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="collapse {{ $chamadosAtuais->count() > 0 && $chamadosAtuais->count() <= 5 ? 'show' : '' }}" id="chamadosAtuais">
                    <div class="card-body">
                        @if($chamadosAtuais->count() > 0)
                            @if($patrimonio->hasChamadosAtivos())
                                <div class="alert alert-info d-flex align-items-center">
                                    <i class="bi bi-info-circle me-2"></i>
                                    <small>
                                        Este patrimônio está com status automático de <strong>Manutenção</strong> 
                                        devido aos chamados ativos abaixo.
                                    </small>
                                </div>
                            @endif
                            
                            <div class="table-responsive">
                                <table class="table table-custom">
                                    <thead>
                                        <tr>
                                            <th width="8%">ID</th>
                                            <th width="25%">Título</th>
                                            <th width="15%">Status</th>
                                            <th width="15%">Data Abertura</th>
                                            <th width="15%">Tempo Aberto</th>
                                            <th width="12%">Proprietário</th>
                                            <th width="10%">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chamadosAtuais->unique('id') as $chamado)
                                            <tr class="{{ $chamado->esta_ativo ? 'table-warning' : '' }}">
                                                <td>
                                                    <strong>#{{ $chamado->id }}</strong>
                                                </td>
                                                <td>
                                                    <span title="{{ $chamado->titulo }}">
                                                        {{ Str::limit($chamado->titulo, 40) }}
                                                    </span>
                                                    @if($chamado->esta_ativo)
                                                        <br>
                                                        <small class="text-muted">{{ Str::limit($chamado->descricao, 50) }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge badge-custom bg-{{ $chamado->cor_status }}">
                                                        <i class="bi bi-{{ $chamado->icone_status }} me-1"></i>
                                                        {{ $chamado->status_display }}
                                                    </span>
                                                    @if($chamado->prioridade == 'alta')
                                                        <br>
                                                        <small class="text-danger">
                                                            <i class="bi bi-exclamation-triangle"></i> Prioritário
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $chamado->data_abertura->format('d/m/Y H:i') }}
                                                    </small>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $chamado->tempo_aberto_detalhado }}
                                                    </small>
                                                    @if($chamado->esta_atrasado)
                                                        <br>
                                                        <small class="text-danger">
                                                            <i class="bi bi-clock"></i> Atrasado
                                                        </small>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($chamado->proprietario)
                                                        <small class="text-muted">
                                                            {{ Str::limit($chamado->proprietario->nome, 20) }}
                                                        </small>
                                                    @else
                                                        <span class="text-muted">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <a href="{{ route('chamados.show', $chamado->id) }}" 
                                                        class="btn btn-sm btn-info" title="Visualizar">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('chamados.edit', $chamado->id) }}" 
                                                        class="btn btn-sm btn-warning" title="Editar">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        @if($chamado->esta_ativo)
                                                            <form action="{{ route('chamados.fechar', $chamado->id) }}" 
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="btn btn-sm btn-success" 
                                                                        onclick="return confirm('Fechar este chamado?')"
                                                                        title="Fechar Chamado">
                                                                    <i class="bi bi-check-circle"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-headset display-4 text-muted"></i>
                                <p class="text-muted mt-3">Nenhum chamado ativo para este patrimônio.</p>
                                <a href="{{ route('chamados.create') }}?patrimonio={{ $patrimonio->numero }}" 
                                class="btn btn-outline-primary-custom">
                                    <i class="bi bi-plus-circle me-1"></i> Abrir Primeiro Chamado
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Histórico de Proprietários -->
<div class="card card-main">
    <div class="card-header card-header-custom">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-person-lines-fill me-2"></i>
                Histórico de Proprietários
                @php
                    // Agrupa proprietários únicos por proprietario_id e data_inicio
                    $historicoUnico = $patrimonio->patrimonioProprietarios
                        ->sortByDesc('data_inicio')
                        ->unique(function ($item) {
                            return $item->proprietario_id . '-' . $item->data_inicio->format('Y-m-d');
                        });
                @endphp
                <span class="badge badge-custom bg-secondary ms-2">{{ $historicoUnico->count() }}</span>
            </h5>
            @if($historicoUnico->count() > 0)
            <button class="btn btn-sm btn-outline-secondary" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#historicoProprietarios"
                    aria-expanded="false" 
                    aria-controls="historicoProprietarios">
                <i class="bi bi-chevron-down"></i>
                <span class="expand-text">Expandir</span>
            </button>
            @endif
        </div>
    </div>
    <div class="collapse {{ $historicoUnico->count() > 0 && $historicoUnico->count() <= 3 ? 'show' : '' }}" id="historicoProprietarios">
        <div class="card-body">
            @if($historicoUnico->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Data Início</th>
                                <th>Data Fim</th>
                                <th>Proprietário</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Duração</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historicoUnico as $historico)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">
                                            {{ $historico->data_inicio->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($historico->data_fim)
                                            <span class="text-muted">
                                                {{ $historico->data_fim->format('d/m/Y') }}
                                            </span>
                                        @else
                                            <span class="badge badge-custom bg-success">Atual</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-circle me-2 text-primary"></i>
                                            <div>
                                                <strong>{{ $historico->proprietario->nome }}</strong>
                                                @if($historico->proprietario->matricula)
                                                    <br>
                                                    <small class="text-muted">
                                                        Matrícula: {{ $historico->proprietario->matricula }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge-custom bg-{{ $historico->proprietario->tipo == 'professor' ? 'info' : 'secondary' }}">
                                            {{ $historico->proprietario->tipo == 'professor' ? 'Professor' : 'Estabelecimento' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-custom bg-{{ $historico->data_fim ? 'secondary' : 'success' }}">
                                            {{ $historico->data_fim ? 'Histórico' : 'Vínculo Atual' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $dataFim = $historico->data_fim ? $historico->data_fim : now();
                                            $diferenca = $historico->data_inicio->diff($dataFim);
                                            $anos = $diferenca->y;
                                            $meses = $diferenca->m;
                                            $dias = $diferenca->d;
                                            
                                            if ($anos > 0) {
                                                $duracao = $anos . ' ano' . ($anos > 1 ? 's' : '');
                                                if ($meses > 0) {
                                                    $duracao .= ' e ' . $meses . ' mes' . ($meses > 1 ? 'es' : '');
                                                }
                                            } elseif ($meses > 0) {
                                                $duracao = $meses . ' mes' . ($meses > 1 ? 'es' : '');
                                                if ($dias > 0) {
                                                    $duracao .= ' e ' . $dias . ' dia' . ($dias > 1 ? 's' : '');
                                                }
                                            } else {
                                                $duracao = $dias . ' dia' . ($dias > 1 ? 's' : '');
                                            }
                                        @endphp
                                        <small class="text-muted">{{ $duracao }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="text-muted mt-3">Nenhum histórico de proprietário encontrado.</p>
                </div>
            @endif
        </div>
    </div>
</div>
        </div>
        
        <!-- Coluna Lateral -->
        <div class="col-md-4">
            <!-- Perfil do Patrimônio -->
            <div class="card card-main mb-4">
                <div class="card-body text-center">
                    <div class="equipment-avatar">
                        @if($patrimonio->tipo == 'notebook')
                            <i class="bi bi-laptop equipment-icon-notebook"></i>
                        @else
                            <i class="bi bi-hdd equipment-icon-other"></i>  
                        @endif
                    </div>
                    
                    <div class="equipment-name">Patrimônio #{{ $patrimonio->numero }}</div>
                    <div class="equipment-type">
                        {{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Equipamento' }}
                    </div>
                    
                    @if($patrimonio->tipo == 'outros_equipamentos')
                        <p class="mb-3">
                            <span class="badge badge-custom bg-secondary">
                                {{ $patrimonio->categoria_display ?? $patrimonio->categoria }}
                            </span>
                        </p>
                    @endif
                    
                    <!-- Status -->
                    <div class="mb-3">
                        @if($patrimonio->status_real == 'ATIVO')
                            <span class="badge badge-custom bg-success">
                                <i class="bi bi-check-circle me-1"></i> Ativo
                            </span>
                        @elseif($patrimonio->status_real == 'INATIVO')
                            <span class="badge badge-custom bg-danger">
                                <i class="bi bi-x-circle me-1"></i> Inativo
                            </span>
                        @else
                            <span class="badge badge-custom bg-warning text-dark">
                                <i class="bi bi-tools me-1"></i> 
                                @if($patrimonio->esta_em_manutencao_automatica)
                                    Manutenção (Automática)
                                @else
                                    Manutenção
                                @endif
                            </span>
                        @endif
                    </div>
                    
                    <!-- Detalhes Adicionais -->
                    <div class="equipment-details">
                        <div class="equipment-detail-item">
                            <i class="bi bi-tag equipment-detail-icon"></i>
                            <span>Número: {{ $patrimonio->numero }}</span>
                        </div>
                        <div class="equipment-detail-item">
                            <i class="bi bi-briefcase equipment-detail-icon"></i>
                            <span>Marca/Modelo: {{ $patrimonio->marca_modelo }}</span>
                        </div>
                        @if($patrimonio->tipo == 'notebook')
                            <div class="equipment-detail-item">
                                <i class="bi bi-upc-scan equipment-detail-icon"></i>
                                <span>Service Tag: {{ $patrimonio->service_tag ?? 'Não informado' }}</span>
                            </div>
                        @endif
                        <div class="equipment-detail-item">
                            <i class="bi bi-person equipment-detail-icon"></i>
                            <span>
                                Proprietário: 
                                @if($patrimonio->proprietarioAtual)
                                    {{ $patrimonio->proprietarioAtual->nome }}
                                @else
                                    Não atribuído
                                @endif
                            </span>
                        </div>
                        <div class="equipment-detail-item">
                            <i class="bi bi-calendar-check equipment-detail-icon"></i>
                            <span>Cadastro: {{ $patrimonio->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar comportamento dos collapses
        const collapses = [
            'chamadosAtuais',
            'historicoProprietarios'
        ];
        
        collapses.forEach(collapseId => {
            const collapse = document.getElementById(collapseId);
            if (collapse) {
                collapse.addEventListener('show.bs.collapse', function () {
                    const button = document.querySelector(`[data-bs-target="#${collapseId}"]`);
                    if (button) {
                        button.querySelector('.expand-text').textContent = 'Recolher';
                    }
                });
                
                collapse.addEventListener('hide.bs.collapse', function () {
                    const button = document.querySelector(`[data-bs-target="#${collapseId}"]`);
                    if (button) {
                        button.querySelector('.expand-text').textContent = 'Expandir';
                    }
                });
            }
        });
    });
</script>
@endsection