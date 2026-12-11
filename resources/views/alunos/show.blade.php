@extends('layouts.app')

@section('title', 'Aluno - ' . $aluno->nome)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-person-fill me-2"></i>
            {{ $aluno->nome }}
        </h2>
        <p class="text-muted small mb-0">
            Detalhes do aluno
        </p>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group" role="group">
            <a href="{{ route('alunos.index') }}" class="btn btn-outline-primary-custom">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('alunos.edit', $aluno->cgm) }}" class="btn btn-outline-medium-blue">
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

<!-- Informações do Aluno -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações do Aluno
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <dl class="mb-3">
                            <dt class="text-muted small">CGM:</dt>
                            <dd>
                                <span class="badge bg-primary fs-6">{{ $aluno->cgm }}</span>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-8">
                        <dl class="mb-3">
                            <dt class="text-muted small">Nome Completo:</dt>
                            <dd class="fw-bold fs-5">{{ $aluno->nome }}</dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Turma:</dt>
                            <dd>
                                @if($aluno->turma)
                                    <span class="badge bg-info text-dark">
                                        {{ $aluno->turma->nome }}
                                    </span>
                                @else
                                    <span class="text-muted">Sem turma</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Escola:</dt>
                            <dd>
                                @if($aluno->turma && $aluno->turma->escola)
                                    <span class="badge bg-light text-dark">
                                        {{ $aluno->turma->escola->nome }}
                                    </span>
                                @else
                                    <span class="text-muted">Não informada</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Professor da Turma:</dt>
                            <dd>
                                @if($aluno->turma && $aluno->turma->nome_professor)
                                    {{ $aluno->turma->nome_professor }}
                                    @if($aluno->turma->matricula_professor)
                                        <small class="text-muted ms-2">
                                            ({{ $aluno->turma->matricula_professor }})
                                        </small>
                                    @endif
                                @else
                                    <span class="text-muted">Não informado</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Cadastrado em:</dt>
                            <dd>
                                <small class="text-muted">
                                    {{ $aluno->created_at->format('d/m/Y H:i') }}
                                </small>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl class="mb-3">
                            <dt class="text-muted small">Última atualização:</dt>
                            <dd>
                                <small class="text-muted">
                                    {{ $aluno->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informações da Turma (se houver) -->
@if($aluno->turma)
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-people me-2"></i>
                        Informações da Turma
                    </h6>
                    <a href="{{ route('turmas.show', $aluno->turma) }}" class="btn btn-sm btn-outline-cyan">
                        <i class="bi bi-eye me-1"></i> Ver Turma
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <dl class="mb-3">
                            <dt class="text-muted small">Nome da Turma:</dt>
                            <dd class="fw-medium">{{ $aluno->turma->nome }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="mb-3">
                            <dt class="text-muted small">Total de Alunos:</dt>
                            <dd>
                                <span class="badge {{ $aluno->turma->alunos_count > 0 ? 'bg-primary' : 'bg-warning text-dark' }}">
                                    {{ $aluno->turma->alunos_count ?? 0 }} aluno(s)
                                </span>
                            </dd>
                        </dl>
                    </div>
                    <div class="col-md-4">
                        <dl class="mb-3">
                            <dt class="text-muted small">Turno:</dt>
                            <dd>
                                @if($aluno->turma->turno)
                                    <span class="badge bg-light text-dark">
                                        {{ ucfirst(strtolower($aluno->turma->turno)) }}
                                    </span>
                                @else
                                    <span class="text-muted">Não informado</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <dl class="mb-0">
                            <dt class="text-muted small">Professor Responsável:</dt>
                            <dd>
                                @if($aluno->turma->nome_professor)
                                    <strong>{{ $aluno->turma->nome_professor }}</strong>
                                    @if($aluno->turma->matricula_professor)
                                        <span class="badge bg-info text-dark ms-2">
                                            {{ $aluno->turma->matricula_professor }}
                                        </span>
                                    @endif
                                @else
                                    <span class="text-muted">Não informado</span>
                                @endif
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Ações Rápidas -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    <i class="bi bi-lightning me-2"></i>
                    Ações Rápidas
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('alunos.edit', $aluno->cgm) }}" 
                           class="btn btn-outline-primary-custom w-100">
                            <i class="bi bi-pencil me-2"></i>
                            Editar Aluno
                        </a>
                    </div>
                    @if($aluno->turma)
                    <div class="col-md-3">
                        <a href="{{ route('turmas.show', $aluno->turma) }}" 
                           class="btn btn-outline-primary-custom w-100">
                            <i class="bi bi-people me-2"></i>
                            Ver Turma
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('turmas.edit', $aluno->turma) }}" 
                           class="btn btn-outline-primary-custom w-100">
                            <i class="bi bi-building me-2"></i>
                            Editar Turma
                        </a>
                    </div>
                    @endif
                    <div class="col-md-3">
                        <button type="button" 
                                class="btn btn-outline-danger w-100" 
                                data-bs-toggle="modal" 
                                data-bs-target="#deleteModal">
                            <i class="bi bi-trash me-2"></i>
                            Excluir Aluno
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmação de Exclusão -->
<div class="modal fade" id="deleteModal" tabindex="-1">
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
                    Esta ação não pode ser desfeita. Todos os dados do aluno serão permanentemente removidos.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form action="{{ route('alunos.destroy', $aluno->cgm) }}" method="POST" class="d-inline">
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

