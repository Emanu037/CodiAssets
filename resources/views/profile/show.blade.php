@extends('layouts.app')

@section('title', 'Meu Perfil - CodiAssets')

@section('content')
<style>
    :root {
        --primary-color: #3498db;
        --primary-light: #ebf5fb;
        --secondary-color: #2c3e50;
        --accent-color: #1abc9c;
        --light-bg: #f8f9fa;
        --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
    }
    
    .page-header {
        background-color: white;
        border-radius: 10px;
        padding: 1.5rem 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--primary-color);
    }
    
    .page-title {
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--secondary-color);
    }
    
    .page-subtitle {
        color: #6c757d;
        font-size: 1rem;
    }
    
    .card-main {
        border: none;
        border-radius: 10px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .card-main:hover {
        box-shadow: var(--hover-shadow);
    }
    
    .card-header-custom {
        background-color: var(--primary-light);
        border-bottom: 1px solid #e1e8ed;
        padding: 1.25rem 1.5rem;
    }
    
    .user-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), #2980b9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        font-weight: bold;
        box-shadow: 0 8px 25px rgba(52, 152, 219, 0.3);
        margin: 0 auto 1.5rem;
        border: 4px solid white;
    }
    
    .info-section {
        background: white;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .info-section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid var(--primary-light);
    }
    
    .info-label {
        font-weight: 500;
        color: var(--secondary-color);
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }
    
    .info-value {
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 1rem;
        font-size: 1rem;
    }
    
    .badge-custom {
        padding: 0.4em 0.7em;
        font-size: 0.75em;
        font-weight: 500;
        border-radius: 4px;
    }
    
    .user-role {
        background: var(--primary-color);
        color: white;
        padding: 0.25rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        margin-bottom: 1rem;
    }
    
    .detail-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    
    .detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: var(--primary-light);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        color: var(--primary-color);
        font-size: 1.1rem;
    }
    
    .detail-content {
        flex: 1;
    }
    
    .detail-label {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 0.25rem;
    }
    
    .detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--secondary-color);
        margin-bottom: 0;
    }
    
    .profile-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        align-items: start;
    }
    
    .profile-sidebar {
        text-align: center;
    }
    
    .profile-content {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .page-header {
            padding: 1rem;
        }
        
        .user-avatar-large {
            width: 100px;
            height: 100px;
            font-size: 2.5rem;
        }
        
        .info-section {
            padding: 1rem;
        }
        
        .profile-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .user-avatar-large {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        
        .detail-item {
            flex-direction: column;
            text-align: center;
        }
        
        .detail-icon {
            margin-right: 0;
            margin-bottom: 0.5rem;
        }
    }
</style>

<div class="container-fluid py-4">
    <!-- Cabeçalho -->
    <div class="page-header">
        <div class="row align-items-center">
            <div class="col-12">
                <h1 class="page-title">
                    <i class="bi bi-person-circle me-2"></i>
                    Meu Perfil
                </h1>
                <p class="page-subtitle mb-0">
                    Informações da sua conta de administrador
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Card Principal -->
            <div class="card card-main">
                <div class="card-body">
                    <div class="profile-grid">
                        <!-- Sidebar com Avatar -->
                        <div class="profile-sidebar">
                            <div class="user-avatar-large">
                                {{ substr($admin->nome_completo, 0, 1) }}
                            </div>
                            <h4 class="mb-2">{{ $admin->nome_completo }}</h4>
                            <div class="user-role">Administrador</div>
                        </div>
                        
                        <!-- Conteúdo Principal -->
                        <div class="profile-content">
                            <!-- Dados Cadastrais -->
                            <div class="info-section">
                                <h6 class="info-section-title">
                                    <i class="bi bi-card-text me-2"></i>
                                    Dados Cadastrais
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-person-badge"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Matrícula</div>
                                                <div class="detail-value">{{ $admin->matricula }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-person"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Nome Completo</div>
                                                <div class="detail-value">{{ $admin->nome_completo }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-shield-check"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Tipo de Usuário</div>
                                                <div class="detail-value">
                                                    <span class="badge badge-custom bg-primary">Administrador</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Informações do Sistema -->
                            <div class="info-section">
                                <h6 class="info-section-title">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    Informações do Sistema
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-calendar-plus"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Data de Cadastro</div>
                                                <div class="detail-value">
                                                    @if($admin->created_at)
                                                        {{ $admin->created_at->format('d/m/Y') }}
                                                    @else
                                                        <span class="text-muted">Não informada</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Última Atualização</div>
                                                <div class="detail-value">
                                                    @if($admin->updated_at)
                                                        {{ $admin->updated_at->format('d/m/Y') }}
                                                    @else
                                                        <span class="text-muted">Não informada</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4">
                                        <div class="detail-item">
                                            <div class="detail-icon">
                                                <i class="bi bi-clock-history"></i>
                                            </div>
                                            <div class="detail-content">
                                                <div class="detail-label">Tempo no Sistema</div>
                                                <div class="detail-value">
                                                    @if($admin->created_at)
                                                        {{ $admin->created_at->diffForHumans() }}
                                                    @else
                                                        <span class="text-muted">Não disponível</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Adiciona animação suave ao card
        const card = document.querySelector('.card-main');
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    });
</script>
@endsection