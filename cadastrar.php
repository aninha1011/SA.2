<?php
// cadastrar.php - Versão Lilás/Preto/Branco (Gestor de Tarefas)
session_start();
include 'conexao.php'; 

$mensagem_alerta = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($senha) || empty($confirma_senha)) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Todos os campos são obrigatórios.</div>";
    } elseif ($senha !== $confirma_senha) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>As senhas não coincidem.</div>";
    } else {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

        try {
            $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ?");
            $stmt_check->execute([$email]);
            if ($stmt_check->fetchColumn() > 0) {
                $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Este e-mail já está cadastrado.</div>";
            } else {
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
                $stmt->execute([$nome, $email, $senha_hash]);
                $mensagem_alerta = "<div class='alert alert-success' role='alert'>Usuário cadastrado com sucesso! Faça o login.</div>";
            }
        } catch (PDOException $e) {
            $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Erro ao cadastrar: Falha na comunicação com o banco de dados.</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Tarefas - Cadastro</title>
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
            max-width: 450px;
            text-align: center;
        }
        .auth-card h2 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: var(--primary-color);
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
        .link-login {
            font-weight: 600;
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .link-login:hover {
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
            <i class="fas fa-user-plus me-2" style="color: var(--primary-color);"></i> Criar Sua Conta
        </h2>
        <?php echo $mensagem_alerta; ?>
        <form method="POST">
            <div class="mb-3 text-start">
                <label for="nome" class="form-label">Nome:</label>
                <input type="text" id="nome" name="nome" class="form-control" required value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>">
            </div>

            <div class="mb-3 text-start">
                <label for="email" class="form-label">E-mail:</label>
                <input type="email" id="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>

            <div class="mb-3 text-start">
                <label for="senha" class="form-label">Senha:</label>
                <input type="password" id="senha" name="senha" class="form-control" required>
            </div>

            <div class="mb-4 text-start">
                <label for="confirma_senha" class="form-label">Confirmar Senha:</label>
                <input type="password" id="confirma_senha" name="confirma_senha" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary-custom btn-lg w-100">
                <i class="fas fa-check-circle me-1"></i> Cadastrar
            </button>
        </form>
        <p class="text-center mt-4 mb-0 text-muted">
            Já tem conta? <a href="login.php" class="link-login">Fazer Login</a>
        </p>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>