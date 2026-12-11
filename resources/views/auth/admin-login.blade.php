<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodiAssets - Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Paleta de Cores Aiko:
        --primary-dark: #023e55; (Azul Petróleo - Fundo Principal/Botão/Texto)
        --primary-medium: #3b4e73; (Azul Médio - Labels/Borda de Hover)
        --secondary-light: #2ba5b2; (Ciano - Detalhes/Acentuação Secundária)
        --accent-yellow: #f7af02; (Amarelo/Ouro - Detalhes de Destaque/Foco)
        */

        :root {
            --color-primary-dark: #023e55;
            --color-primary-medium: #3b4e73;
            --color-secondary-light: #2ba5b2;
            --color-accent-yellow: #f7af02;
            --color-light-bg: #f8fafc;
            --color-white: #ffffff;
            --color-border: #e2e8f0;
            --color-error: #dc2626;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Fundo do body restaurado para um tom claro com gradientes radiais */
            background: var(--color-light-bg);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* Gradientes radiais suaves para o fundo do body, como estava antes */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 10% 90%, rgba(59, 78, 115, 0.04) 0%, transparent 60%),
                radial-gradient(circle at 90% 10%, rgba(2, 62, 85, 0.05) 0%, transparent 60%),
                radial-gradient(circle at 50% 50%, rgba(247, 175, 2, 0.02) 0%, transparent 80%);
            z-index: -1;
        }

        .login-container {
            background: var(--color-white);
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid var(--color-border);
            animation: slideUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .login-header {
            /* NOVO GRADIENTE: Fundo da imagem da paleta aplicado aqui */
            background: linear-gradient(135deg, #2ba5b2 0%, #023e55 100%);
            padding: 40px 30px 30px;
            text-align: center;
            color: var(--color-white);
            position: relative;
        }

        /* Linha de destaque amarela na parte inferior do cabeçalho */
        .login-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--color-secondary-light), var(--color-accent-yellow), var(--color-secondary-light));
        }

        .logo {
            width: 65px;
            height: 65px;
            /* LOGO: Usa a cor Ciano para o fundo, texto em Amarelo */
            background: var(--color-secondary-light);
            border-radius: 12px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: var(--color-accent-yellow); 
            font-weight: 700;
            box-shadow: 0 6px 15px rgba(43, 165, 178, 0.3);
            transition: transform 0.3s;
        }
        
        .login-container:hover .logo {
            transform: scale(1.05) rotate(1deg);
        }

        .system-name {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 1px;
            color: var(--color-white);
        }

        .system-subtitle {
            font-size: 13px;
            opacity: 0.85;
            font-weight: 400;
            color: #d1d5db;
        }

        .login-form {
            padding: 30px;
            background: var(--color-white);
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-group label {
            /* LABELS: Usa o Azul Médio (sóbrio) */
            display: block;
            margin-bottom: 6px;
            color: var(--color-primary-medium);
            font-weight: 600;
            font-size: 13px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .input-wrapper {
            position: relative;
        }

        .form-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-primary-medium);
            font-size: 18px;
            pointer-events: none;
            opacity: 0.7;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px 14px 45px;
            border: 1px solid var(--color-border);
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: var(--color-light-bg);
            color: var(--color-primary-dark);
        }

        .form-group input:focus {
            outline: none;
            /* FOCO: Usa o Ciano para um foco mais suave */
            border-color: var(--color-secondary-light); 
            background-color: var(--color-white);
            /* Sombra de foco em Ciano */
            box-shadow: 0 0 0 4px rgba(43, 165, 178, 0.15); 
        }

        .form-group input:hover {
            border-color: var(--color-primary-medium);
        }

        .form-group input::placeholder {
            color: #94a3b8;
        }
        
        /* Botão de Login */
        .btn-login {
            width: 100%;
            padding: 15px;
            background: var(--color-primary-dark);
            color: var(--color-white);
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            letter-spacing: 0.8px;
            margin-top: 15px;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
        }

        /* Efeito de brilho/swipe aprimorado - AMRELO (Detalhamento) */
        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: rgba(247, 175, 2, 0.7); 
            transform: skewX(-20deg);
            transition: left 0.8s ease;
        }

        .btn-login:hover::before {
            left: 150%;
        }

        .btn-login:hover {
            background: var(--color-secondary-light); 
            color: var(--color-primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(247, 175, 2, 0.4); 
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .footer {
            text-align: center;
            padding: 15px 30px;
            color: var(--color-primary-medium);
            font-size: 12px;
            border-top: 1px solid var(--color-border);
            background: linear-gradient(135deg, var(--color-light-bg) 0%, var(--color-white) 100%);
        }

        .copyright {
            margin-top: 4px;
            font-size: 11px;
            color: #64748b;
        }

        .error-message {
            color: var(--color-error);
            font-size: 12px;
            margin-top: 8px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 15px;
            background: #fef2f2;
            border-radius: 8px;
            border-left: 4px solid var(--color-error);
            transition: all 0.3s;
        }

        .error-message::before {
            content: "";
            font-size: 14px;
        }

        /* Estados de loading aprimorados */
        .btn-login:disabled {
            background: var(--color-border);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            color: #94a3b8;
            letter-spacing: normal;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 480px) {
            .login-container {
                width: 100%;
                max-width: none;
                height: 100vh;
                border-radius: 0;
                box-shadow: none;
                border: none;
            }
            
            .login-header {
                padding: 40px 20px 30px;
            }
            
            .login-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo">CA</div>
            <h1 class="system-name">CodiAssets</h1>
            <p class="system-subtitle">Sistema de Gestão de Ativos</p>
        </div>
        
        <form class="login-form" method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="form-group">
                <label for="matricula">Matrícula</label>
                <div class="input-wrapper">
                    <span class="form-icon"></span>
                    <input type="text" id="matricula" name="matricula" value="{{ old('matricula') }}" required autofocus placeholder="Ex: 12345">
                </div>
                @error('matricula')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="senha">Senha</label>
                <div class="input-wrapper">
                    <span class="form-icon"></span>
                    <input type="password" id="senha" name="senha" required placeholder="Sua senha de acesso ao sistema">
                </div>
                @error('senha')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn-login">Acessar Sistema</button>
        </form>
        
        <div class="footer">
            <p>Desenvolvido para SME - Coditec</p>
            <p class="copyright">© 2025 CodiAssets - Todos os direitos reservados</p>
        </div>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = this.querySelector('.btn-login');
            if (btn.disabled) {
                e.preventDefault();
                return;
            }
            btn.disabled = true;
            btn.innerHTML = '<span>Acessando...</span>';
        });
    </script>
</body>
</html>