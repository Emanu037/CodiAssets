@extends('layouts.app')

@section('title', 'Cadastrar Escola')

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
        margin-bottom: 0.25rem;
        color: var(--gray-800);
        font-size: 1.5rem;
    }
    
    .page-subtitle {
        color: var(--gray-500);
        font-size: 0.9rem;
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
    
    .form-control-lg {
        font-size: 1.1rem;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid var(--gray-300);
        color: var(--gray-800);
        transition: all 0.2s;
    }
    
    .form-control-lg:focus {
        border-color: var(--gray-500);
        box-shadow: 0 0 0 0.2rem rgba(107, 114, 128, 0.15);
    }
    
    .form-control-lg.is-invalid {
        border-color: var(--danger-color);
        box-shadow: 0 0 0 0.2rem rgba(239, 68, 68, 0.15);
    }
    
    .form-label {
        font-weight: 500;
        color: var(--gray-700);
        margin-bottom: 0.5rem;
    }
    
    .form-text {
        font-size: 0.875rem;
        color: var(--gray-500);
        margin-top: 0.25rem;
    }
    
    .btn-outline-secondary {
        border: 1px solid var(--gray-400);
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: var(--gray-600);
        background-color: transparent;
    }
    
    .btn-outline-secondary:hover {
        background-color: var(--gray-600);
        color: white;
        transform: translateY(-1px);
        border-color: var(--gray-600);
    }
    
    .btn-success {
        background-color: var(--success-color);
        border: none;
        border-radius: 6px;
        padding: 0.75rem 1.5rem;
        font-weight: 500;
        transition: all 0.3s;
        color: white;
    }
    
    .btn-success:hover {
        background-color: #0da271;
        color: white;
        transform: translateY(-1px);
    }
    
    .alert-danger {
        background-color: #fee2e2;
        border-color: #fecaca;
        color: #991b1b;
        border-radius: 8px;
    }
    
    .alert-info {
        background-color: #dbeafe;
        border-color: #bfdbfe;
        color: #1e40af;
        border-radius: 8px;
    }
    
    .alert-heading {
        color: var(--gray-800);
        font-weight: 600;
    }
    
    .info-card {
        border-left: 4px solid var(--gray-500);
        border: 1px solid var(--gray-200);
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .btn-outline-secondary, .btn-success {
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .d-md-flex {
            flex-direction: column;
        }
        
        .me-md-2 {
            margin-right: 0 !important;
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
                    Cadastrar Nova Escola
                </h1>
                <p class="page-subtitle mb-0">
                    Preencha os dados abaixo para cadastrar uma nova escola
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('escolas.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Voltar para Lista
                </a>
            </div>
        </div>
    </div>

    <!-- Formulário de Cadastro -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-main mb-4">
                <div class="card-header card-header-custom">
                    <h5 class="mb-0 fw-medium">
                        
                        Informações da Escola
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div>
                                    <strong>Ops!</strong> Houve alguns problemas com o cadastro:
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('escolas.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-4">
                                    <label for="nome" class="form-label">
                                        Nome da Escola <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control form-control-lg @error('nome') is-invalid @enderror" 
                                           id="nome" 
                                           name="nome" 
                                           value="{{ old('nome') }}" 
                                           placeholder="Digite o nome completo da escola"
                                           required
                                           autofocus>
                                    @error('nome')
                                        <div class="invalid-feedback">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <div class="form-text">
                                        Exemplo: Escola Municipal Professor João Silva
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <a href="{{ route('escolas.index') }}" class="btn btn-outline-secondary me-md-2">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Cadastrar Escola
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Card de Informações -->
            <div class="card card-main info-card">
                <div class="card-header card-header-custom">
                    <h6 class="mb-0 fw-medium">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações Importantes
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info mb-0">
                        <h6 class="alert-heading mb-3">Sobre o cadastro de escolas:</h6>
                        <ul class="mb-0 ps-3">
                            <li>O nome da escola deve ser único no sistema</li>
                            <li>Após cadastrar a escola, poderá adicionar turmas</li>
                            
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Foco automático no campo nome
        document.getElementById('nome').focus();
        
        // Validação em tempo real
        const nomeInput = document.getElementById('nome');
        if (nomeInput) {
            nomeInput.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        }
    });
</script>
@endsection