@extends('layouts.app')

@section('title', 'CodiAssets - Detalhes do Proprietário')

@section('content')
<style>
    :root {
        --primary-color: #3498db;
        --primary-light: #ebf5fb;
        --secondary-color: #2c3e50;
        --accent-color: #1abc9c;
        --light-bg: #f8f9fa;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--primary-color);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
    }
    
    .page-subtitle {
        color: #6c757d;
        font-size: 1rem;
    }
    
    .card-main {
        border: none;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .card-main:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-custom {
        background-color: var(--primary-light);
        border-bottom: 1px solid #e1e8ed;
        padding: 1.25rem 1.5rem;
    }
    
    .info-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .info-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--primary-light);
    }
    
    .info-label {
        font-weight: 500;
        color: var(--secondary-color);
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }
    
    .info-value {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 1rem;
        font-size: 1rem;
    }
    
    .badge-custom {
        padding: 0.4em 0.7em;
        font-size: 0.75em;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .profile-avatar {
        width: 140px;
        height: 140px;
        background: linear-gradient(135deg, var(--primary-light), #d6eaf8);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        border: 4px solid white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .profile-icon {
        font-size: 4rem;
        color: var(--primary-color);
        opacity: 0.9;
    }
    
    .profile-icon-professor {
        font-size: 3.5rem;
        color: var(--primary-color);
        opacity: 0.9;
    }
    
    .profile-icon-estabelecimento {
        font-size: 3.8rem;
        color: var(--primary-color);
        opacity: 0.9;
    }
    
    .btn-outline-primary-custom {
        border: 1px solid var(--primary-color);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--primary-color);
    }
    
    .btn-outline-primary-custom:hover {
        background-color: var(--primary-color);
        color: white;
        transform: translateY(-1px);
    }
    
    .btn-outline-secondary-custom {
        border: 1px solid #6c757d;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: #6c757d;
    }
    
    .btn-outline-secondary-custom:hover {
        background-color: #6c757d;
        color: white;
        transform: translateY(-1px);
    }
    
    .table-custom {
        margin-bottom: 0;
    }
    
    .table-custom thead th {
        background-color: var(--primary-light);
        color: var(--secondary-color);
        border: none;
        padding: 1rem 0.75rem;
        font-weight: 500;
        border-bottom: 1px solid #dee2e6;
    }
    
    .table-custom tbody tr {
        transition: all 0.2s;
    }
    
    .table-custom tbody tr:hover {
        background-color: rgba(52, 152, 219, 0.04);
    }
    
    .table-custom tbody td {
        padding: 0.85rem 0.75rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f1f1;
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
    
    .profile-name {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }
    
    .profile-type {
        font-size: 1rem;
        color: #6c757d;
        margin-bottom: 1rem;
        font-weight: 500;
    }
    
    .profile-details {
        background: var(--light-bg);
        border-radius: 8px;
        padding: 1rem;
        margin-top: 1rem;
    }
    
    .profile-detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .profile-detail-item:last-child {
        margin-bottom: 0;
    }
    
    .profile-detail-icon {
        width: 20px;
        margin-right: 0.5rem;
        color: var(--primary-color);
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
        
        .profile-avatar {
            width: 120px;
            height: 120px;
        }
        
        .profile-icon {
            font-size: 3.5rem;
        }
        
        .profile-icon-professor {
            font-size: 3rem;
        }
        
        .profile-icon-estabelecimento {
            font-size: 3.3rem;
        }
        
        .profile-name {
            font-size: 1.2rem;
        }
    }
    
    @media (max-width: 576px) {
        .profile-avatar {
            width: 100px;
            height: 100px;
        }
        
        .profile-icon {
            font-size: 3rem;
        }
        
        .profile-icon-professor {
            font-size: 2.5rem;
        }
        
        .profile-icon-estabelecimento {
            font-size: 2.8rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="page-title">
                    <i class="bi bi-info-circle me-2"></i>
                    Detalhes do Proprietário
                </h1>
                <p class="page-subtitle mb-0">
                    Informações completas do proprietário
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('proprietarios.index', ['tipo' => $proprietario->tipo]) }}" 
                   class="btn btn-outline-secondary-custom me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar para Lista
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
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Informações do Proprietário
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
                                <div class="info-label">Tipo</div>
                                <div class="info-value">
                                    <span class="badge badge-custom bg-primary">
                                        {{ $proprietario->tipo == 'professor' ? 'Professor' : 'Unidade Escolar/Outro' }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Nome</div>
                                <div class="info-value">{{ $proprietario->nome }}</div>
                            </div>
                        </div>
                        
                        @if($proprietario->tipo == 'professor')
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-label">Matrícula</div>
                                    <div class="info-value">{{ $proprietario->matricula ?? 'Não informada' }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-label">Lotação</div>
                                    <div class="info-value">{{ $proprietario->lotacao ?? 'Não informada' }}</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-label">Situação</div>
                                    <div class="info-value">
                                        <span class="badge badge-custom bg-{{ $proprietario->situacao == 'ativo' ? 'success' : 'danger' }}">
                                            {{ ucfirst($proprietario->situacao) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="info-label">Categoria</div>
                                    <div class="info-value">
                                        <span class="badge badge-custom bg-info text-dark">
                                            {{ $proprietario->tipo_estabelecimento_label ?? ($proprietario->tipo_estabelecimento ? ucfirst($proprietario->tipo_estabelecimento) : 'Não informado') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="info-label">Ramal</div>
                                    <div class="info-value">{{ $proprietario->ramal ?? 'Não informado' }}</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="info-label">Endereço</div>
                                    <div class="info-value">{{ $proprietario->endereco ?? 'Não informado' }}</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="info-label">E-mail</div>
                                    <div class="info-value">{{ $proprietario->email ?? 'Não informado' }}</div>
                                </div>
                            </div>
                        @endif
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
                                    {{ $proprietario->created_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="info-label">Última Atualização</div>
                                <div class="info-value">
                                    <i class="bi bi-arrow-clockwise me-1 text-muted"></i>
                                    {{ $proprietario->updated_at->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Histórico de Patrimônios CORRIGIDO -->
<div class="card card-main">
    <div class="card-header card-header-custom">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="bi bi-clock-history me-2"></i>
                Histórico de Patrimônios
                <span class="badge badge-custom bg-secondary ms-2">
                    {{ $proprietario->patrimonioProprietarios ? $proprietario->patrimonioProprietarios->unique('patrimonio_id')->count() : 0 }}
                </span>
            </h5>
            @if($proprietario->patrimonioProprietarios && $proprietario->patrimonioProprietarios->count() > 0)
            <button class="btn btn-sm btn-outline-secondary" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#historicoPatrimonios"
                    aria-expanded="false" 
                    aria-controls="historicoPatrimonios">
                <i class="bi bi-chevron-down"></i>
                <span class="expand-text">Expandir</span>
            </button>
            @endif
        </div>
    </div>
    <div class="collapse" id="historicoPatrimonios">
        <div class="card-body">
            @php
                // Agrupar para evitar duplicação - MOSTRAR APENAS ÚLTIMO REGISTRO DE CADA PATRIMÔNIO
                $historicoUnico = $proprietario->patrimonioProprietarios 
                    ? $proprietario->patrimonioProprietarios->groupBy('patrimonio_id')->map(function($group) {
                          return $group->sortByDesc('data_inicio')->first();
                      })
                    : collect();
            @endphp
            
            @if($historicoUnico->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>Patrimônio</th>
                                <th>Data Início</th>
                                <th>Data Fim</th>
                                <th>Status</th>
                                <th>Marca/Modelo</th>
                                <th>Duração</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historicoUnico->sortByDesc('data_inicio') as $historico)
                                @if($historico->patrimonio) {{-- Verificar se o patrimônio existe --}}
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-{{ $historico->patrimonio->tipo == 'notebook' ? 'laptop' : 'hdd' }} me-2 text-primary"></i>
                                            <div>
                                                <strong>#{{ $historico->patrimonio->numero }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $historico->patrimonio->tipo }}</small>
                                            </div>
                                        </div>
                                    </td>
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
                                        <span class="badge badge-custom bg-{{ $historico->patrimonio->status == 'ATIVO' ? 'success' : ($historico->patrimonio->status == 'INATIVO' ? 'danger' : 'warning') }}">
                                            {{ $historico->patrimonio->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <small class="text-muted">{{ $historico->patrimonio->categoria }}</small>
                                            <br>
                                            <small class="text-muted">{{ Str::limit($historico->patrimonio->marca_modelo, 30) }}</small>
                                        </div>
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
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-inbox display-4 text-muted"></i>
                    <p class="text-muted mt-3">Nenhum histórico de patrimônios encontrado.</p>
                </div>
            @endif
        </div>
    </div>
</div>
        </div>
        
        <!-- Coluna Lateral -->
        <div class="col-md-4">
            <!-- Perfil -->
            <div class="card card-main">
                <div class="card-body text-center">
                    <div class="profile-avatar">
                        @if($proprietario->tipo == 'professor')
                            <i class="bi bi-person-vcard profile-icon-professor"></i>
                        @else
                            <i class="bi bi-house-gear profile-icon-estabelecimento"></i>
                        @endif
                    </div>
                    
                    <div class="profile-name">{{ $proprietario->nome }}</div>
                    <div class="profile-type">
                        {{ $proprietario->tipo == 'professor' ? 'Professor' : '' }}
                    </div>
                    
                    @if($proprietario->tipo == 'estabelecimento')
                        <p class="mb-3">
                            <span class="badge badge-custom bg-info text-dark">
                                {{ $proprietario->tipo_estabelecimento_label ?? ($proprietario->tipo_estabelecimento ? ucfirst($proprietario->tipo_estabelecimento) : 'Não informado') }}
                            </span>
                        </p>
                    @endif
                    
                    <!-- Detalhes Adicionais -->
                    <div class="profile-details">
                        @if($proprietario->tipo == 'professor')
                            <div class="profile-detail-item">
                                <i class="bi bi-person-badge profile-detail-icon"></i>
                                <span>Matrícula: {{ $proprietario->matricula ?? 'Não informada' }}</span>
                            </div>
                            <div class="profile-detail-item">
                                <i class="bi bi-geo-alt profile-detail-icon"></i>
                                <span>Lotação: {{ $proprietario->lotacao ?? 'Não informada' }}</span>
                            </div>
                            <div class="profile-detail-item">
                                <i class="bi bi-circle-fill profile-detail-icon" style="color: {{ $proprietario->situacao == 'ativo' ? '#28a745' : '#dc3545' }}"></i>
                                <span>Situação: {{ ucfirst($proprietario->situacao) }}</span>
                            </div>
                        @else
                            <div class="profile-detail-item">
                                <i class="bi bi-telephone profile-detail-icon"></i>
                                <span>Ramal: {{ $proprietario->ramal ?? 'Não informado' }}</span>
                            </div>
                            <div class="profile-detail-item">
                                <i class="bi bi-envelope profile-detail-icon"></i>
                                <span>E-mail: {{ $proprietario->email ?? 'Não informado' }}</span>
                            </div>
                        @endif
                        <div class="profile-detail-item">
                            <i class="bi bi-calendar-check profile-detail-icon"></i>
                            <span>Cadastro: {{ $proprietario->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const historicoCollapse = document.getElementById('historicoPatrimonios');
        
        if (historicoCollapse) {
            const historicoItems = {{ $proprietario->patrimonioProprietarios ? $proprietario->patrimonioProprietarios->count() : 0 }};
            
            if (historicoItems > 0 && historicoItems <= 5) {
                const bsCollapse = new bootstrap.Collapse(historicoCollapse, {
                    toggle: true
                });
            }
            
            historicoCollapse.addEventListener('show.bs.collapse', function () {
                const button = document.querySelector('[data-bs-target="#historicoPatrimonios"]');
                if (button) {
                    button.querySelector('.expand-text').textContent = 'Recolher';
                }
            });
            
            historicoCollapse.addEventListener('hide.bs.collapse', function () {
                const button = document.querySelector('[data-bs-target="#historicoPatrimonios"]');
                if (button) {
                    button.querySelector('.expand-text').textContent = 'Expandir';
                }
            });
        }
    });
</script>
@endsection

