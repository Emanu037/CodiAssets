@extends('layouts.app')

@section('title', 'CodiAssets - Detalhes do Chamado')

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
        --accent-color: #f59e0b;
        --warning-color: #f39c12;
        --danger-color: #e74c3c;
        --success-color: #10b981;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--gray-600);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: var(--gray-800);
        font-size: 1.5rem;
    }
    
    .page-subtitle {
        color: var(--gray-500);
        font-size: 0.9rem;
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
    
    .chamado-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--gray-100), var(--gray-200));
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .chamado-icon {
        font-size: 2.5rem;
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
    
    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: var(--gray-50);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid var(--gray-100);
    }
    
    .detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: var(--gray-200);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: var(--gray-700);
        font-size: 1.1rem;
    }
    
    .detail-content {
        flex: 1;
    }
    
    .detail-label {
        font-size: 0.8rem;
        color: var(--gray-500);
        margin-bottom: 0.25rem;
    }
    
    .detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 0;
    }
    
    .descricao-box {
        background: var(--gray-50);
        border-radius: 8px;
        padding: 1.5rem;
        border-left: 4px solid var(--gray-500);
        border: 1px solid var(--gray-200);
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

    .btn-danger {
        background-color: var(--danger-color);
        border-color: var(--danger-color);
        color: white;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-danger:hover {
        background-color: #c82333;
        border-color: #bd2130;
        color: white;
        transform: translateY(-1px);
    }
    
    .text-primary {
        color: var(--gray-700) !important;
    }
    
    .text-info {
        color: var(--gray-600) !important;
    }
    
    .text-warning {
        color: var(--accent-color) !important;
    }
    
    .text-success {
        color: var(--success-color) !important;
    }
    
    .badge.bg-success {
        background-color: var(--success-color) !important;
    }
    
    .badge.bg-danger {
        background-color: var(--danger-color) !important;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .info-section {
            padding: 1rem;
        }
        
        .chamado-avatar {
            width: 80px;
            height: 80px;
        }
        
        .chamado-icon {
            font-size: 2rem;
        }
        
        .detail-item {
            flex-direction: column;
            text-align: center;
        }
        
        .detail-icon {
            margin-right: 0;
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="page-title">
                    <i class="bi bi-headset me-2"></i>
                    Detalhes do Chamado
                </h1>
                <p class="page-subtitle mb-0">
                    Informações completas do chamado #{{ $chamado->id }}
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="{{ route('chamados.index') }}" 
                   class="btn btn-outline-secondary-custom me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar para Lista
                </a>
                
                <!-- Botão para Gerar PDF -->
                <a href="{{ route('chamados.pdf', $chamado->id) }}" 
                   class="btn btn-danger me-2" 
                   target="_blank">
                    <i class="bi bi-file-pdf me-1"></i> Gerar PDF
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
                        <i class="bi bi-info-circle me-2"></i>
                        Informações do Chamado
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
                                <div class="info-label">Número do Chamado</div>
                                <div class="info-value">#{{ $chamado->id }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Status</div>
                                <div class="info-value">
                                    @if($chamado->status == 'ABERTO')
                                        <span class="badge badge-custom" style="background-color: var(--gray-600);">
                                            <i class="bi bi-clock me-1"></i> Aberto
                                        </span>
                                    @elseif($chamado->status == 'EM_ANDAMENTO')
                                        <span class="badge badge-custom" style="background-color: var(--accent-color); color: #000;">
                                            <i class="bi bi-gear me-1"></i> Em Andamento
                                        </span>
                                    @elseif($chamado->status == 'AGUARDANDO_RETORNO')
                                        <span class="badge badge-custom" style="background-color: var(--gray-500);">
                                            <i class="bi bi-hourglass me-1"></i> Aguardando Retorno
                                        </span>
                                    @else
                                        <span class="badge badge-custom bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Resolvido
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="info-label">Título do Chamado</div>
                                <div class="info-value">{{ $chamado->titulo }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Descrição -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Descrição Detalhada
                        </h6>
                        <div class="descricao-box">
                            <p class="mb-0">{{ $chamado->descricao }}</p>
                        </div>
                    </div>

                    <!-- Patrimônio e Proprietário -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-link me-2"></i>
                            Relacionamentos
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Proprietário</div>
                                        <div class="detail-value">
                                            @if($chamado->proprietario)
                                                {{ $chamado->proprietario->nome }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- NOVO CAMPO: TELEFONE -->
                            <div class="col-md-6">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Telefone para Contato</div>
                                        <div class="detail-value">
                                            @if($chamado->telefone)
                                                <span class="text-primary">{{ $chamado->telefone }}</span>
                                            <br>
                                                @if($chamado->proprietario && $chamado->proprietario->telefone)
                                                    <small class="text-muted">
                                                        @if($chamado->telefone === $chamado->proprietario->telefone)
                                                            <i class="bi bi-check-circle text-success"></i> Igual ao proprietário
                                                        @else
                                                            <i class="bi bi-info-circle text-warning"></i> Diferente do proprietário
                                                        @endif
                                                    </small>
                                                @endif
                                            @else
                                                <span class="text-muted">Não informado</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Datas e Tempos -->
                    <div class="info-section">
                        <h6 class="info-section-title">
                            <i class="bi bi-calendar-event me-2"></i>
                            Linha do Tempo
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-calendar-plus"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Data de Abertura</div>
                                        <div class="detail-value">
                                            {{ \Carbon\Carbon::parse($chamado->data_abertura)->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-calendar-check"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Data de Fechamento</div>
                                        <div class="detail-value">
                                            @if($chamado->data_fechamento)
                                                {{ \Carbon\Carbon::parse($chamado->data_fechamento)->format('d/m/Y H:i') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-clock-history"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Última Atualização</div>
                                        <div class="detail-value">
                                            {{ $chamado->updated_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="detail-item">
                                    <div class="detail-icon">
                                        <i class="bi bi-calendar"></i>
                                    </div>
                                    <div class="detail-content">
                                        <div class="detail-label">Data de Criação</div>
                                        <div class="detail-value">
                                            {{ $chamado->created_at->format('d/m/Y H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informações do Patrimônio -->
            <div class="card card-main">
                <div class="card-header card-header-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-laptop me-2"></i>
                            Informações do Patrimônio
                        </h5>
                        <button class="btn btn-sm btn-outline-secondary" 
                                type="button" 
                                data-bs-toggle="collapse" 
                                data-bs-target="#infoPatrimonio"
                                aria-expanded="false" 
                                aria-controls="infoPatrimonio">
                            <i class="bi bi-chevron-down"></i>
                            <span class="expand-text">Expandir</span>
                        </button>
                    </div>
                </div>
                <div class="collapse {{ $chamado->status !== 'RESOLVIDO' ? 'show' : '' }}" id="infoPatrimonio">
                    <div class="card-body">
                        @if($patrimonio)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="bi bi-tag"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Número do Patrimônio</div>
                                            <div class="detail-value">{{ $patrimonio->numero }}</div>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="bi bi-pc-display"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Tipo</div>
                                            <div class="detail-value">
                                                <span class="badge badge-custom" style="background-color: var(--gray-600);">
                                                    {{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Outro Equipamento' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="bi bi-briefcase"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Marca/Modelo</div>
                                            <div class="detail-value">{{ $patrimonio->marca_modelo }}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="detail-item">
                                        <div class="detail-icon">
                                            <i class="bi bi-circle-fill"></i>
                                        </div>
                                        <div class="detail-content">
                                            <div class="detail-label">Status do Patrimônio</div>
                                            <div class="detail-value">
                                                @if($patrimonio->status == 'ATIVO')
                                                    <span class="badge badge-custom bg-success">
                                                        <i class="bi bi-check-circle me-1"></i> Ativo
                                                    </span>
                                                @elseif($patrimonio->status == 'INATIVO')
                                                    <span class="badge badge-custom bg-danger">
                                                        <i class="bi bi-x-circle me-1"></i> Inativo
                                                    </span>
                                                @else
                                                    <span class="badge badge-custom" style="background-color: var(--accent-color); color: #000;">
                                                        <i class="bi bi-tools me-1"></i> Manutenção
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if($patrimonio->tipo == 'notebook')
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-upc-scan"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Service Tag</div>
                                                <div class="detail-value">{{ $patrimonio->service_tag ?? 'Não informado' }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-tags"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Categoria</div>
                                                <div class="detail-value">
                                                    <span class="badge badge-custom" style="background-color: var(--gray-500);">
                                                        {{ $patrimonio->categoria_display ?? $patrimonio->categoria }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Telefone do Proprietário do Patrimônio -->
                                    @if($patrimonio->proprietarioAtual && $patrimonio->proprietarioAtual->telefone)
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-telephone-forward"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Telefone do Proprietário</div>
                                                <div class="detail-value">
                                                    <span class="text-info">{{ $patrimonio->proprietarioAtual->telefone }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="bi bi-exclamation-triangle display-4 text-warning"></i>
                                <p class="text-muted mt-3">Patrimônio não encontrado ou foi removido.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Coluna Lateral -->
        <div class="col-md-4">
            <!-- Perfil do Chamado -->
            <div class="card card-main">
                <div class="card-body text-center">
                    <div class="chamado-avatar">
                        <i class="bi bi-headset chamado-icon"></i>
                    </div>
                    
                    <h4 class="mb-2">Chamado #{{ $chamado->id }}</h4>
                    <p class="text-muted mb-3">Sistema de Suporte</p>
                    
                    <!-- Status -->
                    <div class="mb-4">
                        @if($chamado->status == 'ABERTO')
                            <span class="badge badge-custom" style="background-color: var(--gray-600);">
                                <i class="bi bi-clock me-1"></i> Aberto
                            </span>
                        @elseif($chamado->status == 'EM_ANDAMENTO')
                            <span class="badge badge-custom" style="background-color: var(--accent-color); color: #000;">
                                <i class="bi bi-gear me-1"></i> Em Andamento
                            </span>
                        @elseif($chamado->status == 'AGUARDANDO_RETORNO')
                            <span class="badge badge-custom" style="background-color: var(--gray-500);">
                                <i class="bi bi-hourglass me-1"></i> Aguardando Retorno
                            </span>
                        @else
                            <span class="badge badge-custom bg-success">
                                <i class="bi bi-check-circle me-1"></i> Resolvido
                            </span>
                        @endif
                    </div>
                    
                    <!-- Informações de Contato -->
                    <div class="stats-card">
                        <div class="stats-title">Telefone para Contato</div>
                        <div class="stats-value text-primary">
                            @if($chamado->telefone)
                                <i class="bi bi-telephone me-1"></i>
                                {{ $chamado->telefone }}
                            @else
                                <span class="text-muted">Não informado</span>
                            @endif
                        </div>
                        <div class="stats-subtitle">
                            @if($chamado->proprietario && $chamado->telefone === $chamado->proprietario->telefone)
                                <i class="bi bi-check-circle text-success"></i> Igual ao proprietário
                            @elseif($chamado->telefone)
                                <i class="bi bi-info-circle text-warning"></i> Telefone específico
                            @endif
                        </div>
                    </div>
                    
                    <!-- Estatísticas -->
                    <div class="stats-card">
                        <div class="stats-title">Tempo Decorrido</div>
                        <div class="stats-value text-primary">
                            @php
                                $inicio = \Carbon\Carbon::parse($chamado->data_abertura);
                                $agora = now();
                                $diferenca = $inicio->diff($agora);
                                
                                if ($diferenca->days > 0) {
                                    $decorrido = $diferenca->days . ' dia' . ($diferenca->days > 1 ? 's' : '');
                                } elseif ($diferenca->h > 0) {
                                    $decorrido = $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
                                } else {
                                    $decorrido = $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
                                }
                            @endphp
                            {{ $decorrido }}
                        </div>
                        <div class="stats-subtitle">Desde a abertura</div>
                    </div>
                    
                    @if($chamado->data_fechamento)
                        <div class="stats-card">
                            <div class="stats-title">Tempo de Resolução</div>
                            <div class="stats-value text-success">
                                @php
                                    $inicio = \Carbon\Carbon::parse($chamado->data_abertura);
                                    $fim = \Carbon\Carbon::parse($chamado->data_fechamento);
                                    $diferenca = $inicio->diff($fim);
                                    
                                    if ($diferenca->days > 0) {
                                        $tempo = $diferenca->days . ' dia' . ($diferenca->days > 1 ? 's' : '');
                                        if ($diferenca->h > 0) {
                                            $tempo .= ' e ' . $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
                                        }
                                    } elseif ($diferenca->h > 0) {
                                        $tempo = $diferenca->h . ' hora' . ($diferenca->h > 1 ? 's' : '');
                                        if ($diferenca->i > 0) {
                                            $tempo .= ' e ' . $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
                                        }
                                    } else {
                                        $tempo = $diferenca->i . ' minuto' . ($diferenca->i > 1 ? 's' : '');
                                    }
                                @endphp
                                {{ $tempo }}
                            </div>
                            <div class="stats-subtitle">Total para resolução</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const infoPatrimonioCollapse = document.getElementById('infoPatrimonio');
        
        // Atualizar texto do botão quando expandir/recolher
        infoPatrimonioCollapse.addEventListener('show.bs.collapse', function () {
            const button = document.querySelector('[data-bs-target="#infoPatrimonio"]');
            if (button) {
                button.querySelector('.expand-text').textContent = 'Recolher';
            }
        });
        
        infoPatrimonioCollapse.addEventListener('hide.bs.collapse', function () {
            const button = document.querySelector('[data-bs-target="#infoPatrimonio"]');
            if (button) {
                button.querySelector('.expand-text').textContent = 'Expandir';
            }
        });
    });
</script>
@endsection