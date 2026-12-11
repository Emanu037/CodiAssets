@extends('layouts.app')

@section('title', 'Editar ' . ($patrimonio->tipo == 'notebook' ? 'Notebook' : 'Outro Equipamento'))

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
        --accent-color: #f59e0b;
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--gray-600);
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
    
    .form-control-custom:read-only {
        background-color: var(--gray-50);
        border-color: var(--gray-200);
        color: var(--gray-500);
    }
    
    .btn-warning-custom {
        background-color: var(--warning-color);
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-warning-custom:hover {
        background-color: #e69e0c;
        transform: translateY(-1px);
        color: white;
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
    
    .current-value-badge {
        background-color: var(--gray-100);
        color: var(--gray-700);
        padding: 0.5rem 0.75rem;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1px solid var(--gray-200);
        display: inline-flex;
        align-items: center;
    }
    
    .maintenance-alert {
        background-color: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 6px;
        padding: 0.75rem 1rem;
        margin-top: 0.5rem;
        color: var(--gray-800);
    }
    
    .maintenance-alert .bi-info-circle {
        color: var(--warning-color);
    }
    
    .is-invalid {
        border-color: var(--danger-color) !important;
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15) !important;
    }
    
    .form-control-custom:disabled,
    .form-select-custom:disabled {
        background-color: var(--gray-100);
        border-color: var(--gray-300);
        color: var(--gray-500);
        cursor: not-allowed;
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
                    <i class="bi bi-pencil me-2"></i>
                    Editar {{ $patrimonio->tipo == 'notebook' ? 'Notebook' : 'Equipamento' }}
                </h1>
                <p class="page-subtitle mb-0">
                    Atualize os dados do patrimônio abaixo
                </p>
            </div>
        </div>
    </div>

    <!-- Formulário -->
    <div class="card card-main">
        <div class="card-header card-header-custom">
            <h5 class="mb-0 fw-medium">
                <i class="bi bi-pc-display me-2"></i>
                Editando: {{ $patrimonio->numero }} - {{ $patrimonio->marca_modelo }}
            </h5>
        </div>
        
        <div class="card-body">
            <form method="POST" action="{{ route('patrimonios.update', $patrimonio->numero) }}">
                @csrf
                @method('PUT')
                
                <!-- Informações Básicas -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações Básicas
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="numero" class="form-label">Número do Patrimônio</label>
                            <input type="text" class="form-control form-control-custom" id="numero" 
                                   value="{{ $patrimonio->numero }}" readonly>
                            <div class="form-help-text">
                                Número do patrimônio não pode ser alterado
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="marca_modelo" class="form-label required-field">Marca/Modelo</label>
                            <input type="text" class="form-control form-control-custom" id="marca_modelo" 
                                   name="marca_modelo" value="{{ $patrimonio->marca_modelo }}" 
                                   placeholder="Ex: Dell Latitude 5420, HP LaserJet Pro, etc." required>
                            <div class="form-help-text">
                                Marca e modelo completo do equipamento
                            </div>
                        </div>
                    </div>

                    @if($patrimonio->tipo == 'notebook')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="service_tag" class="form-label">Service Tag</label>
                                <input type="text" class="form-control form-control-custom" id="service_tag" 
                                       name="service_tag" value="{{ $patrimonio->service_tag }}"
                                       placeholder="Número de série ou service tag">
                                <div class="form-help-text">
                                    Service tag ou número de série do notebook
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="categoria" class="form-label required-field">Categoria</label>
                                <select class="form-select form-select-custom" id="categoria" name="categoria" required>
                                    <option value="">Selecione a categoria...</option>
                                    <option value="DESKTOP" {{ $patrimonio->categoria == 'DESKTOP' ? 'selected' : '' }}>DESKTOP</option>
                                    <option value="IMPRESSORA" {{ $patrimonio->categoria == 'IMPRESSORA' ? 'selected' : '' }}>IMPRESSORA</option>
                                    <option value="SCANNER" {{ $patrimonio->categoria == 'SCANNER' ? 'selected' : '' }}>SCANNER</option>
                                    <option value="REDE" {{ $patrimonio->categoria == 'REDE' ? 'selected' : '' }}>REDE</option>
                                    <option value="MONITOR" {{ $patrimonio->categoria == 'MONITOR' ? 'selected' : '' }}>MONITOR</option>
                                    <option value="OUTROS" {{ $patrimonio->categoria == 'OUTROS' ? 'selected' : '' }}>OUTROS</option>
                                </select>
                                <div class="form-help-text">
                                    Categoria do equipamento
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Atribuição e Status -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-person-gear me-2"></i>
                        Atribuição e Status
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="proprietario_atual_id" class="form-label">Proprietário Atual</label>
                            <select class="form-select form-select-custom" id="proprietario_atual_id" name="proprietario_atual_id">
                                <option value="">Selecione o proprietário...</option>
                                @foreach($proprietarios as $proprietario)
                                    <option value="{{ $proprietario->id }}" {{ $patrimonio->proprietario_atual_id == $proprietario->id ? 'selected' : '' }}>
                                        {{ $proprietario->nome }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-help-text">
                                Proprietário atual do equipamento
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label required-field">Status</label>
                            <select class="form-select form-select-custom" id="status" name="status" required 
                                    {{ $patrimonio->esta_em_manutencao_automatica ? 'disabled' : '' }}>
                                <option value="ATIVO" {{ $patrimonio->status == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                                <option value="INATIVO" {{ $patrimonio->status == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
                                <option value="MANUTENCAO" {{ $patrimonio->status == 'MANUTENCAO' ? 'selected' : '' }}>Manutenção</option>
                            </select>
                            
                            @if($patrimonio->esta_em_manutencao_automatica)
                                <div class="maintenance-alert mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <small>
                                        <strong>Status automático:</strong> Em manutenção 
                                        ({{ $patrimonio->chamadosAtivos()->count() }} chamado(s) ativo(s))
                                    </small>
                                    <input type="hidden" name="status" value="MANUTENCAO">
                                </div>
                            @else
                                <div class="form-help-text">
                                    Status atual do equipamento no sistema
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Informações do Sistema -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-clock-history me-2"></i>
                        Informações do Sistema
                    </h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Data de Cadastro</label>
                            <div class="current-value-badge">
                                <i class="bi bi-calendar-plus me-1"></i>
                                {{ $patrimonio->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Última Atualização</label>
                            <div class="current-value-badge">
                                <i class="bi bi-arrow-clockwise me-1"></i>
                                {{ $patrimonio->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Botões de Ação -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('patrimonios.index', ['tipo' => $patrimonio->tipo]) }}" class="btn btn-outline-secondary-custom">
                                <i class="bi bi-x-circle me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-warning-custom">
                                <i class="bi bi-check-circle me-1"></i> Atualizar Patrimônio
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
        // Foco automático no primeiro campo editável
        document.getElementById('marca_modelo').focus();
        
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

        // Desabilitar campo de status se estiver em manutenção automática
        const statusSelect = document.getElementById('status');
        const maintenanceAlert = document.querySelector('.maintenance-alert');
        
        if (maintenanceAlert && statusSelect) {
            statusSelect.disabled = true;
        }

        // Validar formulário antes de enviar
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            let isValid = true;
            requiredFields.forEach(field => {
                if (!field.value) {
                    field.classList.add('is-invalid');
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Por favor, preencha todos os campos obrigatórios.');
            }
        });
    });
</script>
@endsection