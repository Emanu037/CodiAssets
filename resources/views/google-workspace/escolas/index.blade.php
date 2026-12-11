@extends('layouts.app')

@section('title', 'Escolas')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
           
            Gestão de Escolas
        </h2>
        <p class="text-muted small mb-0">
            Google Workspace - Escolas cadastradas
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('escolas.create') }}" class="btn btn-primary btn-custom-accent">
            <i class="bi bi-plus-circle"></i> Nova Escola
        </a>
    </div>
</div>

<!-- Barra de Pesquisa -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('escolas.index') }}">
            <div class="row">
                <div class="col-md-8 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por nome da escola..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn btn-outline-primary-custom w-100" type="submit">
                        <i class="bi bi-search"></i> Buscar
                    </button>
                </div>
                @if(request('search'))
                <div class="col-md-2 mb-2">
                    <a href="{{ route('escolas.index') }}" class="btn btn-outline-danger w-100">
                        <i class="bi bi-x"></i> Limpar
                    </a>
                </div>
                @endif
            </div>
        </form> 
    </div>
    <div class="col-md-4 text-end">
        <div class="text-muted small">
            @if($escolas->count() > 0)
                Exibindo {{ $escolas->count() }} registros
                @if(property_exists($escolas, 'total') && $escolas->total() > $escolas->count())
                    de {{ $escolas->total() }} 
                    (Página {{ $escolas->currentPage() }} de {{ $escolas->lastPage() }})
                @endif
            @endif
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Tabela com bordas de grade e rolagem -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-container" style="max-height: 60vh; overflow-y: auto;">
            <table class="table table-striped table-hover mb-0 custom-grid-table">
                <thead class="sticky-header">
                    <tr>
                        <th width="8%"><i class="bi bi-hash"></i> ID</th>
                        <th width="40%"></i> Nome da Escola</th>
                        <th width="15%" class="text-center"><i class="bi bi-people"></i> Turmas</th>
                        <th width="20%"><i class="bi bi-calendar"></i> Data de Cadastro</th>
                        <th width="17%"><i class="bi bi-gear"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($escolas as $escola)
                        <tr>
                            <td>
                                <strong>#{{ $escola->id }}</strong>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">
                                    {{ $escola->nome }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($escola->turmas_count > 0)
                                    <span class="badge bg-success rounded-pill">
                                        {{ $escola->turmas_count }} turma(s)
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        Sem turmas
                                    </span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $escola->created_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botão Visualizar - Ciano -->
                                    <a href="{{ route('escolas.show', $escola) }}" 
                                       class="btn btn-sm btn-outline-cyan" title="Visualizar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Botão Editar - Azul Médio -->
                                    <a href="{{ route('escolas.edit', $escola) }}" 
                                       class="btn btn-sm btn-outline-medium-blue" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <!-- Botão Excluir - Vermelho -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger" 
                                            title="Excluir"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#deleteModal{{ $escola->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>

                                <!-- Modal de Confirmação de Exclusão -->
                                <div class="modal fade" id="deleteModal{{ $escola->id }}" tabindex="-1">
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4 border-0">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Nenhuma escola encontrada.</p>
                                @if(request('search'))
                                    <a href="{{ route('escolas.index') }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-arrow-left"></i> Ver todas as escolas
                                    </a>
                                @else
                                    <a href="{{ route('escolas.create') }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-plus-circle"></i> Cadastrar Primeira Escola
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Paginação -->
    @if(method_exists($escolas, 'hasPages') && $escolas->hasPages())
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0 small text-muted">
                    @if(method_exists($escolas, 'total'))
                        Mostrando {{ $escolas->firstItem() ?? 0 }} a {{ $escolas->lastItem() ?? 0 }} de {{ $escolas->total() }} resultados
                    @else
                        Mostrando {{ $escolas->count() }} resultados
                    @endif
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 justify-content-center">
                        <!-- Previous Page Link -->
                        <li class="page-item {{ $escolas->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $escolas->previousPageUrl() }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Anterior</span>
                            </a>
                        </li>

                        <!-- Pagination Elements -->
                        @php
                            $start = max(1, $escolas->currentPage() - 2);
                            $end = min($escolas->lastPage(), $start + 4);
                            $start = max(1, $end - 4);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $escolas->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if($page == $escolas->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link page-link-active-custom">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $escolas->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $escolas->lastPage())
                            @if($end < $escolas->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $escolas->url($escolas->lastPage()) }}">{{ $escolas->lastPage() }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link -->
                        <li class="page-item {{ !$escolas->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $escolas->nextPageUrl() }}" aria-label="Next">
                                <span aria-hidden="true">Próximo &raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    @endif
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

    .table-container {
        overflow-x: auto;
    }
    
    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

    /* Nova Escola Botão (Amarelo/Ouro) */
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

    /* Botão de Buscar (Outline Azul Petróleo) */
    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
        color: white !important;
    }

    /* Tabela com grade (mesmo estilo dos outros índices) */
    .custom-grid-table th, 
    .custom-grid-table td {
        vertical-align: middle;
        border: 1px solid var(--color-light-gray) !important; 
        padding: 0.75rem;
    }
    
    .custom-grid-table {
        border: none !important;
    }
    
    .sticky-header {
        position: sticky;
        top: 0;
        z-index: 10;
        background-color: #f8f9fa;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .custom-grid-table thead th {
        background-color: #f8f9fa; 
        color: var(--color-primary-dark); 
        font-weight: 600;
        border-bottom: 2px solid var(--color-light-gray) !important;
    }

    /* Cores dos botões de ação na tabela (mesmas dos outros índices) */
    .btn-outline-cyan {
        color: var(--color-secondary-light) !important;
        border-color: var(--color-secondary-light) !important;
    }
    .btn-outline-cyan:hover {
        background-color: var(--color-secondary-light) !important;
        color: white !important;
    }

    .btn-outline-medium-blue {
        color: var(--color-primary-medium) !important;
        border-color: var(--color-primary-medium) !important;
    }
    .btn-outline-medium-blue:hover {
        background-color: var(--color-primary-medium) !important;
        color: white !important;
    }
    
    /* Botão excluir */
    .btn-outline-danger {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    .btn-outline-danger:hover {
        background-color: #dc3545 !important;
        color: white !important;
    }
    
    /* Hover das linhas da tabela */
    .custom-grid-table tbody tr:hover {
        background-color: #f4f6f7 !important;
    }
    
    /* Paginação customizada (mesma dos outros índices) */
    .page-link {
        color: var(--color-dark-text);
        border: 1px solid var(--color-light-gray);
        padding: 0.5rem 0.75rem;
    }
    
    .page-link-active-custom {
        background-color: var(--color-primary-dark) !important; 
        border-color: var(--color-primary-dark) !important;
        color: white !important;
    }
    
    .page-link:hover {
        color: var(--color-primary-dark);
        background-color: #e9ecef;
        border-color: var(--color-light-gray);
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
    
    /* Card de Ações Rápidas */
    .card {
        border: 1px solid var(--color-light-gray);
        border-radius: 0.375rem;
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
        border-bottom: 1px solid var(--color-light-gray);
    }
    
    /* Botões do card de ações rápidas */
    .btn-outline-primary-custom.btn-lg {
        padding: 0.75rem;
        font-size: 1rem;
        border-width: 1px;
    }
    
    /* Media queries para responsividade */
    @media (max-width: 768px) {
        .card-footer > div {
            flex-direction: column;
            text-align: center;
        }
        
        .pagination {
            margin-top: 10px;
            flex-wrap: wrap;
        }
        
        .custom-grid-table th, .custom-grid-table td {
            font-size: 0.875rem;
            padding: 0.5rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        
        .btn-group {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        /* Ajustes para o card de ações rápidas em mobile */
        .btn-outline-primary-custom.btn-lg {
            padding: 0.5rem;
            font-size: 0.9rem;
        }
        
        .d-grid.gap-2 {
            gap: 0.5rem !important;
        }
    }
    
    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
            gap: 0.25rem;
        }
        
        .btn-group .btn {
            margin: 0;
            width: 100%;
        }
    }
</style>

<script>
    // Inicializar modais do Bootstrap
    document.addEventListener('DOMContentLoaded', function() {
        // Os modais são inicializados automaticamente pelo Bootstrap
        // mas podemos adicionar comportamentos extras se necessário
        
        // Focar no campo de busca se houver pesquisa
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput && !searchInput.value) {
            searchInput.focus();
        }
    });
</script>
@endsection