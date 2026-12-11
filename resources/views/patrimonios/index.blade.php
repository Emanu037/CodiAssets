@extends('layouts.app')

@section('title', 'Patrimônios - ' . ($tipo == 'notebook' ? 'Notebooks' : 'Outros Equipamentos'))

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-pc-display me-2"></i>
            Gestão de Patrimônios
        </h2>
        <p class="text-muted small mb-0">
            {{ $tipo == 'notebook' ? 'Notebooks' : 'Outros Equipamentos' }}
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('patrimonios.create', ['tipo' => $tipo]) }}" class="btn btn-primary btn-custom-accent">
            <i class="bi bi-plus-circle"></i> Novo Patrimônio
        </a>
    </div>
</div>

<!-- Barra de Pesquisa e Filtros -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('patrimonios.index') }}" id="filterForm">
            <input type="hidden" name="tipo" value="{{ $tipo }}" id="tipoInput">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('patrimonios.index', ['tipo' => 'notebook'] + request()->except('tipo', 'page')) }}" 
                           class="btn {{ $tipo == 'notebook' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Notebooks
                        </a>
                        <a href="{{ route('patrimonios.index', ['tipo' => 'outros_equipamentos'] + request()->except('tipo', 'page')) }}" 
                           class="btn {{ $tipo == 'outros_equipamentos' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Outros
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por número, modelo, service tag..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-select">
                        <option value="">Todos os status</option>
                        <option value="ATIVO" {{ request('status') == 'ATIVO' ? 'selected' : '' }}>Ativo</option>
                        <option value="INATIVO" {{ request('status') == 'INATIVO' ? 'selected' : '' }}>Inativo</option>
                        <option value="EM_MANUTENCAO" {{ request('status') == 'EM_MANUTENCAO' ? 'selected' : '' }}>Em Manutenção</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn btn-outline-primary-custom w-100" type="submit">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'status']))
            <div class="row mt-2">
                <div class="col-md-12">
                    <a href="{{ route('patrimonios.index', ['tipo' => $tipo]) }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x"></i> Limpar filtros
                    </a>
                </div>
            </div>
            @endif
        </form> 
    </div>
    <div class="col-md-4 text-end">
        <div class="text-muted small">
            @if($patrimonios->total() > 0)
                Exibindo {{ $patrimonios->count() }} de {{ $patrimonios->total() }} registros
                (Página {{ $patrimonios->currentPage() }} de {{ $patrimonios->lastPage() }})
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

