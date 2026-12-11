<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>@yield('title', 'Sistema Patrimonial')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { visibility: hidden; }
        :root {
            --primary-dark: #023e55; 
            --primary-medium: #3b4e73; 
            --secondary-light: #2ba5b2; 
            --accent-yellow: #f7af02; 
            
            --light-bg: #f8fafc;
            --sidebar-width: 280px;
            --sidebar-collapsed: 70px;
            --header-height: 60px;
            --card-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            --hover-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            height: 100%;
            overflow-x: hidden;
        }

        body {
            background-color: var(--light-bg);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Layout Principal - APENAS MUDANÇA AQUI */
        .app-container {
            display: flex;
            flex: 1; /* MUDANÇA: Agora ocupa todo espaço disponível */
            padding-top: var(--header-height);
        }

        /* Cabeçalho FIXO - Azul Petróleo Escuro */
        .navbar {
            background: var(--primary-dark) !important; /* #023e55 */
            height: var(--header-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0 1rem;
            /* Destaque em Ciano */
            border-bottom: 3px solid var(--secondary-light); 
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            margin-right: 10px;
            font-size: 1.8rem;
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            color: white;
            font-size: 0.9rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            /* Fundo Ciano, Borda Amarela para Destaque */
            background-color: var(--secondary-light); 
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            border: 2px solid var(--accent-yellow); 
        }

        /* Menu Lateral - ESTADO INICIAL EXPLÍCITO */
        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            height: calc(100vh - var(--header-height));
            position: fixed;
            left: 0;
            top: var(--header-height);
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.05);
            z-index: 1020;
            overflow-y: auto;
            overflow-x: hidden;
            border-right: 1px solid #e2e8f0;
            transform: translateX(0) !important;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        .sidebar.collapsed .sidebar-title,
        .sidebar.collapsed .menu-text,
        .sidebar.collapsed .menu-arrow {
            display: none !important;
        }
        
        .sidebar.collapsed .menu-link {
            justify-content: center;
            padding: 0.85rem 0.5rem;
        }

        .sidebar.collapsed .menu-icon {
            margin-right: 0;
            font-size: 1.3rem;
        }

        /* Submenu em estado colapsado (dropdown ao lado) */
        .sidebar.collapsed .submenu {
            position: absolute;
            left: 100%;
            top: 0;
            width: 200px;
            background: #ffffff;
            box-shadow: 3px 3px 10px rgba(0, 0, 0, 0.1);
            border-radius: 0 8px 8px 0;
            display: none;
            border: 1px solid #e2e8f0;
        }

        .sidebar.collapsed .menu-item:hover .submenu {
            display: block;
        }
        
        /* Cabeçalho do Menu Lateral */
        .sidebar-header {
            padding: 1rem 1rem 1rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 60px;
            background-color: var(--light-bg);
        }

        /* Botão de Toggle do Menu Lateral - Destaque em Amarelo/Ouro */
        .sidebar-toggle {
            background: var(--accent-yellow); 
            border: none;
            color: var(--primary-dark); 
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s;
            padding: 5px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(247, 175, 2, 0.4);
        }

        .sidebar-toggle:hover {
            background-color: var(--secondary-light); 
            color: white; 
            box-shadow: 0 2px 8px rgba(43, 165, 178, 0.4);
        }

        .sidebar-title {
            color: var(--primary-medium);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .menu-item {
            position: relative;
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1.2rem;
            color: #334155;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 4px solid transparent;
            white-space: nowrap;
        }

        /* Link Hover/Ativo - Cor Ciano */
        .menu-link:hover, .menu-link.active {
            background-color: #e8f4fd; /* Fundo mais claro para contraste */
            color: var(--primary-dark); 
            border-left-color: var(--secondary-light);
        }

        .menu-icon {
            font-size: 1.2rem;
            width: 24px;
            margin-right: 12px;
            text-align: center;
            flex-shrink: 0;
            color: var(--primary-medium);
        }

        /* Ícone Ativo - Cor Ciano */
        .menu-link:hover .menu-icon,
        .menu-link.active .menu-icon {
            color: var(--secondary-light); 
        }

        .menu-text {
            flex: 1;
            font-weight: 500;
        }

        .menu-arrow {
            transition: transform 0.3s;
            flex-shrink: 0;
            color: var(--primary-medium);
        }

        .menu-item.open .menu-arrow {
            transform: rotate(90deg);
        }

        .submenu {
            list-style: none;
            padding: 0;
            margin: 0;
            background-color: #f8fafc;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .menu-item.open .submenu {
            max-height: 500px;
        }

        .submenu-item {
            position: relative;
        }

        .submenu-link {
            display: flex;
            align-items: center;
            padding: 0.7rem 1rem 0.7rem 2.8rem;
            color: #475569;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .submenu-link:hover, .submenu-link.active {
            background-color: #e2e8f0;
            color: var(--primary-dark); 
        }
        
        /* Bolinha do Submenu - Ciano */
        .submenu-link::before {
            content: "";
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background-color: var(--primary-medium); 
            margin-right: 10px;
            flex-shrink: 0;
        }

        .submenu-link:hover::before, .submenu-link.active::before {
            background-color: var(--secondary-light); 
        }

        /* Conteúdo Principal - APENAS MUDANÇA AQUI */
        .main-content {
            flex: 1; /* MUDANÇA: Agora ocupa todo espaço disponível */
            margin-left: var(--sidebar-width);
            padding: 1.5rem;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - var(--header-height));
            background-color: var(--light-bg);
            display: flex; /* MUDANÇA: Flex para organização interna */
            flex-direction: column; /* MUDANÇA: Coluna para empurrar footer */
        }

        .main-content.collapsed {
            margin-left: var(--sidebar-collapsed);
        }

        /* Footer - APENAS MUDANÇA AQUI */
        .footer {
            background-color: #ffffff;
            color: #64748b;
            padding: 12px 0;
            margin-top: auto; /* MUDANÇA: Agora empurra para baixo automaticamente */
            text-align: center;
            font-size: 0.8rem;
            border-top: 1px solid #e2e8f0;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
            }
            
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0 !important;
            }
            
            .user-info {
                display: none;
            }
            
            /* Toggle mobile no cabeçalho - Branco para contraste */
            .navbar .sidebar-toggle {
                background: none;
                color: white;
                box-shadow: none;
            }
            .navbar .sidebar-toggle:hover {
                background-color: rgba(255, 255, 255, 0.1);
                color: white;
            }
        }

        /* Estilos para o conteúdo das páginas */
        .page-header {
            background-color: white;
            border-radius: 10px;
            padding: 1.5rem 2rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--card-shadow);
            /* Borda Ciano */
            border-left: 4px solid var(--secondary-light); 
        }
        
        .page-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        /* Botões com a paleta de cores */
        .btn-primary {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-primary:hover {
            background-color: var(--secondary-light);
            border-color: var(--secondary-light);
            /* Leve sombra Ciano */
            box-shadow: 0 4px 10px rgba(43, 165, 178, 0.3);
        }

        .btn-outline-primary {
            color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        /* Links com a paleta - Ciano */
        a {
            color: var(--secondary-light); 
        }

        a:hover {
            color: var(--primary-dark); 
        }

        /* Dropdown menu ajustado */
        .dropdown-menu {
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow);
        }

        .dropdown-item:hover {
            background-color: #e8f4fd;
            color: var(--primary-dark);
        }
        
        /* Botão Sair do Menu Lateral - Destaque em Ciano */
        .menu-item .text-danger:hover {
             background-color: #fef2f2 !important; 
             border-left-color: #dc2626 !important;
             color: #dc2626 !important;
        }
        
        /* School Card Hover - Borda Ciano */
        .school-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--hover-shadow);
            border-color: var(--secondary-light); 
        }
        
        /* Google Workspace - Cor Google */
        .google-workspace-card {
            border-left: 4px solid #4285F4;
        }

        .badge-google {
            background-color: #4285F4;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <button class="btn sidebar-toggle d-lg-none me-2 text-white" id="mobileToggle">
                    <i class="bi bi-list"></i>
                </button>
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="bi bi-pc-display-horizontal"></i>
                    <span class="d-none d-md-inline">CodiAssets</span>
                </a>
            </div>
            
            <div class="user-menu">
                <div class="user-info d-none d-md-block">
                    @auth('admin')
                        <span>Olá, <strong>{{ Auth::guard('admin')->user()->nome_completo }}</strong></span>
                    @endauth
                </div>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="userDropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="bi bi-person me-2"></i> Meu Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i> Sair
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="app-container">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <span class="sidebar-title">Menu Principal</span>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>
            
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="{{ route('dashboard') }}" class="menu-link">
                        <i class="bi bi-house-door menu-icon"></i>
                        <span class="menu-text">Página Inicial</span>
                    </a>
                </li>

                <li class="menu-item">
                    <hr>
                </li>
                
                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="bi bi-pc-display menu-icon"></i>
                        <span class="menu-text">Patrimônios</span>
                        
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ route('patrimonios.index', ['tipo' => 'notebook']) }}" class="submenu-link">Notebooks</a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('patrimonios.index', ['tipo' => 'outros_equipamentos']) }}" class="submenu-link">Outros Ativos de TI</a>
                        </li>
                    </ul>
                </li>

                
                <li class="menu-item">
                    <a href="{{ route('proprietarios.index') }}" class="menu-link">
                        <i class="bi bi-people menu-icon"></i>
                        <span class="menu-text">Proprietários</span>
                        
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ route('proprietarios.index', ['tipo' => 'estabelecimento']) }}" class="submenu-link">Unidades Escolares/ Outros</a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('proprietarios.index', ['tipo' => 'professor']) }}" class="submenu-link">Professores</a>
                        </li>
                    </ul>
                </li>
                
                <li class="menu-item">
                    <a href="{{ route('chamados.index') }}" class="menu-link">
                        <i class="bi bi-ticket-perforated menu-icon"></i>
                        <span class="menu-text">Chamados</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#" class="menu-link">
                        <i class="bi bi-google menu-icon"></i>
                        <span class="menu-text">Turmas - Google Workspace</span>
                        
                    </a>
                    <ul class="submenu">
                        <li class="submenu-item">
                            <a href="{{ route('escolas.index') }}" class="submenu-link">Cadastrar Escolas</a>
                        </li>
                        <li class="submenu-item">
                            <a href="{{ route('turmas.index') }}" class="submenu-link">Gerenciar Turmas</a>
                        </li>
                    </ul>
                </li>  
                
                <li class="menu-item">
                    <a href="{{ route('profile.show') }}" class="menu-link">
                        <i class="bi bi-person menu-icon"></i>
                        <span class="menu-text">Meu Perfil</span>
                    </a>
                </li>
                
                <li class="menu-item mt-4">
                    <hr>
                </li>
                
                <li class="menu-item">
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="menu-link text-danger w-100 text-start" style="background: none; border: none; cursor: pointer;">
                            <i class="bi bi-box-arrow-right menu-icon"></i>
                            <span class="menu-text">Sair</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <main class="main-content" id="mainContent">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>

    <footer class="footer">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 SME-PMPG-CODITEC. Todos os direitos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // SOLUÇÃO RADICAL - Aplicar estilos imediatamente antes de qualquer coisa
        (function() {
            'use strict';
            
            // Forçar o corpo a ficar visível assim que o script carregar
            document.body.style.visibility = 'visible';
            
            // Aplicar estado do sidebar IMEDIATAMENTE
            function initializeLayout() {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');
                const sidebarToggle = document.getElementById('sidebarToggle');
                
                console.log('🔧 INICIANDO LAYOUT...');
                
                // Verificar estado salvo
                const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                console.log('Estado do sidebar:', isCollapsed);
                
                // Aplicar classes IMEDIATAMENTE - sem transição inicial
                sidebar.style.transition = 'none';
                mainContent.style.transition = 'none';
                
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    mainContent.classList.add('collapsed');
                    updateToggleIcon(true);
                } else {
                    sidebar.classList.remove('collapsed');
                    mainContent.classList.remove('collapsed');
                    updateToggleIcon(false);
                }
                
                // Restaurar transição após um frame
                requestAnimationFrame(() => {
                    sidebar.style.transition = '';
                    mainContent.style.transition = '';
                });
                
                console.log('✅ LAYOUT INICIALIZADO');
            }
            
            // Executar assim que o DOM estiver pronto
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeLayout);
            } else {
                initializeLayout();
            }
            
            // Configurar eventos após inicialização
            document.addEventListener('DOMContentLoaded', function() {
                const sidebar = document.getElementById('sidebar');
                const sidebarToggle = document.getElementById('sidebarToggle');
                const mainContent = document.getElementById('mainContent');
                const mobileToggle = document.getElementById('mobileToggle');
                const menuItems = document.querySelectorAll('.menu-item');
                
                // Toggle sidebar no desktop
                sidebarToggle.addEventListener('click', function() {
                    const isNowCollapsed = !sidebar.classList.contains('collapsed');
                    
                    sidebar.classList.toggle('collapsed');
                    mainContent.classList.toggle('collapsed');
                    
                    localStorage.setItem('sidebarCollapsed', isNowCollapsed);
                    updateToggleIcon(isNowCollapsed);
                    
                    console.log(' Sidebar toggle:', isNowCollapsed);
                });
                
                // Toggle sidebar no mobile
                mobileToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('mobile-open');
                });
                
                // Toggle submenus
                menuItems.forEach(item => {
                    const link = item.querySelector('.menu-link');
                    const submenu = item.querySelector('.submenu');
                    
                    if (submenu) {
                        link.addEventListener('click', function(e) {
                            if (sidebar.classList.contains('collapsed')) {
                                return;
                            }
                            e.preventDefault();
                            item.classList.toggle('open');
                        });
                    }
                });
                
                // Fechar sidebar no mobile ao clicar no conteúdo
                mainContent.addEventListener('click', function() {
                    if (window.innerWidth < 768 && sidebar.classList.contains('mobile-open')) {
                        sidebar.classList.remove('mobile-open');
                    }
                });
                
                // Fechar sidebar ao redimensionar
                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 768) {
                        sidebar.classList.remove('mobile-open');
                    } 
                });
            });
            
            function updateToggleIcon(isCollapsed) {
                const icon = document.getElementById('sidebarToggle').querySelector('i');
                if (isCollapsed) {
                    icon.classList.remove('bi-chevron-left');
                    icon.classList.add('bi-chevron-right');
                } else {
                    icon.classList.remove('bi-chevron-right');
                    icon.classList.add('bi-chevron-left');
                }
            }
            
            // Forçar atualização após um breve delay
            setTimeout(() => {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');
                
                if (sidebar && mainContent) {
                    sidebar.style.display = 'none';
                    sidebar.offsetHeight;
                    sidebar.style.display = '';
                    
                    console.log(' Forçando repaint do layout');
                }
            }, 100);
            
        })();
    </script>
</body>
</html>