@extends('layouts.app')

@section('title', 'Editar Aluno - ' . $aluno->nome)

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-pencil me-2"></i>
            Editar Aluno
        </h2>
        <p class="text-muted small mb-0">
            Atualize os dados do aluno
        </p>
    </div>
    <div class="col-md-6 text-end">
        <div class="btn-group" role="group">
            <a href="{{ route('alunos.index') }}" class="btn btn-outline-primary-custom">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            <a href="{{ route('alunos.show', $aluno->cgm) }}" class="btn btn-outline-cyan">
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
                    <i class="bi bi-person-fill me-2"></i>
                    Dados do Aluno
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('alunos.update', $aluno->cgm) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <!-- CGM -->
                        <div class="col-md-4 mb-3">
                            <label for="cgm" class="form-label">
                                <i class="bi bi-card-text me-1"></i>
                                CGM <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('cgm') is-invalid @enderror" 
                                   id="cgm" 
                                   name="cgm" 
                                   value="{{ old('cgm', $aluno->cgm) }}"
                                   placeholder="Digite o CGM do aluno"
                                   required
                                   maxlength="20">
                            @error('cgm')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Código Geral de Matrícula (máximo 20 caracteres)
                            </div>
                        </div>

                        <!-- Nome do Aluno -->
                        <div class="col-md-8 mb-3">
                            <label for="nome" class="form-label">
                                <i class="bi bi-person me-1"></i>
                                Nome Completo <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nome') is-invalid @enderror" 
                                   id="nome" 
                                   name="nome" 
                                   value="{{ old('nome', $aluno->nome) }}"
                                   placeholder="Digite o nome completo do aluno"
                                   required
                                   maxlength="255">
                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Nome completo do aluno conforme registro oficial.
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Turma -->
                        <div class="col-md-12 mb-3">
                            <label for="turma_id" class="form-label">
                                <i class="bi bi-people me-1"></i>
                                Turma <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('turma_id') is-invalid @enderror" 
                                    id="turma_id" 
                                    name="turma_id" 
                                    required>
                                <option value="">Selecione uma turma</option>
                                @foreach($turmas as $turma)
                                    <option value="{{ $turma->id }}" 
                                            {{ old('turma_id', $aluno->turma_id) == $turma->id ? 'selected' : '' }}>
                                        {{ $turma->nome }} - {{ $turma->escola->nome ?? 'N/A' }}
                                        @if($turma->nome_professor)
                                            (Prof: {{ $turma->nome_professor }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('turma_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Turma à qual o aluno será vinculado.
                            </div>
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
                                        <dt class="col-sm-5">CGM Atual:</dt>
                                        <dd class="col-sm-7">
                                            <span class="badge bg-primary">{{ $aluno->cgm }}</span>
                                        </dd>

                                        <dt class="col-sm-5">Turma Atual:</dt>
                                        <dd class="col-sm-7">
                                            @if($aluno->turma)
                                                <span class="badge bg-info text-dark">
                                                    {{ $aluno->turma->nome }}
                                                </span>
                                            @else
                                                <span class="text-muted">Sem turma</span>
                                            @endif
                                        </dd>

                                        <dt class="col-sm-5">Escola:</dt>
                                        <dd class="col-sm-7">
                                            @if($aluno->turma && $aluno->turma->escola)
                                                {{ $aluno->turma->escola->nome }}
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </dd>

                                        <dt class="col-sm-5">Cadastrado em:</dt>
                                        <dd class="col-sm-7">
                                            {{ $aluno->created_at->format('d/m/Y H:i') }}
                                        </dd>

                                        <dt class="col-sm-5">Última atualização:</dt>
                                        <dd class="col-sm-7">
                                            {{ $aluno->updated_at->format('d/m/Y H:i') }}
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
                                    <i class="bi bi-trash me-1"></i> Excluir Aluno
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
                    <strong>Alteração de CGM:</strong> O CGM é um identificador único. Altere com cuidado.
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-shield-exclamation me-2"></i>
                    <strong>Transferência de Turma:</strong> Ao alterar a turma, o aluno será automaticamente transferido.
                </div>
                <div class="alert alert-success">
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Dica:</strong> Mantenha os dados atualizados para garantir a integridade das informações.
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

    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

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

    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
    }
    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
    }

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

    .card {
        border: 1px solid var(--color-light-gray);
        border-radius: 0.375rem;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid var(--color-light-gray);
    }

    dl.row dt {
        font-weight: 600;
        color: var(--color-primary-dark);
        font-size: 0.875rem;
    }
    
    dl.row dd {
        color: var(--color-dark-text);
        font-size: 0.875rem;
    }

    .badge {
        font-weight: 500;
        padding: 0.4em 0.7em;
    }

    .modal-header {
        background-color: var(--color-primary-dark);
        color: white;
    }
    
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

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
        
        dl.row dt,
        dl.row dd {
            padding: 0.25rem 0;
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
                if (confirm('Tem certeza que deseja limpar todas as alterações?')) {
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
                const cgmInput = document.getElementById('cgm');
                const nomeInput = document.getElementById('nome');
                const turmaSelect = document.getElementById('turma_id');
                
                const cgmValue = cgmInput ? cgmInput.value.trim() : '';
                const nomeValue = nomeInput ? nomeInput.value.trim() : '';
                const turmaValue = turmaSelect ? turmaSelect.value : '';
                
                // Validar CGM
                if (!cgmValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o CGM do aluno.');
                    if (cgmInput) cgmInput.focus();
                    return false;
                }
                
                if (cgmValue.length < 2) {
                    e.preventDefault();
                    alert('O CGM deve ter pelo menos 2 caracteres.');
                    if (cgmInput) cgmInput.focus();
                    return false;
                }
                
                // Validar nome
                if (!nomeValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome do aluno.');
                    if (nomeInput) nomeInput.focus();
                    return false;
                }
                
                if (nomeValue.length < 3) {
                    e.preventDefault();
                    alert('O nome do aluno deve ter pelo menos 3 caracteres.');
                    if (nomeInput) nomeInput.focus();
                    return false;
                }
                
                // Validar turma
                if (!turmaValue) {
                    e.preventDefault();
                    alert('Por favor, selecione uma turma.');
                    if (turmaSelect) turmaSelect.focus();
                    return false;
                }
                
                // Verificar se houve alterações
                const originalCgm = "{{ $aluno->cgm }}";
                const originalNome = "{{ addslashes($aluno->nome) }}";
                const originalTurmaId = "{{ $aluno->turma_id }}";
                
                const cgmAlterado = cgmValue !== originalCgm;
                const nomeAlterado = nomeValue !== originalNome.replace(/\\/g, '');
                const turmaAlterada = turmaValue !== originalTurmaId;
                
                if (!cgmAlterado && !nomeAlterado && !turmaAlterada) {
                    e.preventDefault();
                    alert('Nenhuma alteração foi realizada.');
                    return false;
                }
                
                // Adicionar confirmação antes de salvar
                let mensagemConfirmacao = 'Tem certeza que deseja salvar as alterações?';
                
                if (cgmAlterado) {
                    mensagemConfirmacao += '\n\nATENÇÃO: Você está alterando o CGM do aluno!';
                }
                
                if (turmaAlterada) {
                    mensagemConfirmacao += '\n\nO aluno será transferido para outra turma.';
                }
                
                if (!confirm(mensagemConfirmacao)) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Melhorar UX do select de turma
        const turmaSelect = document.getElementById('turma_id');
        if (turmaSelect) {
            // Adicionar busca por teclado
            turmaSelect.addEventListener('keydown', function(e) {
                if (e.key.length === 1 && !e.ctrlKey && !e.altKey && !e.metaKey) {
                    e.preventDefault();
                    const searchChar = e.key.toLowerCase();
                    const options = this.options;
                    
                    for (let i = 0; i < options.length; i++) {
                        if (options[i].text.toLowerCase().includes(searchChar)) {
                            this.selectedIndex = i;
                            this.focus();
                            break;
                        }
                    }
                }
            });
        }
        
        // Auto-formatar CGM (remover espaços e caracteres especiais)
        const cgmInput = document.getElementById('cgm');
        if (cgmInput) {
            cgmInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            });
        }
        
        // Auto-capitalizar nome
        if (nomeInput) {
            nomeInput.addEventListener('blur', function() {
                this.value = this.value.split(' ')
                    .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                    .join(' ');
            });
        }
    });
</script>
@endsection