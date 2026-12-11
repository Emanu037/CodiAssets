@extends('layouts.app')

@section('title', 'Nova Turma')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-plus-circle me-2"></i>
            Nova Turma
        </h2>
        <p class="text-muted small mb-0">
            Cadastre uma nova turma no sistema
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('turmas.index') }}" class="btn btn-outline-primary-custom">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<!-- Mensagens de erro -->
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> 
        <strong>Erro ao cadastrar!</strong> Corrija os erros abaixo:
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Formulário de Cadastro -->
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
                <form action="{{ route('turmas.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <!-- Escola -->
                        <div class="col-md-6 mb-3">
                            <label for="escola_id" class="form-label">
                                
                                Escola <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('escola_id') is-invalid @enderror" 
                                    id="escola_id" 
                                    name="escola_id" 
                                    required>
                                <option value="">Selecione uma escola</option>
                                @foreach($escolas as $escola)
                                    <option value="{{ $escola->id }}" 
                                            {{ old('escola_id', request('escola_id')) == $escola->id ? 'selected' : '' }}>
                                        {{ $escola->nome }}
                                    </option>
                                @endforeach
                            </select>
                            @error('escola_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Escola à qual a turma pertence.
                            </div>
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
                                   value="{{ old('nome') }}"
                                   placeholder="Ex: 1º Ano A, 2º Ano B, 3º Ano C"
                                   required>
                            @error('nome')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Nome completo da turma.
                            </div>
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
                                   value="{{ old('nome_professor') }}"
                                   placeholder="Digite o nome completo do professor"
                                   required>
                            @error('nome_professor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Nome completo do professor responsável.
                            </div>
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
                                   value="{{ old('matricula_professor') }}"
                                   placeholder="Ex: 123456">
                            @error('matricula_professor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Opcional. Matrícula do professor.
                            </div>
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
                                <option value="MATUTINO" {{ old('turno') == 'MATUTINO' ? 'selected' : '' }}>Matutino</option>
                                <option value="VESPERTINO" {{ old('turno') == 'VESPERTINO' ? 'selected' : '' }}>Vespertino</option>
                                <option value="NOTURNO" {{ old('turno') == 'NOTURNO' ? 'selected' : '' }}>Noturno</option>
                                <option value="INTEGRAL" {{ old('turno') == 'INTEGRAL' ? 'selected' : '' }}>Integral</option>
                            </select>
                            @error('turno')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                Turno de funcionamento.
                            </div>
                        </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-end">
                                <div class="btn-group">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Limpar
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-custom-accent">
                                        <i class="bi bi-check-circle me-1"></i> Cadastrar Turma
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
                    Informações Importantes
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <strong>Campos obrigatórios:</strong> Os campos marcados com <span class="text-danger">*</span> são de preenchimento obrigatório.
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Dica:</strong> Após criar a turma, poderá adicionar alunos através da página de detalhes.
                </div>
                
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
        --color-dark-text: #34495e;       
    }

    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

    /* Botão Cadastrar (Amarelo/Ouro) */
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
        .d-flex.justify-content-end {
            justify-content: center !important;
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
        
        .d-flex.justify-content-end {
            justify-content: stretch !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const escolaId = new URLSearchParams(window.location.search).get('escola_id');
        const escolaSelect = document.getElementById('escola_id');
        
        if (escolaId && escolaSelect) {
            
            const nomeInput = document.getElementById('nome');
            if (nomeInput) {
                nomeInput.focus();
            }
        } else if (escolaSelect) {
            
            escolaSelect.focus();
        }
        
        // Limpar formulário
        const resetButton = document.querySelector('button[type="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function() {
                if (confirm('Tem certeza que deseja limpar todos os campos do formulário?')) {
                    if (escolaSelect) {
                        escolaSelect.focus();
                    }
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
                const nomeValue = nomeInput ? nomeInput.value.trim() : '';
                const escolaValue = escolaSelect ? escolaSelect.value : '';
                const nomeProfessorInput = document.getElementById('nome_professor');
                const nomeProfessorValue = nomeProfessorInput ? nomeProfessorInput.value.trim() : '';
                
                // Validar escola
                if (!escolaValue) {
                    e.preventDefault();
                    alert('Por favor, selecione uma escola.');
                    if (escolaSelect) escolaSelect.focus();
                    return false;
                }
                
                // Validar nome da turma
                if (!nomeValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome da turma.');
                    if (nomeInput) nomeInput.focus();
                    return false;
                }
                
                if (nomeValue.length < 2) {
                    e.preventDefault();
                    alert('O nome da turma deve ter pelo menos 2 caracteres.');
                    if (nomeInput) nomeInput.focus();
                    return false;
                }
                
                // Validar nome do professor
                if (!nomeProfessorValue) {
                    e.preventDefault();
                    alert('Por favor, preencha o nome do professor.');
                    if (nomeProfessorInput) nomeProfessorInput.focus();
                    return false;
                }
                
                if (nomeProfessorValue.length < 3) {
                    e.preventDefault();
                    alert('O nome do professor deve ter pelo menos 3 caracteres.');
                    if (nomeProfessorInput) nomeProfessorInput.focus();
                    return false;
                }
                
                // Adicionar confirmação antes de cadastrar
                if (!confirm('Tem certeza que deseja cadastrar esta turma?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        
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
        
        
        const nomeInput = document.getElementById('nome');
        
        if (nomeInput) {
            nomeInput.addEventListener('blur', function() {
                const nome = this.value.trim();
                
                
                const anoMatch = nome.match(/(\d+)(?:º|°)?/);
                if (anoMatch) {
                    
                    console.log('Ano detectado:', anoMatch[1]);
                }
            });
        }
    });
</script>
@endsection