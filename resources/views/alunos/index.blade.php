@extends('layouts.app')

@section('title', 'Alunos')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2 class="text-dark page-title-custom">
            <i class="bi bi-people-fill me-2"></i>
            Gestão de Alunos
        </h2>
        <p class="text-muted small mb-0">
            Cadastro e gerenciamento de alunos
        </p>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('alunos.create') }}" class="btn btn-primary btn-custom-accent">
            <i class="bi bi-plus-circle"></i> Novo Aluno
        </a>
    </div>
</div>

<!-- Barra de Pesquisa e Filtros -->
<div class="row mb-4">
    <div class="col-md-8">
        <form method="GET" action="{{ route('alunos.index') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <select name="turma_id" class="form-select">
                        <option value="">Todas as turmas</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" {{ request('turma_id') == $turma->id ? 'selected' : '' }}>
                                {{ $turma->nome }} - {{ $turma->escola->nome ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Pesquisar por nome ou CGM..." 
                           value="{{ request('search') }}">
                </div>
               
                @if(request()->anyFilled(['search', 'turma_id']))
                <div class="col-md-2">
                    <a href="{{ route('alunos.index') }}" class="btn btn-outline-danger w-100">
                        <i class="bi bi-x"></i> Limpar
                    </a>
                </div>
                @endif
            </div>
        </form> 
    </div>
    <div class="col-md-4 text-end">
        <div class="text-muted small">
            @if($alunos->total() > 0)
                Exibindo {{ $alunos->count() }} de {{ $alunos->total() }} registros
                (Página {{ $alunos->currentPage() }} de {{ $alunos->lastPage() }})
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
                        <th width="15%"><i class="bi bi-card-text"></i> CGM</th>
                        <th width="30%"><i class="bi bi-person"></i> Nome do Aluno</th>
                        <th width="25%"><i class="bi bi-people"></i> Turma</th>
                        <th width="20%"><i class="bi bi-building"></i> Escola</th>
                        <th width="10%"><i class="bi bi-gear"></i> Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alunos as $aluno)
                        <tr>
                            <td>
                                <strong class="text-primary">{{ $aluno->cgm }}</strong>
                            </td>
                            <td>
                                <div>
                                    <span class="text-dark fw-semibold">
                                        {{ $aluno->nome }}
                                    </span>
                                    @if($aluno->email)
                                        <br>
                                        <small class="text-muted">
                                            <i class="bi bi-envelope me-1"></i>
                                            {{ Str::limit($aluno->email, 25) }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($aluno->turma)
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-info text-dark me-2">
                                            {{ $aluno->turma->nome }}
                                        </span>
                                        <small class="text-muted">
                                            {{ $aluno->turma->nome_professor ? Str::limit($aluno->turma->nome_professor, 15) : '' }}
                                        </small>
                                    </div>
                                @else
                                    <span class="badge bg-warning">
                                        Sem turma
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($aluno->turma && $aluno->turma->escola)
                                    <div>
                                        <small class="text-dark">
                                            {{ Str::limit($aluno->turma->escola->nome, 25) }}
                                        </small>
                                        <br>
                                        @if($aluno->turma->escola->cidade)
                                            <small class="text-muted">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                {{ $aluno->turma->escola->cidade }}
                                            </small>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <!-- Botão Visualizar - Ciano -->
                                    <a href="{{ route('alunos.show', $aluno->cgm) }}" 
                                       class="btn btn-sm btn-outline-cyan" title="Visualizar">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    
                                    <!-- Botão Editar - Azul Médio -->
                                    <a href="{{ route('alunos.edit', $aluno->cgm) }}" 
                                       class="btn btn-sm btn-outline-medium-blue" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    
                                    <!-- Botão Excluir - Vermelho -->
                                    <form action="{{ route('alunos.destroy', $aluno->cgm) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Tem certeza que deseja excluir o aluno {{ $aluno->nome }}?')"
                                                title="Excluir">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4 border-0">
                                <i class="bi bi-people" style="font-size: 3rem; color: var(--color-secondary-light);"></i>
                                <h5 class="mt-3 text-dark">Nenhum aluno encontrado</h5>
                                <p class="text-muted mb-3">
                                    @if(request()->anyFilled(['search', 'turma_id']))
                                        Tente ajustar os filtros ou
                                    @else
                                        Comece cadastrando o primeiro aluno
                                    @endif
                                </p>
                                <div class="d-flex justify-content-center gap-2">
                                    @if(request()->anyFilled(['search', 'turma_id']))
                                        <a href="{{ route('alunos.index') }}" class="btn btn-outline-primary-custom">
                                            <i class="bi bi-arrow-left me-1"></i> Ver todos
                                        </a>
                                    @endif
                                    <a href="{{ route('alunos.create') }}" class="btn btn-custom-accent">
                                        <i class="bi bi-plus-circle me-1"></i> Novo Aluno
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Paginação -->
    @if($alunos->hasPages())
        <div class="card-footer bg-light border-top">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2 mb-md-0 small text-muted">
                    Mostrando {{ $alunos->firstItem() ?? 0 }} a {{ $alunos->lastItem() ?? 0 }} de {{ $alunos->total() }} resultados
                </div>
                
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0 justify-content-center">
                        <!-- Previous Page Link -->
                        @php
                            $queryParams = request()->except('page');
                        @endphp
                        
                        <li class="page-item {{ $alunos->onFirstPage() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $alunos->previousPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Previous">
                                <span aria-hidden="true">&laquo; Anterior</span>
                            </a>
                        </li>

                        <!-- Pagination Elements -->
                        @php
                            $start = max(1, $alunos->currentPage() - 2);
                            $end = min($alunos->lastPage(), $start + 4);
                            $start = max(1, $end - 4);
                        @endphp

                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $alunos->url(1) }}&{{ http_build_query($queryParams) }}">1</a>
                            </li>
                            @if($start > 2)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                        @endif

                        @for ($page = $start; $page <= $end; $page++)
                            @if($page == $alunos->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link page-link-active-custom">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $alunos->url($page) }}&{{ http_build_query($queryParams) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        @if($end < $alunos->lastPage())
                            @if($end < $alunos->lastPage() - 1)
                                <li class="page-item disabled">
                                    <span class="page-link">...</span>
                                </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $alunos->url($alunos->lastPage()) }}&{{ http_build_query($queryParams) }}">{{ $alunos->lastPage() }}</a>
                            </li>
                        @endif

                        <!-- Next Page Link -->
                        <li class="page-item {{ !$alunos->hasMorePages() ? 'disabled' : '' }}">
                            <a class="page-link" href="{{ $alunos->nextPageUrl() }}&{{ http_build_query($queryParams) }}" aria-label="Next">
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

    /* Novo Aluno Botão (Amarelo/Ouro) */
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

    /* Tabela com grade */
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

    /* Cores dos botões de ação na tabela */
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
    
    /* Paginação customizada */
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
    
    /* Cards de estatísticas */
    .card.shadow-sm.border-0 {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .card.shadow-sm.border-0:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }
    
    /* Estilo para quando não há alunos */
    .card .text-center i {
        opacity: 0.7;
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
        
        /* Ajustes para cards de estatísticas */
        .row.mt-4 .col-md-3 {
            margin-bottom: 1rem;
        }
        
        .card-body.d-flex.align-items-center {
            padding: 1rem;
        }
        
        .card-body.d-flex.align-items-center .flex-shrink-0 {
            margin-right: 1rem;
        }
        
        h4.mb-0 {
            font-size: 1.5rem;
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
        
        /* Ajuste de colunas para mobile */
        .custom-grid-table td:nth-child(2) {
            min-width: 150px;
        }
        
        .custom-grid-table td:nth-child(3),
        .custom-grid-table td:nth-child(4) {
            font-size: 0.8rem;
            min-width: 100px;
        }
        
        /* Cards de estatísticas em mobile */
        .row.mt-4 {
            margin-top: 1rem !important;
        }
        
        .card-body.d-flex.align-items-center h4 {
            font-size: 1.25rem;
        }
        
        .card-body.d-flex.align-items-center h6 {
            font-size: 0.8rem;
        }
    }
    
    @media (max-width: 400px) {
        .d-flex.justify-content-center.gap-2 {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .d-flex.justify-content-center.gap-2 .btn {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Focar no campo de busca se existir
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput && !searchInput.value) {
            searchInput.focus();
        }
        
        // Auto-submit no select de turma (opcional)
        const turmaSelect = document.querySelector('select[name="turma_id"]');
        if (turmaSelect) {
            turmaSelect.addEventListener('change', function() {
                if (this.value) {
                    this.form.submit();
                }
            });
        }
        
        // Melhorar confirmação de exclusão
        document.addEventListener('click', function(e) {
            if (e.target.closest('form[method="POST"] button[type="submit"]')) {
                const form = e.target.closest('form');
                const alunoNome = form.closest('tr').querySelector('.text-dark.fw-semibold')?.textContent || 'este aluno';
                const alunoCgm = form.closest('tr').querySelector('.text-primary')?.textContent || '';
                
                if (!confirm(`Tem certeza que deseja excluir o aluno ${alunoNome} (${alunoCgm})?`)) {
                    e.preventDefault();
                }
            }
        });
    });
</script>
@endsection