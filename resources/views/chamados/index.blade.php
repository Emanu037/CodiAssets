@extends('layouts.app')

@section('title', 'Chamados')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-headset me-2"></i>
            Gestão de Chamados
        </h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('chamados.create') }}" class="btn btn-primary btn-custom-accent">
            <i class="bi bi-plus-circle"></i> Novo chamado
        </a>
    </div>
</div>

<!-- Barra de Pesquisa e Filtros --><div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('chamados.index') }}">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por título, descrição..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <select name="status" class="form-select">
                        <option value="">Todos os status</option>
                        <option value="ABERTO" {{ request('status') == 'ABERTO' ? 'selected' : '' }}>Aberto</option>
                        <option value="EM_ANDAMENTO" {{ request('status') == 'EM_ANDAMENTO' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="AGUARDANDO_RETORNO" {{ request('status') == 'AGUARDANDO_RETORNO' ? 'selected' : '' }}>Aguardando Retorno</option>
                        <option value="RESOLVIDO" {{ request('status') == 'RESOLVIDO' ? 'selected' : '' }}>Resolvido</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <input type="number" name="patrimonio" class="form-control" placeholder="Nº Patrimônio" 
                           value="{{ request('patrimonio') }}">
                </div>
                <div class="col-md-2 mb-2">
                    <button class="btn btn-outline-primary-custom w-100" type="submit">
                        <i class="bi bi-search"></i> Filtrar
                    </button>
                </div>
            </div>
            @if(request()->anyFilled(['search', 'status', 'patrimonio']))
            <div class="row mt-2">
                <div class="col-md-12">
                    <a href="{{ route('chamados.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-x"></i> Limpar filtros
                    </a>
                </div>
            </div>
            @endif
        </form> 
    </div>
    <div class="col-md-4 text-end">
        <div class="text-muted small">
            @if($chamados->total() > 0)
                Exibindo {{ $chamados->count() }} de {{ $chamados->total() }} registros
                (Página {{ $chamados->currentPage() }} de {{ $chamados->lastPage() }})
            @endif
        </div>
    </div>
</div>

<!-- Mensagens de sucesso/erro -->@if(session('success'))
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

<!-- Tabela com bordas de grade e rolagem --><div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-container" style="max-height: 60vh; overflow-y: auto;">
            <table class="table table-striped table-hover mb-0 custom-grid-table">
                <thead class="sticky-header">
                    <tr>
                        <th width="8%"><i class="bi bi-hash"></i> ID</th>
                        <th width="10%"><i class="bi bi-laptop"></i> Patrimônio</th>
                        <th width="20%"><i class="bi bi-card-heading"></i> Título</th>
                        <th width="20%"><i class="bi bi-person"></i> Proprietário</th>
                        <th width="12%"><i class="bi bi-info-circle"></i> Status</th>
                        <th width="15%"><i class="bi bi-calendar"></i> Data Abertura</th>
                        <th width="15%"><i class="bi bi-calendar-check"></i> Data Fechamento</th>
                        <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($chamados as $chamado)
                        <tr>
                            <td><strong>#{{ $chamado->id }}</strong></td>
                            <td>
                                <span class="badge bg-light text-dark fw-normal">
                                    {{ $chamado->patrimonio_numero }}
                                </span>
                            </td>
                            <td>
                                <span title="{{ $chamado->titulo }}">
                                    {{ Str::limit($chamado->titulo, 30) }}
                                </span>
                            </td>
                            <td>
                                @if($chamado->proprietario)
                                    <span class="text-dark fw-semibold">
                                        {{ $chamado->proprietario->nome }}
                                    </span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">
                                    {{ str_replace('_', ' ', $chamado->status) }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($chamado->data_abertura)->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                @if($chamado->data_fechamento)
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($chamado->data_fechamento)->format('d/m/Y H:i') }}
                                    </small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botão Visualizar - Ciano --><a href="{{ route('chamados.show', $chamado->id) }}" class="btn btn-sm btn-outline-cyan" title="Visualizar detalhes">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Botão Editar - Azul Médio --><a href="{{ route('chamados.edit', $chamado->id) }}" class="btn btn-sm btn-outline-medium-blue" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <!-- Botão Excluir - Vermelho (padrão Bootstrap para alerta) --><form action="{{ route('chamados.destroy', $chamado->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Tem certeza que deseja excluir o chamado #{{ $chamado->id }}?')"
                                                title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4 border-0">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p class="mt-2">Nenhum chamado encontrado.</p>
                                @if(request()->anyFilled(['search', 'status', 'patrimonio']))
                                    <a href="{{ route('chamados.index') }}" class="btn btn-primary btn-custom-primary-dark mt-2">
                                        <i class="bi bi-arrow-left"></i> Ver todos os chamados
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Paginação -->@if($chamados->hasPages())
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0 small text-muted">
                    Mostrando {{ $chamados->firstItem() ?? 0 }} a {{ $chamados->lastItem() ?? 0 }} de {{ $chamados->total() }} resultados
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 justify-content-center">
                        <!-- Previous Page Link --><li class="page-item {{ $chamados->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $chamados->previousPageUrl() }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Anterior</span>
                            </a>
                        </li>

                        <!-- Pagination Elements -->@php
                            $start = max(1, $chamados->currentPage() - 2);
                            $end = min($chamados->lastPage(), $start + 4);
                            $start = max(1, $end - 4);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $chamados->url(1) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if($page == $chamados->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link page-link-active-custom">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $chamados->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $chamados->lastPage())
                            @if($end < $chamados->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $chamados->url($chamados->lastPage()) }}">{{ $chamados->lastPage() }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link --><li class="page-item {{ !$chamados->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $chamados->nextPageUrl() }}" aria-label="Next">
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
        --color-dark-text: #34495e;
    }

    .table-container {
        overflow-x: auto;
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
    
    .btn-outline-danger {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    .btn-outline-danger:hover {
        background-color: #dc3545 !important;
        color: white !important;
    }
    
    .custom-grid-table tbody tr:hover {
        background-color: #f4f6f7 !important;
    }
    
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
    }
</style>
@endsection