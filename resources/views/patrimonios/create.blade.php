@extends('layouts.app')

@section('title', 'Cadastrar Patrimônio - ' . ($tipo == 'notebook' ? 'Notebook' : 'Outro Equipamento'))

@section('content')
<style>
    :root {
        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;
        --accent-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --success-color: #10b981;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--success-color);
        border: 1px solid var(--gray-200);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--gray-800);
    }
    
    .page-subtitle {
        color: var(--gray-500);
        font-size: 1rem;
    }
    
    .card-main {
        border: none;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    
    .card-main:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-custom {
        background-color: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        padding: 1.25rem 1.5rem;
        color: var(--gray-800);
    }
    
    .form-label {
        font-weight: 500;
        color: var(--gray-700);
        margin-bottom: 0.5rem;
    }
    
    .form-control-custom, .form-select-custom {
        border-radius: 6px;
        border: 1px solid var(--gray-300);
        padding: 0.75rem 1rem;
        background-color: white;
        transition: all 0.2s;
        font-size: 0.95rem;
        color: var(--gray-800);
    }
    
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: var(--gray-500);
        box-shadow: 0 0 0 0.2rem rgba(107, 114, 128, 0.15);
        background-color: #fff;
    }
    
    .btn-success-custom {
        background-color: var(--success-color);
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-success-custom:hover {
        background-color: #0da271;
        transform: translateY(-1px);
        color: white;
    }
    
    .btn-outline-secondary-custom {
        border: 1px solid var(--gray-400);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--gray-600);
        background-color: transparent;
    }
    
    .btn-outline-secondary-custom:hover {
        background-color: var(--gray-600);
        color: white;
        transform: translateY(-1px);
        border-color: var(--gray-600);
    }
    
    .form-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        border: 1px solid var(--gray-100);
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--gray-200);
    }
    
    .required-field::after {
        content: " *";
        color: var(--danger-color);
    }
    
    .form-help-text {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin-top: 0.25rem;
    }
    
    .badge-custom {
        padding: 0.4em 0.7em;
        font-size: 0.75em;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .is-invalid {
        border-color: var(--danger-color) !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15) !important;
    }
    
    .alert-danger {
        background-color: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
    }
    
    .alert-danger .bi-exclamation-triangle-fill {
        color: #dc2626;
    }
    
    .invalid-feedback {
        color: var(--danger-color);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .form-section {
            padding: 1rem;
        }
        
        .btn-success-custom, .btn-outline-secondary-custom {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho da Página -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="page-title">
                    <i class="bi bi-plus-circle me-2"></i>
                    Cadastrar {{ $tipo == 'notebook' ? 'Notebook' : 'Patrimônio' }}
                </h1>
                <p class="page-subtitle mb-0">
                    Preencha os dados abaixo para cadastrar um novo {{ $tipo == 'notebook' ? 'notebook' : 'patrimônio' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Formulário -->
    <div class="card card-main">
        <div class="card-header card-header-custom">
            <h5 class="mb-0 fw-medium">
                <i class="bi bi-pc-display me-2"></i>
                Dados do {{ $tipo == 'notebook' ? 'Notebook' : 'Patrimônio' }}
            </h5>
        </div>
        
        <div class="card-body">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('patrimonios.store') }}" id="patrimonioForm">
                @csrf
                <input type="hidden" name="tipo" value="{{ $tipo }}">

                <!-- Informações Básicas -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações Básicas
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="numero" class="form-label required-field">
                                <i class="bi bi-hash me-1"></i>Número do Patrimônio
                            </label>
                            <input type="number" class="form-control form-control-custom @error('numero') is-invalid @enderror"
                                   id="numero" name="numero" value="{{ old('numero') }}" 
                                   placeholder="Digite o número do patrimônio" required>
                            @error('numero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Número único de identificação do patrimônio
                            </div>
                        </div>
                        
                        @if($tipo == 'notebook')
                            <div class="col-md-6 mb-3">
                                <label for="service_tag" class="form-label">
                                    <i class="bi bi-tag me-1"></i>Service Tag
                                </label>
                                <input type="text" class="form-control form-control-custom @error('service_tag') is-invalid @enderror"
                                       id="service_tag" name="service_tag" value="{{ old('service_tag') }}"
                                       placeholder="Digite a service tag">
                                @error('service_tag')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-help-text">
                                    Código de identificação do fabricante (opcional)
                                </div>
                            </div>
                        @else
                            <div class="col-md-6 mb-3">
                                <label for="categoria" class="form-label required-field">
                                    Categoria
                                </label>
                                <select class="form-select form-select-custom @error('categoria') is-invalid @enderror" 
                                        id="categoria" name="categoria" required>
                                    <option value="">Selecione uma categoria</option>
                                    <option value="DESKTOP" {{ old('categoria') == 'DESKTOP' ? 'selected' : '' }}>Desktop</option>
                                    <option value="IMPRESSORA" {{ old('categoria') == 'IMPRESSORA' ? 'selected' : '' }}>Impressora</option>
                                    <option value="SCANNER" {{ old('categoria') == 'SCANNER' ? 'selected' : '' }}>Scanner</option>
                                    <option value="REDE" {{ old('categoria') == 'REDE' ? 'selected' : '' }}>Rede</option>
                                </select>
                                @error('categoria')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-help-text">
                                    Tipo de equipamento
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="marca_modelo" class="form-label required-field">
                                <i class="bi bi-pc-display me-1"></i>Marca/Modelo
                            </label>
                            @if($tipo == 'notebook')
                                <select class="form-select form-select-custom @error('marca_modelo') is-invalid @enderror"
                                        id="marca_modelo" name="marca_modelo" required>
                                    <option value="">Selecione uma opção</option>
                                    <option value="Dell Latitude 3520" {{ old('marca_modelo') == 'Dell Latitude 3520' ? 'selected' : '' }}>Dell Latitude 3520</option>
                                </select>
                            @else
                                <input type="text" class="form-control form-control-custom @error('marca_modelo') is-invalid @enderror" 
                                       id="marca_modelo" name="marca_modelo" value="{{ old('marca_modelo') }}" 
                                       placeholder="Digite a marca e modelo" required>
                            @endif
                            @error('marca_modelo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                {{ $tipo == 'notebook' ? 'Selecione o modelo do notebook' : 'Informe a marca e modelo do equipamento' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label required-field">
                                Status
                            </label>
                            <select class="form-select form-select-custom @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Selecione o status</option>
                                <option value="ATIVO" {{ old('status') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                                <option value="INATIVO" {{ old('status') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
                                <option value="MANUTENCAO" {{ old('status') == 'MANUTENCAO' ? 'selected' : '' }}>Manutenção</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Situação atual do equipamento
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informações do Proprietário -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-person me-2"></i>
                        Informações do Proprietário
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="proprietario_input" class="form-label">
                                <i class="bi bi-person me-1"></i>
                                Proprietário Atual
                            </label>
                            <input type="text" class="form-control form-control-custom @error('proprietario_atual_id') is-invalid @enderror"
                                   id="proprietario_input" name="proprietario_input"
                                   list="proprietarioOptions" autocomplete="off"
                                   value="{{ old('proprietario_input') }}"
                                   placeholder="Digite o nome do proprietário">
                            <input type="hidden" id="proprietario_atual_id" name="proprietario_atual_id" value="{{ old('proprietario_atual_id') }}">
                            <datalist id="proprietarioOptions">
                                @foreach($proprietarios as $proprietario)
                                    @if(($tipo == 'notebook' && $proprietario->tipo == 'professor') || ($tipo == 'outros_equipamentos' && $proprietario->tipo == 'estabelecimento'))
                                        <option value="{{ $proprietario->nome }}" data-id="{{ $proprietario->id }}">
                                    @endif
                                @endforeach
                            </datalist>
                            @error('proprietario_atual_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Digite para ver as opções disponíveis
                            </div>
                        </div>
                        
                        @if($tipo == 'notebook')
                            <div class="col-md-6 mb-3">
                                <label for="conta" class="form-label">
                                    <i class="bi bi-person-badge me-1"></i>Conta
                                </label>
                                <input type="text" class="form-control form-control-custom @error('conta') is-invalid @enderror" 
                                       id="conta" name="conta" value="{{ old('conta') }}"
                                       placeholder="Digite a conta do usuário">
                                @error('conta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-help-text">
                                    Conta de usuário do sistema (opcional)
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('patrimonios.index', ['tipo' => $tipo]) }}" class="btn btn-outline-secondary-custom">
                                <i class="bi bi-x-circle me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success-custom">
                                <i class="bi bi-check-circle me-1"></i> Cadastrar {{ $tipo == 'notebook' ? 'Notebook' : 'Equipamento' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const proprietarioInput = document.getElementById('proprietario_input');
    const proprietarioHidden = document.getElementById('proprietario_atual_id');
    const proprietarioDatalist = document.getElementById('proprietarioOptions');
    const form = document.getElementById('patrimonioForm');

    // Escuta o evento de 'input' para atualizar o campo hidden
    if (proprietarioInput && proprietarioHidden && proprietarioDatalist) {
        proprietarioInput.addEventListener('input', function() {
            const inputValue = this.value;
            let foundId = '';

            // Itera sobre as opções do datalist para encontrar o ID correspondente
            for (const option of proprietarioDatalist.options) {
                if (option.value === inputValue) {
                    foundId = option.getAttribute('data-id');
                    break;
                }
            }
            proprietarioHidden.value = foundId;
        });

        // Limpa o campo hidden se o input for limpo
        proprietarioInput.addEventListener('change', function() {
            if (!this.value) {
                proprietarioHidden.value = '';
            }
        });
    }

    // Adiciona validação antes de submeter o formulário
    if (form) {
        form.addEventListener('submit', function(e) {
            const tipo = document.querySelector('input[name="tipo"]').value;
            
            // Validação de proprietário para notebooks (opcional, pode ser removido se o campo for obrigatório)
            if (tipo === 'notebook' && proprietarioInput.value && !proprietarioHidden.value) {
                e.preventDefault();
                alert('Por favor, selecione um proprietário válido da lista.');
                proprietarioInput.focus();
            }
        });
    }

    // Foco automático no primeiro campo
    document.getElementById('numero').focus();
    
    // Validação em tempo real para campos obrigatórios
    const requiredFields = document.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });
    });
});
</script>
@endsection