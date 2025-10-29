<?php
// login.php - Versão Lilás/Preto/Branco (Gestor de Tarefas)
session_start();
include 'conexao.php'; 

if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit();
}

$mensagem_alerta = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Preencha todos os campos.</div>";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                
                header("Location: dashboard.php");
                exit();
            } else {
                $mensagem_alerta = "<div class='alert alert-danger' role='alert'>E-mail ou senha inválidos.</div>";
            }
        } catch (PDOException $e) {
            $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Erro no login: Falha de comunicação com o banco de dados.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tarefas - Login</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #9C27B0;
            --primary-hover: #7B1FA2;
            --dark-color: #212529;
            --light-bg: #F8F9FA;
            --card-bg: #FFFFFF;
            --border-color: #E0E0E0;
            --text-dark: #212529;
            --shadow-medium: rgba(0, 0, 0, 0.15);
        }
        body { 
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .auth-card {
            background: var(--card-bg);
            padding: 45px 40px;
            border-radius: 16px;
            box-shadow: 0 12px 25px var(--shadow-medium);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }
        .auth-card h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 35px;
            font-size: 1.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .auth-card .form-label {
            font-weight: 600;
            color: var(--text-dark);
            text-align: left;
            display: block;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.85rem 1rem;
            border: 1px solid var(--border-color);
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(156, 39, 176, 0.25);
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            border-radius: 10px;
            font-weight: 600;
            padding: 0.95rem 1.5rem;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(156, 39, 176, 0.2);
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(156, 39, 176, 0.3);
        }
        .link-cadastro {
            font-weight: 600;
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .link-cadastro:hover {
            color: var(--dark-color);
        }
        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
            padding: 0.8rem 1.2rem;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2>
            <i class="fas fa-tasks me-2" style="color: var(--primary-color);"></i> Login  
        </h2>
        <?php echo $mensagem_alerta; ?>
        <form method="POST">
            <div class="mb-3 text-start">
                <label for="email" class="form-label">E-mail:</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="seu.email@exemplo.com">
            </div>

            <div class="mb-4 text-start">
                <label for="senha" class="form-label">Senha:</label>
                <input type="password" id="senha" name="senha" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                <i class="fas fa-sign-in-alt me-1"></i> Entrar
            </button>
        </form>
        <p class="text-center mt-4 mb-0 text-muted">
            Não tem conta? <a href="cadastrar.php" class="link-cadastro">Criar Conta</a>
        </p>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>