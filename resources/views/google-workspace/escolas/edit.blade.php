@extends('layouts.app')

@section('title', 'Editar Escola - ' . $escola->nome)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-pencil me-2"></i>
            Editar Escola
        </h2>
        <p class="text-muted small mb-0">
            Atualize os dados da escola
        </p>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group" role="group">
            <a href="{{ route('escolas.index') }}" class="btn btn-outline-primary-custom">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('escolas.show', $escola) }}" class="btn btn-outline-cyan">
                <i class="bi bi-eye"></i> Visualizar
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

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> 
        <strong>Erro ao salvar!</strong> Corrija os erros abaixo:
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Formulário de Edição -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    
                    Dados da Escola
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('escolas.update', $escola) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="nome" class="form-label">
                                
                                Nome da Escola <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nome') is-invalid @enderror" 
                                   id="nome" 
                                   name="nome" 
                                   value="{{ old('nome', $escola->nome) }}"
                                   placeholder="Digite o nome da escola"
                                   required>
                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Nome completo da escola conforme registro oficial.
                            </div>
                        </div>
                    </div>

                    <!-- Informações Complementares -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="card-subtitle mb-3 text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Informações do Sistema
                                    </h6>
                                    <dl class="row mb-0 small">
                                        <dt class="col-sm-5">ID:</dt>
                                        <dd class="col-sm-7">
                                            <span class="badge bg-secondary">#{{ $escola->id }}</span>
                                        </dd>

                                        <dt class="col-sm-5">Cadastrada em:</dt>
                                        <dd class="col-sm-7">
                                            {{ $escola->created_at->format('d/m/Y H:i') }}
                                        </dd>

                                        <dt class="col-sm-5">Última atualização:</dt>
                                        <dd class="col-sm-7">
                                            {{ $escola->updated_at->format('d/m/Y H:i') }}
                                        </dd>

                                        <dt class="col-sm-5">Total de Turmas:</dt>
                                        <dd class="col-sm-7">
                                            <span class="badge {{ $escola->turmas_count > 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $escola->turmas_count }} turma(s)
                                            </span>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal">
                                    <i class="bi bi-trash me-1"></i> Excluir Escola
                                </button>
                                
                                <div class="btn-group">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Limpar
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-custom-accent">
                                        <i class="bi bi-check-circle me-1"></i> Salvar Alterações
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Card de Informações -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <strong>Atenção:</strong> Ao editar o nome da escola, todas as turmas vinculadas manterão a referência atualizada.
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-shield-exclamation me-2"></i>
                    <strong>Importante:</strong> A escola só poderá ser excluída se não houver turmas vinculadas.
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
                <p>Tem certeza que deseja excluir a escola <strong>"{{ $escola->nome }}"</strong>?</p>
                @if($escola->turmas_count > 0)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Esta escola possui <strong>{{ $escola->turmas_count }} turma(s)</strong> vinculada(s). 
                        A exclusão não será permitida enquanto houver turmas associadas.
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Esta ação não pode ser desfeita. Todos os dados da escola serão permanentemente removidos.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                @if($escola->turmas_count == 0)
                    <form action="{{ route('escolas.destroy', $escola) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>
                            Excluir Escola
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

    /* Botão Salvar (Amarelo/Ouro) */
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

    /* Botão Outline Ciano */
    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
    }
    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
    }

    /* Form styling */
    .form-label {
        font-weight: 600;
        color: var(--color-primary-dark);
    }

    .form-control:focus {
        border-color: var(--color-primary-medium);
        box-shadow: 0 0 0 0.2rem rgba(59, 78, 115, 0.15);
    }

    .form-text {
        color: #6c757d;
        font-size: 0.875rem;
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
    dl.row dt {
        font-weight: 600;
        color: var(--color-primary-dark);
        font-size: 0.875rem;
    }
    
    dl.row dd {
        color: var(--color-dark-text);
        font-size: 0.875rem;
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
    
    .alert-info {
        background-color: #e8f4fd;
        border-left-color: var(--color-secondary-light);
    }
    
    .alert-warning {
        background-color: #fff3cd;
        border-left-color: #ffc107;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-left-color: #dc3545;
    }

    /* Media queries para responsividade */
    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }
        
        .btn-group {
            width: 100%;
        }
        
        .btn-group .btn {
            flex: 1;
        }
    }
    
    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
        }
        
        .btn-group .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .row .col-md-6 {
            margin-bottom: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Focar no campo de nome quando a página carregar
        const nomeInput = document.getElementById('nome');
        if (nomeInput) {
            nomeInput.focus();
            nomeInput.select();
        }
        
        // Limpar formulário
        const resetButton = document.querySelector('button[type="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function() {
                if (confirm('Tem certeza que deseja limpar todos os campos do formulário?')) {
                    nomeInput.focus();
                } else {
                    return false;
                }
            });
        }
        
        // Validação antes de enviar o formulário
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const nomeValue = nomeInput.value.trim();
                if (!nomeValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome da escola.');
                    nomeInput.focus();
                    return false;
                }
                
                if (nomeValue.length < 3) {
                    e.preventDefault();
                    alert('O nome da escola deve ter pelo menos 3 caracteres.');
                    nomeInput.focus();
                    return false;
                }
                
                // Adicionar confirmação antes de salvar
                if (!confirm('Tem certeza que deseja salvar as alterações?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
    });
</script>
@endsection