@extends('layouts.app')

@section('title', 'Gerenciar Turmas')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-people me-2"></i>
            Gerenciar Turmas - Google Workspace
        </h2>
    </div>
    <div class="col-md-6 text-end">
        @if($escola)
            <a href="{{ route('turmas.create', ['escola_id' => $escola->id]) }}" class="btn btn-primary btn-custom-accent">
                <i class="bi bi-plus-circle"></i> Nova Turma
            </a>
        @endif
    </div>
</div>

<!-- Mensagens de sucesso/erro -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Card de Seleção de Escola -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-light border-0">
        <h5 class="card-title mb-0 text-dark">
            
            Selecionar Escola
        </h5>
    </div>
    <div class="card-body">
        <form action="{{ route('turmas.index') }}" method="GET" id="escolaForm">
            <div class="row">
                <div class="col-md-8">
                    <label for="escola_id" class="form-label fw-semibold text-dark">
                        Escola *
                    </label>
                    <select name="escola_id" id="escola_id" class="form-select" required onchange="document.getElementById('escolaForm').submit()">
                        <option value="">Selecione uma escola...</option>
                        @foreach($escolas as $escolaItem)
                            <option value="{{ $escolaItem->id }}" 
                                {{ $escola && $escola->id == $escolaItem->id ? 'selected' : '' }}>
                                {{ $escolaItem->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    @if($escola)
                        <div class="alert alert-info mb-0 w-100 border-0">
                            <small>
                                <i class="bi bi-info-circle me-1"></i>
                                Escola selecionada: <strong>{{ $escola->nome }}</strong>
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

@if($escola)
    <!-- Barra de Informação da Escola -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-light border-0 d-flex align-items-center">
                
                <div>
                    <h5 class="mb-1 text-dark"> <strong>{{ $escola->nome }}</strong></h5>
                    <small class="text-muted">Visualizando e gerenciando as turmas desta escola</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabela com bordas de grade e rolagem -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            @if($turmas->isEmpty())
                <div class="text-center py-5 border-0">
                    <i class="bi bi-people" style="font-size: 2rem; color: var(--color-secondary-light);"></i>
                    <h4 class="text-muted mt-3">Nenhuma turma cadastrada</h4>
                    <p class="text-muted">Comece cadastrando a primeira turma para esta escola.</p>
                    <a href="{{ route('turmas.create', ['escola_id' => $escola->id]) }}" class="btn btn-primary btn-custom-accent mt-3">
                        <i class="bi bi-plus-circle me-1"></i>
                        Cadastrar Primeira Turma
                    </a>
                </div>
            @else
                <div class="table-container" style="max-height: 60vh; overflow-y: auto;">
                    <table class="table table-striped table-hover mb-0 custom-grid-table">
                        <thead class="sticky-header">
                            <tr>
                                <th width="8%"><i class="bi bi-hash"></i> ID</th>
                                <th width="25%"><i class="bi bi-person-badge"></i> Nome da Turma</th>
                                <th width="25%"><i class="bi bi-person-circle"></i> Professor</th>
                                <th width="12%"><i class="bi bi-card-text"></i> Matrícula</th>
                                <th width="15%"><i class="bi bi-people"></i> Alunos</th>
                                <th width="15%"><i class="bi bi-gear"></i> Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($turmas as $turma)
                                <tr>
                                    <td>
                                        <a href="{{ route('turmas.show', $turma) }}" class="text-decoration-none">
                                            <strong>#{{ $turma->id }}</strong>
                                        </a>
                                    </td>
                                    <td>
                                        <strong class="text-dark">{{ $turma->nome }}</strong>
                                    </td>
                                    <td>
                                        <span class="text-dark fw-semibold">
                                            {{ $turma->nome_professor }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($turma->matricula_professor)
                                            <span class="badge bg-light text-dark fw-normal">
                                                {{ $turma->matricula_professor }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($turma->alunos_count > 0)
                                            <span class="badge bg-success rounded-pill">
                                                {{ $turma->alunos_count }} aluno(s)
                                            </span>
                                        @else
                                            <span class="badge bg-warning rounded-pill">
                                                Sem alunos
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <!-- Botão Visualizar - Ciano -->
                                            <a href="{{ route('turmas.show', $turma) }}" 
                                               class="btn btn-sm btn-outline-cyan" 
                                               title="Visualizar detalhes">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            
                                            <!-- Botão Editar - Azul Médio -->
                                            <a href="{{ route('turmas.edit', $turma) }}" 
                                               class="btn btn-sm btn-outline-medium-blue" 
                                               title="Editar">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            
                                            <!-- Botão Excluir - Vermelho com modal -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    title="Excluir"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $turma->id }}">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>

                                        <!-- Modal de Confirmação de Exclusão -->
                                        <div class="modal fade" id="deleteModal{{ $turma->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-dark">Confirmar Exclusão</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Tem certeza que deseja excluir a turma <strong>"{{ $turma->nome }}"</strong>?</p>
                                                        @if($turma->alunos_count > 0)
                                                            <div class="alert alert-warning border-0">
                                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                                Esta turma possui <strong>{{ $turma->alunos_count }} aluno(s)</strong> vinculado(s). 
                                                                A exclusão não será permitida enquanto houver alunos associados.
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-primary-custom" data-bs-dismiss="modal">
                                                            Cancelar
                                                        </button>
                                                        @if($turma->alunos_count == 0)
                                                            <form action="{{ route('turmas.destroy', $turma) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="bi bi-trash me-1"></i>
                                                                    Excluir Turma
                                                                </button>
                                                            </form>
                                                        @else
                                                            <button type="button" class="btn btn-danger" disabled>
                                                                <i class="bi bi-trash me-1"></i>
                                                                Não é possível excluir
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Informações de contagem -->
                <div class="card-footer bg-light border-top">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Mostrando <strong>{{ $turmas->count() }}</strong> turma(s) da escola <strong>{{ $escola->nome }}</strong>
                            </small>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@else
    <!-- Card de Instruções -->
    <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5 border-0">
            <style="font-size: 3rem; color: var(--color-secondary-light);"></i>
            <h4 class="text-muted mt-3">Selecione uma escola</h4>
            <p class="text-muted">Escolha uma escola acima para visualizar e gerenciar suas turmas.</p>
        </div>
    </div>
@endif

<style>
    
    :root {
        --color-primary-dark: #023e55;    
        --color-primary-medium: #3b4e73;  
        --color-secondary-light: #2ba5b2; 
        --color-accent-yellow: #f7af02;   
        --color-light-gray: #ecf0f1;      
        --color-dark-text: #34495e;       
    }

    .table-container {
        overflow-x: auto;
    }
    
    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

    /* Novo Botão (Amarelo/Ouro) */
    .btn-custom-accent {
        background-color: var(--color-accent-yellow) !important;
        border-color: var(--color-accent-yellow) !important;
        color: var(--color-primary-dark) !important;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    .btn-custom-accent:hover {
        background-color: #e6a000 !important;
        border-color: #e6a000 !important;
        color: white !important;
        box-shadow: 0 4px 10px rgba(247, 175, 2, 0.4);
    }

    /* Botão Outline Azul Petróleo */
    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
        color: white !important;
    }

    /* Tabela com grade */
    .custom-grid-table th, 
    .custom-grid-table td {
        vertical-align: middle;
        border: 1px solid var(--color-light-gray) !important; 
        padding: 0.75rem;
    }
    
    .custom-grid-table {
        border: none !important;
    }
    
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8f9fa;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .custom-grid-table thead th {
        background-color: #f8f9fa; 
        color: var(--color-primary-dark); 
        font-weight: 600;
        border-bottom: 2px solid var(--color-light-gray) !important;
    }

    /* Cores dos botões de ação na tabela */
    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
    }
    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
    }

    .btn-outline-medium-blue {
        color: var(--color-primary-medium) !important;
        border-color: var(--color-primary-medium) !important;
    }
    .btn-outline-medium-blue:hover {
        background-color: var(--color-primary-medium) !important;
        color: white !important;
    }
    
    /* Botão excluir */
    .btn-outline-danger {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    .btn-outline-danger:hover {
        background-color: #dc3545 !important;
        color: white !important;
    }
    
    /* Hover das linhas da tabela */
    .custom-grid-table tbody tr:hover {
        background-color: #f4f6f7 !important;
    }
    
    /* Alertas personalizados */
    .alert-light {
        background-color: #f8f9fa;
        border-left: 4px solid var(--color-secondary-light);
    }
    
    /* Badges personalizados */
    .badge.bg-light {
        background-color: var(--color-light-gray) !important;
        color: var(--color-dark-text) !important;
    }
    
    /* Media queries para responsividade */
    @media (max-width: 768px) {
        .card-footer > .row {
            flex-direction: column;
            text-align: center;
        }
        
        .custom-grid-table th, .custom-grid-table td {
            font-size: 0.875rem;
            padding: 0.5rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .btn-group {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>
@endsection