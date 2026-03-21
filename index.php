<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $pass = $_POST["password"];

    $res = $conn->query("SELECT * FROM bvf_alertas_utilizadores WHERE nome='$nome' AND password='$pass'");

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        $_SESSION["user"] = $user;

        if ($user["tipo"] == "admin") {
            header("Location: admin.php");
        } else {
            header("Location: operacional.php");
        }
        exit();
    } else {
        $erro = "Credenciais inválidas!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | BVF - Sistema Operacional</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #2d1b69 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated background elements */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            animation: float 20s ease-in-out infinite;
        }

        .bg-shape-1 {
            width: 500px;
            height: 500px;
            background: #f97316;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }

        .bg-shape-2 {
            width: 600px;
            height: 600px;
            background: #8b5cf6;
            bottom: -200px;
            right: -200px;
            animation-delay: -5s;
        }

        .bg-shape-3 {
            width: 400px;
            height: 400px;
            background: #ec489a;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(30px, -30px) scale(1.1);
            }
            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }
        }

        /* Main container */
        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1100px;
            display: flex;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Left side - Branding */
        .brand-side {
            flex: 1;
            min-width: 280px;
            background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(139, 92, 246, 0.2));
            padding: 48px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            backdrop-filter: blur(20px);
        }

        .brand-logo {
            margin-bottom: 32px;
            animation: fadeInUp 0.6s ease-out;
        }

        .brand-logo i {
            font-size: 80px;
            background: linear-gradient(135deg, #f97316, #ec489a);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }

        .brand-side h2 {
            font-size: 32px;
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
            animation: fadeInUp 0.6s ease-out 0.1s both;
        }

        .brand-side p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            font-size: 16px;
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }

        .brand-features {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            width: 100%;
            animation: fadeInUp 0.6s ease-out 0.3s both;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px 20px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateX(8px);
        }

        .feature-item i {
            font-size: 20px;
            color: #f97316;
        }

        .feature-item span {
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        /* Right side - Login Form */
        .form-side {
            flex: 1;
            min-width: 320px;
            background: rgba(255, 255, 255, 0.98);
            padding: 48px 40px;
            backdrop-filter: blur(20px);
        }

        .form-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .form-header h3 {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #f97316, #8b5cf6);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #64748b;
            font-size: 14px;
        }

        /* Form styles */
        .input-group {
            margin-bottom: 24px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: #f97316;
            background: white;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.1);
        }

        .input-wrapper input:focus + i {
            color: #f97316;
        }

        /* Login button */
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #f97316, #ec489a);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s ease;
        }

        .login-btn:hover::before {
            left: 100%;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        /* Error message */
        .error-message {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #dc2626;
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 500;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Demo credentials hint */
        .demo-hint {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .demo-hint p {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
        }

        .demo-credentials {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .cred-badge {
            background: #f1f5f9;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s;
        }

        .cred-badge:hover {
            background: #e2e8f0;
            transform: scale(1.05);
        }

        .cred-badge i {
            margin-right: 4px;
            font-size: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 450px;
            }
            
            .brand-side {
                padding: 32px 24px;
            }
            
            .brand-side h2 {
                font-size: 24px;
            }
            
            .form-side {
                padding: 32px 24px;
            }
            
            .feature-item {
                padding: 10px 16px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>
    <div class="bg-shape bg-shape-3"></div>

    <div class="login-wrapper">
        <div class="brand-side">
            <div class="brand-logo">
                <i class="fas fa-fire-extinguisher"></i>
            </div>
            <h2>Bombeiros Voluntários de Fão</h2>
            <p>Sistema integrado de gestão de ocorrências e alertas operacionais</p>
            
            <div class="brand-features">
                <div class="feature-item">
                    <i class="fas fa-bell"></i>
                    <span>Alertas em tempo real</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Monitorização de equipas</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-truck-fast"></i>
                    <span>Gestão de recursos</span>
                </div>
                <div class="feature-item">
                    <i class="fas fa-clock"></i>
                    <span>Tempos de resposta</span>
                </div>
            </div>
        </div>

        <div class="form-side">
            <div class="form-header">
                <h3>Aceder ao Sistema</h3>
                <p>Insira as suas credenciais de acesso</p>
            </div>

            <?php if (isset($erro)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <?= $erro ?>
                </div>
            <?php endif; ?>

            <form method="POST" id="loginForm">
                <div class="input-group">
                    <label>Utilizador</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="nome" required placeholder="admin / bombeiro1 / Gustavo" autocomplete="off">
                    </div>
                </div>

                <div class="input-group">
                    <label>Palavra-passe</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Entrar no Sistema
                </button>
            </form>

            <div class="demo-hint">
                <p><i class="fas fa-info-circle"></i> Credenciais de teste</p>
                <div class="demo-credentials">
                    <span class="cred-badge" onclick="preencherCredenciais('admin', '123')">
                        <i class="fas fa-user-shield"></i> admin / 123
                    </span>
                    <span class="cred-badge" onclick="preencherCredenciais('admin', '123')">
                        <i class="fas fa-user-shield"></i> Comandante / 123
                    </span>
                    <span class="cred-badge" onclick="preencherCredenciais('bombeiro1', '123')">
                        <i class="fas fa-firefighter"></i> bombeiro1 / 123
                    </span>
                    <span class="cred-badge" onclick="preencherCredenciais('Gustavo', '123')">
                        <i class="fas fa-user"></i> Manuel / 123
                    </span>
                     <span class="cred-badge" onclick="preencherCredenciais('Gustavo', '123')">
                        <i class="fas fa-user"></i> Gustavo / 123
                    </span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function preencherCredenciais(username, password) {
            document.querySelector('input[name="nome"]').value = username;
            document.querySelector('input[name="password"]').value = password;
            
            // Adicionar efeito visual
            const inputs = document.querySelectorAll('.input-wrapper input');
            inputs.forEach(input => {
                input.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    input.style.transform = 'scale(1)';
                }, 200);
            });
        }

        // Pequeno efeito de loading ao submeter
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = this.querySelector('.login-btn');
            btn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> A autenticar...';
            btn.disabled = true;
        });
    </script>
</body>
</html>