<!-- Tabela sem altura fixa -->
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0 custom-grid-table">
                <thead>
                    <tr>
                        <th width="10%"><i class="bi bi-hash"></i> Número</th>
                        @if($tipo == 'notebook')
                            <th width="15%"><i class="bi bi-tag"></i> Service Tag</th>
                            <th width="25%"><i class="bi bi-pc"></i> Marca/Modelo</th>
                        @else
                            <th width="15%"><i class="bi bi-grid"></i> Categoria</th>
                            <th width="25%"><i class="bi bi-pc"></i> Marca/Modelo</th>
                        @endif
                        <th width="25%"><i class="bi bi-person"></i> Proprietário</th>
                        <th width="15%"><i class="bi bi-info-circle"></i> Status</th>
                        <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patrimonios as $patrimonio)
                        <tr>
                            <td><strong>{{ $patrimonio->numero }}</strong></td>
                            
                            @if($tipo == 'notebook')
                                <td>
                                    @if($patrimonio->service_tag)
                                        <span class="badge bg-light text-dark fw-normal">
                                            {{ $patrimonio->service_tag }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span title="{{ $patrimonio->marca_modelo }}">
                                        {{ Str::limit($patrimonio->marca_modelo, 25) }}
                                    </span>
                                </td>
                            @else
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $patrimonio->categoria ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    <span title="{{ $patrimonio->marca_modelo }}">
                                        {{ Str::limit($patrimonio->marca_modelo, 25) }}
                                    </span>
                                </td>
                            @endif
                            
                            <td>
                                @if($patrimonio->proprietarioAtual)
                                    <span class="text-dark fw-semibold">
                                        {{ $patrimonio->proprietarioAtual->nome }}
                                    </span>
                                @else
                                    <span class="text-muted">Não atribuído</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'ATIVO' => 'success',
                                        'INATIVO' => 'danger',
                                        'EM_MANUTENCAO' => 'warning'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$patrimonio->status] ?? 'secondary' }}">
                                    {{ str_replace('_', ' ', $patrimonio->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botão Visualizar - Ciano -->
                                    <a href="{{ route('patrimonios.show', $patrimonio->numero) }}" 
                                       class="btn btn-sm btn-outline-cyan" title="Visualizar detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Botão Editar - Azul Médio -->
                                    <a href="{{ route('patrimonios.edit', $patrimonio->numero) }}" 
                                       class="btn btn-sm btn-outline-medium-blue" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <!-- Botão Excluir - Vermelho -->
                                    <form action="{{ route('patrimonios.destroy', $patrimonio->numero) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Tem certeza que deseja excluir o patrimônio {{ $patrimonio->numero }}?')"
                                                title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $tipo == 'notebook' ? 6 : 6 }}" class="text-center text-muted py-4 border-0">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Nenhum patrimônio encontrado.</p>
                                @if(request()->anyFilled(['search', 'status']))
                                    
                                @else
                                    <a href="{{ route('patrimonios.create', ['tipo' => $tipo]) }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-plus-circle"></i> Adicionar Primeiro Patrimônio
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
    @if($patrimonios->hasPages())
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0 small text-muted">
                    Mostrando {{ $patrimonios->firstItem() ?? 0 }} a {{ $patrimonios->lastItem() ?? 0 }} de {{ $patrimonios->total() }} resultados
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 justify-content-center">
                        <!-- Previous Page Link -->
                        @php
                            $queryParams = request()->except('page');
                            $queryParams['tipo'] = $tipo;
                        @endphp
                        
                        <li class="page-item {{ $patrimonios->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $patrimonios->previousPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Anterior</span>
                            </a>
                        </li>

                        <!-- Pagination Elements -->
                        @php
                            $start = max(1, $patrimonios->currentPage() - 2);
                            $end = min($patrimonios->lastPage(), $start + 4);
                            $start = max(1, $end - 4);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $patrimonios->url(1) }}&{{ http_build_query($queryParams) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if($page == $patrimonios->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link page-link-active-custom">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $patrimonios->url($page) }}&{{ http_build_query($queryParams) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $patrimonios->lastPage())
                            @if($end < $patrimonios->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $patrimonios->url($patrimonios->lastPage()) }}&{{ http_build_query($queryParams) }}">{{ $patrimonios->lastPage() }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link -->
                        <li class="page-item {{ !$patrimonios->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $patrimonios->nextPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Next">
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

    /* Removendo altura fixa e barra de rolagem interna */
    .table-responsive {
        overflow-x: auto;
        min-height: 400px; /* Altura mínima para visualização */
    }
    
    /* Cabeçalho da página */
    .page-title-custom {
        color: var(--color-primary-dark) !important;
    }

    /* Novo Patrimônio Botão (Amarelo/Ouro) */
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

    /* Botão de Filtrar (Outline Azul Petróleo) */
    .btn-outline-primary-custom {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        background-color: var(--color-primary-dark) !important;
        color: white !important;
    }

    /* Botões de toggle Notebooks/Outros */
    .btn-group .btn {
        transition: all 0.2s ease-in-out;
        font-weight: 500;
    }
    
    .btn-group .btn-outline-primary {
        color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
    }
    
    .btn-group .btn-outline-primary:hover {
        background-color: rgba(2, 62, 85, 0.1) !important;
    }
    
    .btn-group .btn-primary {
        background-color: var(--color-primary-dark) !important;
        border-color: var(--color-primary-dark) !important;
        color: white !important;
    }

    /* Tabela com grade (mesmo estilo do chamados) */
    .custom-grid-table th, 
    .custom-grid-table td {
        vertical-align: middle;
        border: 1px solid var(--color-light-gray) !important; 
        padding: 0.75rem;
    }
    
    .custom-grid-table {
        border: none !important;
        margin-bottom: 0;
    }
    
    .custom-grid-table thead th {
        background-color: #f8f9fa; 
        color: var(--color-primary-dark); 
        font-weight: 600;
        border-bottom: 2px solid var(--color-light-gray) !important;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    /* Cores dos botões de ação na tabela (mesmas do chamados) */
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
    
    /* Paginação customizada (mesma do chamados) */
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
    
    /* Garantir que o card ocupe altura adequada */
    .card {
        display: flex;
        flex-direction: column;
        height: auto;
        min-height: 500px;
    }
    
    .card-body {
        flex: 1;
        min-height: 300px;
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
            font-size: 0.875rem;
        }
        
        .btn-group {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        /* Ajuste para os botões de toggle em mobile */
        .btn-group[role="group"] {
            display: flex !important;
        }
        
        .btn-group[role="group"] .btn {
            flex: 1;
            min-width: 80px;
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
@endsection