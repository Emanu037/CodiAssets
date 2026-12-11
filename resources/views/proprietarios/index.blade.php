@extends('layouts.app')

@section('title', 'Proprietários - ' . ($tipo == 'professor' ? 'Professores' : 'Unidades de Ensino'))

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-people-fill me-2"></i>
            Gestão de Proprietários
        </h2>
        <p class="text-muted small mb-0">
            {{ $tipo == 'professor' ? 'Professores' : 'Unidades de Ensino' }}
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('proprietarios.create', ['tipo' => $tipo]) }}" class="btn btn-primary btn-custom-accent">
            <i class="bi bi-plus-circle"></i> Novo Proprietário
        </a>
    </div>
</div>

<!-- Barra de Pesquisa e Filtros -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('proprietarios.index') }}">
            <input type="hidden" name="tipo" value="{{ $tipo }}">
            <div class="row">
                <div class="col-md-3 mb-2">
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('proprietarios.index', ['tipo' => 'professor'] + request()->except('tipo', 'page')) }}" 
                           class="btn {{ $tipo == 'professor' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Professores
                        </a>
                        <a href="{{ route('proprietarios.index', ['tipo' => 'estabelecimento'] + request()->except('tipo', 'page')) }}" 
                           class="btn {{ $tipo == 'estabelecimento' ? 'btn-primary' : 'btn-outline-primary' }}">
                            Unidades
                        </a>
                    </div>
                </div>
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por nome, matrícula..." 
                        value="{{ request('search') }}">
                </div>
                @if($tipo == 'professor')
                <div class="col-md-2 mb-2">
                    <select name="situacao" class="form-select">
                        <option value="">Todos os status</option>
                        <option value="ativo" {{ request('situacao') == 'ativo' ? 'selected' : '' }}>Ativo</option>
                        <option value="inativo" {{ request('situacao') == 'inativo' ? 'selected' : '' }}>Inativo</option>
                    </select>
                </div>
                @endif
                <div class="col-md-2 mb-2">
                    <button class="btn btn-outline-primary-custom w-100" type="submit">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'situacao']))
            <div class="row mt-2">
                <div class="col-md-12">
                    <a href="{{ route('proprietarios.index', ['tipo' => $tipo]) }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x"></i> Limpar filtros
                    </a>
                </div>
            </div>
            @endif
        </form> 
    </div>
    <div class="col-md-4 text-end">
        <div class="text-muted small">
            @if($proprietarios->total() > 0)
                Exibindo {{ $proprietarios->count() }} de {{ $proprietarios->total() }} registros
                (Página {{ $proprietarios->currentPage() }} de {{ $proprietarios->lastPage() }})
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
                    @if($tipo == 'professor')
                        <tr>
                            <th width="30%"><i class="bi bi-person"></i> Nome</th>
                            <th width="15%"><i class="bi bi-card-text"></i> Matrícula</th>
                            <th width="30%"><i class="bi bi-geo-alt"></i> Lotação</th>
                            <th width="15%"><i class="bi bi-info-circle"></i> Situação</th>
                            <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                        </tr>
                    @else
                        <tr>
                            <th width="20%"><i class="bi bi-house"></i> Nome</th>
                            <th width="15%"><i class="bi bi-grid"></i> Tipo</th>
                            <th width="25%"><i class="bi bi-geo-alt"></i> Endereço</th>
                            <th width="15%"><i class="bi bi-telephone"></i> Ramal</th>
                            <th width="15%"><i class="bi bi-envelope"></i> E-mail</th>
                            <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                        </tr>
                    @endif
                </thead>
                <tbody>
                    @forelse($proprietarios as $proprietario)
                        <tr>
                            @if($tipo == 'professor')
                                <td>
                                    <span class="text-dark fw-semibold">
                                        {{ $proprietario->nome }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark fw-normal">
                                        {{ $proprietario->matricula }}
                                    </span>
                                </td>
                                <td>
                                    <span title="{{ $proprietario->lotacao }}">
                                        {{ Str::limit($proprietario->lotacao, 30) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $proprietario->situacao == 'ativo' ? 'success' : 'danger' }}">
                                        {{ ucfirst($proprietario->situacao) }}
                                    </span>
                                </td>
                            @else
                                <td>
                                    <span class="text-dark fw-semibold">
                                        {{ $proprietario->nome }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $proprietario->tipo_estabelecimento_label ?? $proprietario->tipo_estabelecimento }}
                                    </span>
                                </td>
                                <td>
                                    <span title="{{ $proprietario->endereco }}">
                                        {{ Str::limit($proprietario->endereco, 25) }}
                                    </span>
                                </td>
                                <td>
                                    @if($proprietario->ramal)
                                        <span class="badge bg-light text-dark fw-normal">
                                            {{ $proprietario->ramal }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($proprietario->email)
                                        <span title="{{ $proprietario->email }}">
                                            {{ Str::limit($proprietario->email, 20) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            @endif
                        
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botão Visualizar - Ciano -->
                                    <a href="{{ route('proprietarios.show', $proprietario) }}" 
                                    class="btn btn-sm btn-outline-cyan" title="Visualizar detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Botão Editar - Azul Médio -->
                                    <a href="{{ route('proprietarios.edit', $proprietario) }}" 
                                    class="btn btn-sm btn-outline-medium-blue" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <!-- Botão Excluir - Vermelho -->
                                    @php
                                        $temPatrimonio = $proprietario->patrimonios && $proprietario->patrimonios->count() > 0;
                                    @endphp
                                    
                                    @if($temPatrimonio)
                                        <!-- Botão desabilitado -->
                                        <button class="btn btn-sm btn-outline-secondary" 
                                                title="Não é possível excluir - Existem patrimônios associados"
                                                data-bs-toggle="tooltip"
                                                data-bs-placement="top"
                                                disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @else
                                        <!-- Botão normal de exclusão -->
                                        <form action="{{ route('proprietarios.destroy', $proprietario) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Tem certeza que deseja excluir este proprietário?')"
                                                    title="Excluir">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $tipo == 'professor' ? 5 : 6 }}" class="text-center text-muted py-4 border-0">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Nenhum proprietário encontrado.</p>
                                @if(request()->anyFilled(['search', 'situacao']))
                                    <a href="{{ route('proprietarios.index', ['tipo' => $tipo]) }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-arrow-left"></i> Ver todos os proprietários
                                    </a>
                                @else
                                    <a href="{{ route('proprietarios.create', ['tipo' => $tipo]) }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-plus-circle"></i> Adicionar Primeiro Proprietário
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
    @if($proprietarios->hasPages())
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0 small text-muted">
                    Mostrando {{ $proprietarios->firstItem() ?? 0 }} a {{ $proprietarios->lastItem() ?? 0 }} de {{ $proprietarios->total() }} resultados
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 justify-content-center">
                        <!-- Previous Page Link -->
                        @php
                            $queryParams = request()->except('page');
                            $queryParams['tipo'] = $tipo;
                        @endphp
                        
                        <li class="page-item {{ $proprietarios->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $proprietarios->previousPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Anterior</span>
                            </a>
                        </li>

                        <!-- Pagination Elements -->
                        @php
                            $start = max(1, $proprietarios->currentPage() - 2);
                            $end = min($proprietarios->lastPage(), $start + 4);
                            $start = max(1, $end - 4);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $proprietarios->url(1) }}&{{ http_build_query($queryParams) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if($page == $proprietarios->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link page-link-active-custom">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $proprietarios->url($page) }}&{{ http_build_query($queryParams) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $proprietarios->lastPage())
                            @if($end < $proprietarios->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $proprietarios->url($proprietarios->lastPage()) }}&{{ http_build_query($queryParams) }}">{{ $proprietarios->lastPage() }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link -->
                        <li class="page-item {{ !$proprietarios->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $proprietarios->nextPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Next">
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

    /* Novo Proprietário Botão (Amarelo/Ouro) */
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

    /* Botões de toggle Professores/Unidades */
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
    
    /* Botão desabilitado */
    .btn-outline-secondary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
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
    
    /* Tooltip para botão desabilitado */
    .tooltip-inner {
        background-color: var(--color-primary-dark);
        font-size: 0.8rem;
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
        
        /* Ajuste de colunas para mobile */
        @if($tipo == 'estabelecimento')
            .custom-grid-table td:nth-child(4),
            .custom-grid-table td:nth-child(5) {
                font-size: 0.8rem;
            }
        @endif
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
    // Inicializar tooltips do Bootstrap
    document.addEventListener('DOMContentLoaded', function() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection