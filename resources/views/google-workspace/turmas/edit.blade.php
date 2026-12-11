@extends('layouts.app')

@section('title', 'Editar Turma - ' . $turma->nome)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-pencil me-2"></i>
            Editar Turma
        </h2>
        <p class="text-muted small mb-0">
            Atualize os dados da turma
        </p>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group" role="group">
            <a href="{{ route('turmas.index') }}" class="btn btn-outline-primary-custom">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('turmas.show', $turma) }}" class="btn btn-outline-cyan">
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
                    <i class="bi bi-people me-2"></i>
                    Dados da Turma
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('turmas.update', $turma) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- Escola -->
                        <div class="col-md-6 mb-3">
                            <label for="escola_id" class="form-label">
                                <i class="bi bi-building me-1"></i>
                                Escola <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('escola_id') is-invalid @enderror" 
                                    id="escola_id" 
                                    name="escola_id" 
                                    required>
                                <option value="">Selecione uma escola</option>
                                @foreach($escolas as $escola)
                                    <option value="{{ $escola->id }}" 
                                            {{ old('escola_id', $turma->escola_id) == $escola->id ? 'selected' : '' }}>
                                        {{ $escola->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('escola_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Nome da Turma -->
                        <div class="col-md-6 mb-3">
                            <label for="nome" class="form-label">
                                <i class="bi bi-card-text me-1"></i>
                                Nome da Turma <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nome') is-invalid @enderror" 
                                   id="nome" 
                                   name="nome" 
                                   value="{{ old('nome', $turma->nome) }}"
                                   placeholder="Ex: 1º Ano A, 2º Ano B"
                                   required>
                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Nome do Professor -->
                        <div class="col-md-6 mb-3">
                            <label for="nome_professor" class="form-label">
                                <i class="bi bi-person-badge me-1"></i>
                                Nome do Professor <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nome_professor') is-invalid @enderror" 
                                   id="nome_professor" 
                                   name="nome_professor" 
                                   value="{{ old('nome_professor', $turma->nome_professor) }}"
                                   placeholder="Digite o nome completo do professor"
                                   required>
                            @error('nome_professor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Matrícula do Professor -->
                        <div class="col-md-3 mb-3">
                            <label for="matricula_professor" class="form-label">
                                <i class="bi bi-person-vcard me-1"></i>
                                Matrícula do Professor
                            </label>
                            <input type="text" 
                                   class="form-control @error('matricula_professor') is-invalid @enderror" 
                                   id="matricula_professor" 
                                   name="matricula_professor" 
                                   value="{{ old('matricula_professor', $turma->matricula_professor) }}"
                                   placeholder="Ex: 123456">
                            @error('matricula_professor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Turno -->
                        <div class="col-md-3 mb-3">
                            <label for="turno" class="form-label">
                                <i class="bi bi-clock me-1"></i>
                                Turno
                            </label>
                            <select class="form-control @error('turno') is-invalid @enderror" 
                                    id="turno" 
                                    name="turno">
                                <option value="">Selecione</option>
                                <option value="MATUTINO" {{ old('turno', $turma->turno) == 'MATUTINO' ? 'selected' : '' }}>Matutino</option>
                                <option value="VESPERTINO" {{ old('turno', $turma->turno) == 'VESPERTINO' ? 'selected' : '' }}>Vespertino</option>
                                <option value="NOTURNO" {{ old('turno', $turma->turno) == 'NOTURNO' ? 'selected' : '' }}>Noturno</option>
                                <option value="INTEGRAL" {{ old('turno', $turma->turno) == 'INTEGRAL' ? 'selected' : '' }}>Integral</option>
                            </select>
                            @error('turno')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informações do Sistema -->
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
                                            <span class="badge bg-secondary">#{{ $turma->id }}</span>
                                        </dd>

                                        <dt class="col-sm-5">Escola:</dt>
                                        <dd class="col-sm-7">
                                            <strong>{{ $turma->escola->nome ?? 'Não informada' }}</strong>
                                        </dd>

                                        <dt class="col-sm-5">Professor:</dt>
                                        <dd class="col-sm-7">
                                            {{ $turma->nome_professor ?? 'Não informado' }}
                                        </dd>

                                        <dt class="col-sm-5">Total de Alunos:</dt>
                                        <dd class="col-sm-7">
                                            <span class="badge {{ $turma->alunos_count > 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                                                {{ $turma->alunos_count ?? 0 }} aluno(s)
                                            </span>
                                        </dd>

                                        <dt class="col-sm-5">Cadastrada em:</dt>
                                        <dd class="col-sm-7">
                                            {{ $turma->created_at->format('d/m/Y H:i') }}
                                        </dd>

                                        <dt class="col-sm-5">Última atualização:</dt>
                                        <dd class="col-sm-7">
                                            {{ $turma->updated_at->format('d/m/Y H:i') }}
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
                                    <i class="bi bi-trash me-1"></i> Excluir Turma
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
                    <strong>Importante:</strong> Ao alterar a escola, os alunos permanecerão vinculados à turma.
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-shield-exclamation me-2"></i>
                    <strong>Atenção:</strong> A turma só poderá ser excluída se não houver alunos vinculados.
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
                <p>Tem certeza que deseja excluir a turma <strong>"{{ $turma->nome }}"</strong>?</p>
                @if($turma->alunos_count > 0)
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Esta turma possui <strong>{{ $turma->alunos_count }} aluno(s)</strong> vinculado(s). 
                        A exclusão não será permitida enquanto houver alunos associados.
                    </div>
                @else
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Esta ação não pode ser desfeita. Todos os dados da turma serão permanentemente removidos.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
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

    .form-control:focus,
    .form-select:focus {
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
        .row > div {
            margin-bottom: 1rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn-group .btn {
            width: 100%;
            margin-bottom: 0.5rem;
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
                const nomeInput = document.getElementById('nome');
                const nomeValue = nomeInput.value.trim();
                const escolaSelect = document.getElementById('escola_id');
                const escolaValue = escolaSelect.value;
                const nomeProfessorInput = document.getElementById('nome_professor');
                const nomeProfessorValue = nomeProfessorInput.value.trim();
                
                // Validar nome
                if (!nomeValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome da turma.');
                    nomeInput.focus();
                    return false;
                }
                
                if (nomeValue.length < 2) {
                    e.preventDefault();
                    alert('O nome da turma deve ter pelo menos 2 caracteres.');
                    nomeInput.focus();
                    return false;
                }
                
                // Validar escola
                if (!escolaValue) {
                    e.preventDefault();
                    alert('Por favor, selecione uma escola.');
                    escolaSelect.focus();
                    return false;
                }
                
                // Validar nome do professor
                if (!nomeProfessorValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome do professor.');
                    nomeProfessorInput.focus();
                    return false;
                }
                
                if (nomeProfessorValue.length < 3) {
                    e.preventDefault();
                    alert('O nome do professor deve ter pelo menos 3 caracteres.');
                    nomeProfessorInput.focus();
                    return false;
                }
                
                // Adicionar confirmação antes de salvar
                if (!confirm('Tem certeza que deseja salvar as alterações?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Melhorar UX do select de escola
        const escolaSelect = document.getElementById('escola_id');
        if (escolaSelect) {
            // Adicionar busca por teclado
            escolaSelect.addEventListener('keydown', function(e) {
                if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                    e.preventDefault();
                    const searchChar = e.key.toLowerCase();
                    const options = this.options;
                    
                    for (let i = 0; i < options.length; i++) {
                        if (options[i].text.toLowerCase().startsWith(searchChar)) {
                            this.selectedIndex = i;
                            this.focus();
                            break;
                        }
                    }
                }
            });
        }
    });
</script>
@endsection