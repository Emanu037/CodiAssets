@extends('layouts.app')

@section('title', 'Turma ' . $turma->nome)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-people me-2"></i>
            {{ $turma->nome }}
        </h2>
        <p class="text-muted small mb-0">
            Detalhes da turma
        </p>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group" role="group">
            <a href="{{ route('turmas.index') }}" class="btn btn-outline-primary-custom">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('turmas.edit', $turma) }}" class="btn btn-outline-medium-blue">
                <i class="bi bi-pencil"></i> Editar
            </a>
           
        </div>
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

<!-- Informações da Turma -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações da Turma
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <dl class="mb-3">
                            <dt class="text-muted small">ID:</dt>
                            <dd>
                                <span class="badge bg-secondary">#{{ $turma->id }}</span>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-3">
                        <dl class="mb-3">
                            <dt class="text-muted small">Nome da Turma:</dt>
                            <dd class="fw-medium">{{ $turma->nome }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-3">
                        <dl class="mb-3">
                            <dt class="text-muted small">Escola:</dt>
                            <dd>
                                <span class="badge bg-light text-dark">
                                    {{ $turma->escola->nome }}
                                </span>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-3">
                        <dl class="mb-3">
                            <dt class="text-muted small">Total de Alunos:</dt>
                            <dd>
                                <span class="badge {{ $turma->alunos_count > 0 ? 'bg-primary' : 'bg-warning text-dark' }}">
                                    {{ $turma->alunos_count }} aluno(s)
                                </span>
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Professor:</dt>
                            <dd class="fw-medium">{{ $turma->nome_professor }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Matrícula do Professor:</dt>
                            <dd>
                                @if($turma->matricula_professor)
                                    <span class="badge bg-info text-dark">
                                        {{ $turma->matricula_professor }}
                                    </span>
                                @else
                                    <span class="text-muted">Não informada</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <dl class="mb-0">
                            <dt class="text-muted small">Cadastrada em:</dt>
                            <dd>
                                <small class="text-muted">
                                    {{ $turma->created_at->format('d/m/Y H:i') }}
                                </small>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lista de Alunos -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-person-lines-fill me-2"></i>
                        Alunos da Turma
                    </h6>
                    <div class="btn-group" role="group">
                        <a href="{{ route('alunos.create', ['turma_id' => $turma->id]) }}" 
                           class="btn btn-sm btn-primary btn-custom-accent">
                            <i class="bi bi-plus-circle"></i> Adicionar Aluno
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                @if($turma->alunos_count > 0)
                    <div class="table-container" style="max-height: 50vh; overflow-y: auto;">
                        <table class="table table-striped table-hover mb-0 custom-grid-table">
                            <thead class="sticky-header">
                                <tr>
                                    <th width="20%"><i class="bi bi-card-text"></i> CGM</th>
                                    <th width="50%"><i class="bi bi-person"></i> Nome do Aluno</th>
                                    <th width="20%"><i class="bi bi-calendar"></i> Data de Cadastro</th>
                                    <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($turma->alunos as $aluno)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $aluno->cgm }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-medium">
                                                {{ $aluno->nome }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $aluno->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <!-- Botão Editar Aluno - Azul Médio -->
                                                <a href="{{ route('alunos.edit', $aluno) }}" 
                                                   class="btn btn-sm btn-outline-medium-blue" title="Editar aluno">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                
                                                <!-- Botão Excluir Aluno - Vermelho -->
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="Excluir aluno"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteAlunoModal{{ $aluno->cgm }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Modal de Confirmação de Exclusão do Aluno -->
                                            <div class="modal fade" id="deleteAlunoModal{{ $aluno->cgm }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Confirmar Exclusão</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Tem certeza que deseja excluir o aluno <strong>"{{ $aluno->nome }}"</strong> (CGM: {{ $aluno->cgm }})?</p>
                                                            <div class="alert alert-warning">
                                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                                Esta ação não pode ser desfeita.
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                            <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="bi bi-trash me-1"></i>
                                                                    Excluir Aluno
                                                                </button>
                                                            </form>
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
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-person-x fs-1 text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhum aluno cadastrado</h5>
                        <p class="text-muted">Esta turma ainda não possui alunos cadastrados.</p>
                        <a href="{{ route('alunos.create', ['turma_id' => $turma->id]) }}" class="btn btn-primary btn-custom-accent mt-2">
                            <i class="bi bi-plus-circle me-1"></i>
                            Cadastrar Primeiro Aluno
                        </a>
                    </div>
                @endif
            </div>
            
            @if($turma->alunos_count > 0)
                <div class="card-footer bg-light border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Mostrando {{ $turma->alunos_count }} aluno(s)
                        </div>
                        
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>


<style>
    :root {
        --color-primary-dark: #023e55;
        --color-primary-medium: #3b4e73;
        --color-secondary-light: #2ba5b2;
        --color-accent-yellow: #f7af02;
        --color-light-gray: #ecf0f1;
        --color-dark-text: #34495e;       /* Texto mais escuro, quase preto */
    }

    .table-container {
        overflow-x: auto;
    }
    
    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

    /* Novo Aluno Botão (Amarelo/Ouro) */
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

    /* Botão Outline (Azul Petróleo) */
    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
        color: white !important;
    }

    /* Botão Outline Azul Médio */
    .btn-outline-medium-blue {
        color: var(--color-primary-medium) !important;
        border-color: var(--color-primary-medium) !important;
    }
    .btn-outline-medium-blue:hover {
        background-color: var(--color-primary-medium) !important;
        color: white !important;
    }

    /* Tabela com grade (mesmo estilo dos outros índices) */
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

    /* Hover das linhas da tabela */
    .custom-grid-table tbody tr:hover {
        background-color: #f4f6f7 !important;
    }
    
    /* Badges */
    .badge {
        font-weight: 500;
        padding: 0.4em 0.7em;
    }
    
    /* Card styling */
    .card {
        border: 1px solid var(--color-light-gray);
        border-radius: 0.375rem;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid var(--color-light-gray);
    }
    
    /* Definition list styling */
    dl {
        margin-bottom: 0;
    }
    
    dl dt {
        font-weight: 600;
        color: var(--color-primary-dark);
        font-size: 0.875rem;
    }
    
    dl dd {
        color: var(--color-dark-text);
        margin-bottom: 0.5rem;
    }
    
    /* Modal styling */
    .modal-header {
        background-color: var(--color-primary-dark);
        color: white;
    }
    
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    /* Media queries para responsividade */
    @media (max-width: 768px) {
        .card-footer > div {
            flex-direction: column;
            text-align: center;
            gap: 0.5rem;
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
        
        /* Ajustes para botões de ação rápida */
        .row.g-3 .col-md-4 {
            margin-bottom: 0.5rem;
        }
        
        .btn-outline-primary-custom {
            width: 100% !important;
        }
        
        /* Ajuste das informações em linha */
        .row > .col-md-3,
        .row > .col-md-6 {
            margin-bottom: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group .btn {
            margin: 0;
            width: 100%;
        }
        
        .d-flex.justify-content-between.align-items-center {
            flex-direction: column;
            gap: 0.5rem;
            text-align: center;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar modais
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('shown.bs.modal', function () {
                const focusElement = this.querySelector('.btn-danger');
                if (focusElement) {
                    focusElement.focus();
                }
            });
        });
        
        // Adicionar confirmação para exclusão via modal
        const deleteButtons = document.querySelectorAll('.btn-outline-danger[data-bs-toggle="modal"]');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const alunoNome = this.closest('tr').querySelector('.text-dark.fw-medium')?.textContent || '';
                const alunoCgm = this.closest('tr').querySelector('.text-primary')?.textContent || '';
                
                // Atualizar o texto do modal se necessário
                const modalId = this.getAttribute('data-bs-target');
                const modal = document.querySelector(modalId);
                if (modal) {
                    const modalBody = modal.querySelector('.modal-body p:first-child');
                    if (modalBody) {
                        modalBody.textContent = `Tem certeza que deseja excluir o aluno "${alunoNome}" (CGM: ${alunoCgm})?`;
                    }
                }
            });
        });
    });
</script>
@endsection