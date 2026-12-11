@extends('layouts.app')

@section('title', 'Abrir Chamado')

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
        border-left: 4px solid var(--accent-color);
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
    
    .patrimonio-info {
        background-color: var(--gray-50);
        border: 1px solid var(--gray-200);
        border-radius: 6px;
        padding: 1rem;
        margin-top: 0.5rem;
    }
    
    .patrimonio-info h6 {
        color: var(--gray-700);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .patrimonio-info p {
        color: var(--gray-600);
        margin-bottom: 0.25rem;
        font-size: 0.85rem;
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
                    Abrir Novo Chamado
                </h1>
                <p class="page-subtitle mb-0">
                    Preencha os dados abaixo para abrir um novo chamado de suporte
                </p>
            </div>
        </div>
    </div>

    <!-- Formulário -->
    <div class="card card-main">
        <div class="card-header card-header-custom">
            <h5 class="mb-0 fw-medium">
                <i class="bi bi-ticket-detailed me-2"></i>
                Dados do Chamado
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

            <form method="POST" action="{{ route('chamados.store') }}" id="chamadoForm">
                @csrf

                <!-- Informações do Patrimônio -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-pc-display me-2"></i>
                        Informações do Patrimônio
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="patrimonio_input" class="form-label required-field">
                                <i class="bi bi-hash me-1"></i>Número do Patrimônio
                            </label>
                            <input type="text" class="form-control form-control-custom @error('patrimonio_numero') is-invalid @enderror"
                                   id="patrimonio_input" name="patrimonio_input"
                                   list="patrimonioOptions" autocomplete="off"
                                   value="{{ old('patrimonio_input') }}"
                                   placeholder="Digite o número ou modelo do patrimônio" required>
                            <input type="hidden" id="patrimonio_numero" name="patrimonio_numero" value="{{ old('patrimonio_numero') }}">
                            <datalist id="patrimonioOptions">
                                @foreach($patrimonios as $patrimonio)
                                    <option value="{{ $patrimonio->numero }}" 
                                            data-numero="{{ $patrimonio->numero }}"
                                            data-modelo="{{ $patrimonio->marca_modelo }}"
                                            data-proprietario-id="{{ $patrimonio->proprietario_atual_id }}"
                                            data-proprietario-nome="{{ $patrimonio->proprietarioAtual->nome ?? 'Não atribuído' }}"
                                            data-telefone="{{ $patrimonio->proprietarioAtual->telefone ?? '' }}"
                                            data-tipo="{{ $patrimonio->tipo }}">
                                        {{ $patrimonio->numero }} - {{ $patrimonio->marca_modelo }}
                                    </option>
                                @endforeach
                            </datalist>
                            @error('patrimonio_numero')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Digite para ver as opções de patrimônio
                            </div>
                            
                            <!-- Informações do patrimônio selecionado -->
                            <div id="patrimonioInfo" class="patrimonio-info" style="display: none;">
                                <h6 class="mb-2">
                                    <i class="bi bi-info-circle me-1"></i>Informações do Patrimônio
                                </h6>
                                <p class="mb-1"><strong>Modelo:</strong> <span id="infoModelo"></span></p>
                                <p class="mb-1"><strong>Tipo:</strong> <span id="infoTipo"></span></p>
                                <p class="mb-1"><strong>Proprietário:</strong> <span id="infoProprietario"></span></p>
                                <p class="mb-0"><strong>Telefone:</strong> <span id="infoTelefone"></span></p>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="proprietario_input" class="form-label required-field">
                                <i class="bi bi-person me-1"></i>Proprietário
                            </label>
                            <input type="text" class="form-control form-control-custom @error('proprietario_id') is-invalid @enderror"
                                   id="proprietario_input" name="proprietario_input"
                                   value="{{ old('proprietario_input') }}"
                                   placeholder="Será preenchido automaticamente" readonly>
                            <input type="hidden" id="proprietario_id" name="proprietario_id" value="{{ old('proprietario_id') }}">
                            @error('proprietario_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Preenchido automaticamente ao selecionar o patrimônio
                            </div>
                        </div>
                    </div>

                    <!-- Campo de Telefone Adicionado -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefone" class="form-label">
                                <i class="bi bi-telephone me-1"></i>Telefone para Contato
                            </label>
                            <input type="text" class="form-control form-control-custom @error('telefone') is-invalid @enderror"
                                   id="telefone" name="telefone" value="{{ old('telefone') }}"
                                   placeholder="Digite o telefone para contato">
                            @error('telefone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Telefone para contato sobre o chamado
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detalhes do Chamado -->
                <div class="form-section">
                    <h6 class="form-section-title">
                        <i class="bi bi-card-text me-2"></i>
                        Detalhes do Chamado
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="titulo" class="form-label required-field">
                                <i class="bi bi-card-heading me-1"></i>Título do Chamado
                            </label>
                            <input type="text" class="form-control form-control-custom @error('titulo') is-invalid @enderror"
                                   id="titulo" name="titulo" value="{{ old('titulo') }}" 
                                   placeholder="Digite um título descritivo para o chamado" required maxlength="255">
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Descreva brevemente o problema
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="descricao" class="form-label required-field">
                                <i class="bi bi-text-paragraph me-1"></i>Descrição Detalhada
                            </label>
                            <textarea class="form-control form-control-custom @error('descricao') is-invalid @enderror" 
                                      id="descricao" name="descricao" rows="5" 
                                      placeholder="Descreva detalhadamente o problema ou solicitação..." required>{{ old('descricao') }}</textarea>
                            @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Inclua todos os detalhes relevantes para o suporte
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label required-field">
                                <i class="bi bi-info-circle me-1"></i>Status
                            </label>
                            <select class="form-select form-select-custom @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">Selecione o status</option>
                                <option value="ABERTO" {{ old('status', 'ABERTO') == 'ABERTO' ? 'selected' : '' }}>Aberto</option>
                                <option value="EM_ANDAMENTO" {{ old('status') == 'EM_ANDAMENTO' ? 'selected' : '' }}>Em Andamento</option>
                                <option value="AGUARDANDO_RETORNO" {{ old('status') == 'AGUARDANDO_RETORNO' ? 'selected' : '' }}>Aguardando Retorno</option>
                                <option value="RESOLVIDO" {{ old('status') == 'RESOLVIDO' ? 'selected' : '' }}>Resolvido</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Situação inicial do chamado
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="data_abertura" class="form-label required-field">
                                <i class="bi bi-calendar me-1"></i>Data de Abertura
                            </label>
                            <input type="datetime-local" class="form-control form-control-custom @error('data_abertura') is-invalid @enderror"
                                   id="data_abertura" name="data_abertura" 
                                   value="{{ old('data_abertura', now()->format('Y-m-d\TH:i')) }}" required>
                            @error('data_abertura')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-help-text">
                                Data e hora do registro do chamado
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botões de Ação -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('chamados.index') }}" class="btn btn-outline-secondary-custom">
                                <i class="bi bi-x-circle me-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success-custom">
                                <i class="bi bi-check-circle me-1"></i> Abrir Chamado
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
    const patrimonioInput = document.getElementById('patrimonio_input');
    const patrimonioHidden = document.getElementById('patrimonio_numero');
    const proprietarioInput = document.getElementById('proprietario_input');
    const proprietarioHidden = document.getElementById('proprietario_id');
    const telefoneInput = document.getElementById('telefone');
    const patrimonioDatalist = document.getElementById('patrimonioOptions');
    const patrimonioInfo = document.getElementById('patrimonioInfo');
    const infoModelo = document.getElementById('infoModelo');
    const infoTipo = document.getElementById('infoTipo');
    const infoProprietario = document.getElementById('infoProprietario');
    const infoTelefone = document.getElementById('infoTelefone');
    const form = document.getElementById('chamadoForm');

    // Função para atualizar os campos baseados no patrimônio selecionado
    function atualizarCamposPorPatrimonio(patrimonioNumero) {
        let patrimonioEncontrado = null;

        // Buscar o patrimônio no datalist
        for (const option of patrimonioDatalist.options) {
            if (option.value === patrimonioNumero) {
                patrimonioEncontrado = {
                    numero: option.getAttribute('data-numero'),
                    modelo: option.getAttribute('data-modelo'),
                    proprietarioId: option.getAttribute('data-proprietario-id'),
                    proprietarioNome: option.getAttribute('data-proprietario-nome'),
                    telefone: option.getAttribute('data-telefone'),
                    tipo: option.getAttribute('data-tipo')
                };
                break;
            }
        }

        if (patrimonioEncontrado) {
            // Atualizar campos hidden
            patrimonioHidden.value = patrimonioEncontrado.numero;
            
            // Atualizar proprietário
            if (patrimonioEncontrado.proprietarioId && patrimonioEncontrado.proprietarioId !== 'null') {
                proprietarioInput.value = patrimonioEncontrado.proprietarioNome;
                proprietarioHidden.value = patrimonioEncontrado.proprietarioId;
            } else {
                proprietarioInput.value = 'Não atribuído';
                proprietarioHidden.value = '';
            }
            
            // Preencher telefone se existir no proprietário
            if (patrimonioEncontrado.telefone) {
                telefoneInput.value = patrimonioEncontrado.telefone;
            }

            // Mostrar informações do patrimônio
            infoModelo.textContent = patrimonioEncontrado.modelo;
            infoTipo.textContent = patrimonioEncontrado.tipo === 'notebook' ? 'Notebook' : 'Outro Equipamento';
            infoProprietario.textContent = patrimonioEncontrado.proprietarioNome;
            infoTelefone.textContent = patrimonioEncontrado.telefone || 'Não informado';
            patrimonioInfo.style.display = 'block';
            
            // Adicionar classe de sucesso visual
            patrimonioInput.classList.remove('is-invalid');
            patrimonioInput.classList.add('is-valid');
        } else {
            // Limpar campos se patrimônio não for encontrado
            patrimonioHidden.value = '';
            proprietarioInput.value = '';
            proprietarioHidden.value = '';
            // Não limpar telefone manual para permitir edição
            patrimonioInfo.style.display = 'none';
            patrimonioInput.classList.remove('is-valid');
        }
    }

    // Event listeners para o campo de patrimônio
    if (patrimonioInput && patrimonioHidden && patrimonioDatalist) {
        patrimonioInput.addEventListener('input', function() {
            const inputValue = this.value.trim();
            
            if (inputValue) {
                atualizarCamposPorPatrimonio(inputValue);
            } else {
                // Limpar campos se input estiver vazio
                patrimonioHidden.value = '';
                proprietarioInput.value = '';
                proprietarioHidden.value = '';
                patrimonioInfo.style.display = 'none';
                patrimonioInput.classList.remove('is-valid', 'is-invalid');
            }
        });

        patrimonioInput.addEventListener('change', function() {
            const inputValue = this.value.trim();
            
            if (!inputValue) {
                patrimonioHidden.value = '';
                proprietarioInput.value = '';
                proprietarioHidden.value = '';
                patrimonioInfo.style.display = 'none';
                patrimonioInput.classList.remove('is-valid', 'is-invalid');
            } else {
                // Forçar validação ao sair do campo
                atualizarCamposPorPatrimonio(inputValue);
                
                // Se não encontrou correspondência exata, limpar
                if (!patrimonioHidden.value) {
                    this.value = '';
                    alert('Patrimônio não encontrado. Por favor, selecione uma opção da lista.');
                    this.focus();
                    this.classList.add('is-invalid');
                }
            }
        });
        
        // Limpar validação ao focar
        patrimonioInput.addEventListener('focus', function() {
            this.classList.remove('is-invalid');
        });
    }

    // Validação do formulário
    if (form) {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Validação do patrimônio
            if (!patrimonioHidden.value) {
                isValid = false;
                patrimonioInput.classList.add('is-invalid');
                alert('Por favor, selecione um patrimônio válido da lista.');
                patrimonioInput.focus();
            }
            
            // Validação do proprietário
            if (!proprietarioHidden.value) {
                isValid = false;
                alert('O patrimônio selecionado não possui um proprietário atribuído. Por favor, atribua um proprietário ao patrimônio primeiro.');
                patrimonioInput.focus();
            }
            
            // Validação de campos obrigatórios
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                // Scroll para o primeiro erro
                const firstError = form.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    }

    // Preencher data atual se estiver vazia
    const dataAbertura = document.getElementById('data_abertura');
    if (dataAbertura && !dataAbertura.value) {
        dataAbertura.value = new Date().toISOString().slice(0, 16);
    }

    // Preencher campos se vier com valores old
    if ('{{ old('patrimonio_numero') }}') {
        patrimonioInput.value = '{{ old('patrimonio_input') }}';
        atualizarCamposPorPatrimonio('{{ old('patrimonio_input') }}');
    }
    
    // Validação em tempo real para campos obrigatórios
    const requiredFields = document.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', function() {
            if (!this.value.trim()) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
        
        field.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            }
        });
    });
    
    // Foco automático no primeiro campo
    setTimeout(() => {
        patrimonioInput.focus();
    }, 100);
    
    // Máscara para telefone (opcional)
    telefoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        if (value.length > 11) {
            value = value.substring(0, 11);
        }
        
        if (value.length <= 10) {
            value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
        } else {
            value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
        
        e.target.value = value;
    });
});
</script>
@endsection