@extends('layouts.app')

@section('title', $escola->nome)

@section('content')
<style>
    
    :root {
        --color-primary-dark: #023e55;   
        --color-primary-medium: #3b4e73;  
        --color-secondary-light: #2ba5b2; 
        --color-accent-yellow: #f7af02;   
        --color-light-gray: #ecf0f1;      
        --color-dark-text: #34495e;       
        --color-bg-light: #f8f9fa;        
    }

    /* Header da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
        font-weight: 600;
    }

    /* Cards principais */
    .card-main {
        border: 1px solid var(--color-light-gray);
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }

    .card-main:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .card-header-custom {
        background-color: var(--color-bg-light) !important;
        border-bottom: 1px solid var(--color-light-gray);
        padding: 1rem 1.5rem;
    }

    /* Botões */
    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
        color: white !important;
        transform: translateY(-1px);
    }

    .btn-outline-medium-blue {
        color: var(--color-primary-medium) !important;
        border-color: var(--color-primary-medium) !important;
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.2s ease-in-out;
    }

    .btn-outline-medium-blue:hover {
        background-color: var(--color-primary-medium) !important;
        color: white !important;
        transform: translateY(-1px);
    }

    .btn-primary-custom {
        background-color: var(--color-accent-yellow) !important;
        border-color: var(--color-accent-yellow) !important;
        color: var(--color-primary-dark) !important;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
    }

    .btn-primary-custom:hover {
        background-color: #e6a000 !important;
        border-color: #e6a000 !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(247, 175, 2, 0.4);
    }

    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .info-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--color-primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 1rem;
        color: var(--color-dark-text);
        font-weight: 500;
    }

    .info-badge {
        display: inline-block;
        padding: 0.35rem 0.75rem;
        background-color: var(--color-bg-light);
        border: 1px solid var(--color-light-gray);
        border-radius: 4px;
        font-size: 0.9rem;
    }

    .info-badge-primary {
        background-color: var(--color-primary-dark);
        color: white;
        border: none;
    }

    /* Tabela de turmas */
    .table-container {
        overflow-x: auto;
        border-radius: 6px;
    }
    
    .custom-grid-table {
        border: none;
        width: 100%;
    }
    
    .custom-grid-table th {
        background-color: var(--color-bg-light);
        color: var(--color-primary-dark);
        font-weight: 600;
        border-bottom: 2px solid var(--color-light-gray) !important;
        padding: 1rem;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .custom-grid-table td {
        border-bottom: 1px solid var(--color-light-gray) !important;
        padding: 0.75rem 1rem;
        vertical-align: middle;
    }
    
    .custom-grid-table tr:hover {
        background-color: #f4f6f7 !important;
    }

    /* Botões da tabela */
    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
        border-radius: 4px;
    }

    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
    }

    /* Badges */
    .badge {
        font-weight: 500;
        padding: 0.4em 0.7em;
        border-radius: 4px;
    }

    

    /* Alerta */
    .alert-success {
        background-color: #d1e7dd;
        border-color: #badbcc;
        color: #0f5132;
    }

    .alert-success .bi-check-circle {
        color: #198754;
    }

    /* Responsividade */
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
            padding: 1rem;
        }
        
        .btn-group {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .btn-group .btn {
            flex: 1;
            min-width: 120px;
        }
        
        .custom-grid-table th, 
        .custom-grid-table td {
            padding: 0.5rem;
            font-size: 0.875rem;
        }
        
        .page-header-row {
            flex-direction: column;
            gap: 1rem;
        }
        
        .page-header-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }

    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
        }
        
        .btn-group .btn {
            width: 100%;
        }
        
        .info-item {
            padding: 0.75rem;
            border-bottom: 1px solid var(--color-light-gray);
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="row mb-4 page-header-row">
        <div class="col-md-6">
            <h2 class="page-title-custom mb-2">
                
                {{ $escola->nome }}
            </h2>
            <p class="text-muted small mb-0">
                Detalhes da escola e suas turmas
            </p>
        </div>
        <div class="col-md-6 d-flex align-items-center justify-content-end page-header-actions">
            <div class="btn-group" role="group">
                <a href="{{ route('escolas.index') }}" class="btn btn-outline-primary-custom me-2">
                    <i class="bi bi-arrow-left me-1"></i> Voltar
                </a>
                <a href="{{ route('escolas.edit', $escola) }}" class="btn btn-outline-medium-blue">
                    <i class="bi bi-pencil me-1"></i> Editar Escola
                </a>
            </div>
        </div>
    </div>

    <!-- Mensagens de sucesso/erro -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Informações da Escola -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-main">
            <div class="card-header card-header-custom">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações da Escola
                </h6>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ID da Escola</span>
                        <span class="id-badge">
                            #{{ $escola->id }}
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Nome da Escola</span>
                        <span class="info-value">
                            <strong>{{ $escola->nome }}</strong>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Total de Turmas</span>
                        <span class="info-value">
                            <span class="badge {{ $escola->turmas_count > 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $escola->turmas_count }} turma(s)
                            </span>
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Data de Cadastro</span>
                        <span class="info-value">
                            <i class="bi bi-calendar-plus text-muted me-1"></i>
                            {{ $escola->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Última Atualização</span>
                        <span class="info-value">
                            <i class="bi bi-arrow-clockwise text-muted me-1"></i>
                            {{ $escola->updated_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Lista de Turmas -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-main">
                <div class="card-header card-header-custom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-people me-2"></i>
                            Turmas da Escola
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary">
                                {{ $escola->turmas_count }} turma(s)
                            </span>
                            <a href="{{ route('turmas.create', ['escola_id' => $escola->id]) }}" 
                               class="btn btn-primary-custom btn-sm">
                                <i class="bi bi-plus-circle me-1"></i> Nova Turma
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($escola->turmas_count > 0)
                        <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                            <table class="table custom-grid-table mb-0">
                                <thead>
                                    <tr>
                                        <th width="10%">ID</th>
                                        <th width="30%">Nome da Turma</th>
                                        <th width="15%">Professor</th>
                                        <th width="15%" class="text-center">Alunos</th>
                                        <th width="20%">Data de Criação</th>
                                        <th width="10%">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($escola->turmas as $turma)
                                        <tr>
                                            <td>
                                                <strong class="text-primary">#{{ $turma->id }}</strong>
                                            </td>
                                            <td>
                                                <span class="text-dark fw-semibold">
                                                    {{ $turma->nome }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($turma->professor)
                                                    <span class="info-badge">
                                                        {{ $turma->professor->nome }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Não atribuído</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $turma->alunos_count > 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                    {{ $turma->alunos_count ?? 0 }} aluno(s)
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    {{ $turma->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('turmas.show', $turma) }}" 
                                                       class="btn btn-sm btn-outline-cyan" title="Visualizar turma">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('turmas.edit', $turma) }}" 
                                                       class="btn btn-sm btn-outline-medium-blue" title="Editar turma">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($escola->turmas_count > 0)
                            <div class="card-footer bg-light border-top">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        Mostrando {{ $escola->turmas_count }} turma(s)
                                    
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">Nenhuma turma cadastrada</h5>
                            <p class="text-muted mb-4">Esta escola ainda não possui turmas cadastradas.</p>
                            <a href="{{ route('turmas.create', ['escola_id' => $escola->id]) }}" 
                               class="btn btn-primary-custom">
                                <i class="bi bi-plus-circle me-1"></i> Criar Primeira Turma
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Página de detalhes da escola carregada');
    });
</script>
@endsection