<style>
    :root {
        --color-primary-dark: #023e55;
        --color-primary-medium: #3b4e73;
        --color-secondary-light: #2ba5b2;
        --color-accent-yellow: #f7af02;
        --color-light-gray: #ecf0f1;
        --color-dark-text: #34495e;       /* Texto mais escuro, quase preto */
    }

    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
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

    /* Botão Outline Ciano */
    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
    }
    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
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
    
    /* Badges */
    .badge {
        font-weight: 500;
        padding: 0.4em 0.7em;
    }
    
    /* Modal styling */
    .modal-header {
        background-color: var(--color-primary-dark);
        color: white;
    }
    
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    /* Alert styling */
    .alert {
        border: none;
        border-left: 4px solid;
    }
    
    .alert-warning {
        background-color: #fff3cd;
        border-left-color: #ffc107;
    }
    
    .alert-success {
        background-color: #d1e7dd;
        border-left-color: #198754;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-left-color: #dc3545;
    }

    /* Media queries para responsividade */
    @media (max-width: 768px) {
        .row.g-3 .col-md-3 {
            margin-bottom: 0.5rem;
        }
        
        .btn-outline-primary-custom,
        .btn-outline-danger {
            width: 100% !important;
        }
        
        /* Ajuste das informações em linha */
        .row > .col-md-4,
        .row > .col-md-6,
        .row > .col-md-8 {
            margin-bottom: 1rem;
        }
        
        dl dd.fw-bold.fs-5 {
            font-size: 1.1rem !important;
        }
    }
    
    @media (max-width: 576px) {
        .row.g-3 {
            flex-direction: column;
        }
        
        .row.g-3 .col-md-3 {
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
        // Focar no botão de fechar do modal quando ele for aberto
        const deleteModal = document.getElementById('deleteModal');
        if (deleteModal) {
            deleteModal.addEventListener('shown.bs.modal', function () {
                const closeButton = this.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.focus();
                }
            });
        }
        
        // Confirmação adicional para exclusão
        const deleteForm = deleteModal ? deleteModal.querySelector('form') : null;
        if (deleteForm) {
            deleteForm.addEventListener('submit', function(e) {
                if (!confirm('ATENÇÃO: Esta ação é permanente! Tem certeza absoluta que deseja excluir este aluno?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Copiar CGM para área de transferência
        const cgmBadge = document.querySelector('.badge.bg-primary.fs-6');
        if (cgmBadge) {
            cgmBadge.style.cursor = 'pointer';
            cgmBadge.title = 'Clique para copiar o CGM';
            
            cgmBadge.addEventListener('click', function() {
                const cgmText = this.textContent.trim();
                
                // Copiar para área de transferência
                navigator.clipboard.writeText(cgmText).then(() => {
                    // Feedback visual temporário
                    const originalText = this.textContent;
                    this.textContent = 'Copiado!';
                    this.classList.add('bg-success');
                    
                    setTimeout(() => {
                        this.textContent = originalText;
                        this.classList.remove('bg-success');
                        this.classList.add('bg-primary');
                    }, 1500);
                }).catch(err => {
                    console.error('Erro ao copiar:', err);
                    alert('Não foi possível copiar o CGM. Tente selecionar e copiar manualmente.');
                });
            });
        }
    });
</script>
@endsection