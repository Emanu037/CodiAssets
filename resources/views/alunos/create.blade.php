@extends('layouts.app')

@section('title', 'Novo Aluno')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-person-plus me-2"></i>
            Novo Aluno
        </h2>
        <p class="text-muted small mb-0">
            Cadastre um novo aluno no sistema
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('alunos.index') }}" class="btn btn-outline-primary-custom">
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
                    <i class="bi bi-person-fill me-2"></i>
                    Dados do Aluno
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('alunos.store') }}" method="POST">
                    @csrf
                    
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
                                   value="{{ old('cgm') }}"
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
                                   value="{{ old('nome') }}"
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
                                            {{ old('turma_id', $turmaSelecionada) == $turma->id ? 'selected' : '' }}>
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

                    <!-- Botões de Ação -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="d-flex justify-content-end">
                                <div class="btn-group">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-arrow-clockwise me-1"></i> Limpar
                                    </button>
                                    <button type="submit" class="btn btn-primary btn-custom-accent">
                                        <i class="bi bi-check-circle me-1"></i> Cadastrar Aluno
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

<!-- Informações da Turma Selecionada (Dinâmico) -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card shadow-sm border-0" id="turma-info-card" style="display: none;">
            <div class="card-header bg-light">
                <h6 class="card-title mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Informações da Turma Selecionada
                </h6>
            </div>
            <div class="card-body" id="turma-info-content">
                <!-- Conteúdo será preenchido via JavaScript -->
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
                    <i class="bi bi-shield-exclamation me-2"></i>
                    <strong>CGM único:</strong> Cada aluno deve ter um CGM exclusivo. Não é possível cadastrar dois alunos com o mesmo CGM.
                </div>
                <div class="alert alert-success">
                    <i class="bi bi-lightbulb me-2"></i>
                    <strong>Dica:</strong> Após cadastrar o aluno, poderá editá-lo ou transferi-lo para outra turma se necessário.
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

    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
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

    #turma-info-content dl {
        margin-bottom: 0;
    }
    
    #turma-info-content dt {
        font-weight: 600;
        color: var(--color-primary-dark);
        font-size: 0.875rem;
        width: 120px;
        float: left;
        clear: left;
    }
    
    #turma-info-content dd {
        color: var(--color-dark-text);
        margin-left: 120px;
        margin-bottom: 0.5rem;
    }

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

        #turma-info-content dt {
            width: 100px;
        }
        
        #turma-info-content dd {
            margin-left: 100px;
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

        #turma-info-content dt {
            width: 100%;
            float: none;
            margin-bottom: 0.25rem;
        }
        
        #turma-info-content dd {
            margin-left: 0;
            margin-bottom: 1rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dados das turmas (pré-carregados do PHP)
        const turmasData = [
            @foreach($turmas as $turma)
            {
                id: {{ $turma->id }},
                nome: "{{ addslashes($turma->nome) }}",
                escola_nome: "{{ addslashes($turma->escola->nome ?? 'N/A') }}",
                nome_professor: "{{ addslashes($turma->nome_professor) }}",
                matricula_professor: "{{ addslashes($turma->matricula_professor) }}",
                alunos_count: {{ $turma->alunos_count ?? 0 }}
            },
            @endforeach
        ];
        
        // Elementos DOM
        const turmaSelect = document.getElementById('turma_id');
        const turmaInfoCard = document.getElementById('turma-info-card');
        const turmaInfoContent = document.getElementById('turma-info-content');
        const cgmInput = document.getElementById('cgm');
        const nomeInput = document.getElementById('nome');
        
        // Focar no campo apropriado
        if (turmaSelect && turmaSelect.value) {
            // Se já tem turma selecionada, focar no CGM
            if (cgmInput) cgmInput.focus();
        } else {
            // Se não tem turma selecionada, focar no select
            if (turmaSelect) turmaSelect.focus();
        }
        
        // Função para atualizar informações da turma
        function atualizarInformacoesTurma() {
            const turmaId = turmaSelect.value;
            
            if (!turmaId) {
                turmaInfoCard.style.display = 'none';
                return;
            }
            
            // Encontrar a turma selecionada nos dados
            const turmaSelecionada = turmasData.find(turma => turma.id == turmaId);
            
            if (!turmaSelecionada) {
                turmaInfoCard.style.display = 'none';
                return;
            }
            
            // Construir conteúdo HTML
            let html = `
                <dl>
                    <dt>Nome:</dt>
                    <dd>${turmaSelecionada.nome}</dd>
                    
                    <dt>Escola:</dt>
                    <dd>${turmaSelecionada.escola_nome}</dd>
            `;
            
            if (turmaSelecionada.nome_professor) {
                html += `
                    <dt>Professor:</dt>
                    <dd>${turmaSelecionada.nome_professor}</dd>
                `;
            }
            
            if (turmaSelecionada.matricula_professor) {
                html += `
                    <dt>Matrícula Professor:</dt>
                    <dd>${turmaSelecionada.matricula_professor}</dd>
                `;
            }
            
            html += `
                    <dt>Total de Alunos:</dt>
                    <dd>
                        <span class="badge ${turmaSelecionada.alunos_count > 0 ? 'bg-primary' : 'bg-warning text-dark'}">
                            ${turmaSelecionada.alunos_count} aluno(s)
                        </span>
                    </dd>
                </dl>
            `;
            
            turmaInfoContent.innerHTML = html;
            turmaInfoCard.style.display = 'block';
        }
        
        // Atualizar informações quando a turma mudar
        if (turmaSelect) {
            turmaSelect.addEventListener('change', atualizarInformacoesTurma);
            
            // Atualizar inicialmente se já tiver turma selecionada
            if (turmaSelect.value) {
                atualizarInformacoesTurma();
            }
        }
        
        // Limpar formulário
        const resetButton = document.querySelector('button[type="reset"]');
        if (resetButton) {
            resetButton.addEventListener('click', function() {
                if (confirm('Tem certeza que deseja limpar todos os campos do formulário?')) {
                    if (turmaSelect) turmaSelect.focus();
                    turmaInfoCard.style.display = 'none';
                } else {
                    return false;
                }
            });
        }
        
        // Validação antes de enviar o formulário
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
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
                
                // Adicionar confirmação antes de cadastrar
                if (!confirm('Tem certeza que deseja cadastrar este aluno?')) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Melhorar UX do select de turma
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
                            atualizarInformacoesTurma();
                            break;
                        }
                    }
                }
            });
        }
        
        // Auto-formatar CGM (remover espaços e caracteres especiais)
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