<?php
// conexao.php - Configuração PDO
// ESSENCIAL: Ajuste estas credenciais para o seu ambiente local (XAMPP/WAMP)

// Constantes de conexão
define('DB_HOST', 'localhost'); // Geralmente 'localhost'
define('DB_NAME', 'norte_tasks'); // Nome do banco de dados que você vai criar (veja SQL abaixo)
define('DB_USER', 'root'); // Usuário do banco de dados (Geralmente 'root' no XAMPP)
define('DB_PASS', ''); // Senha do banco de dados (Geralmente vazia '' no XAMPP)
define('DB_CHARSET', 'utf8mb4');

$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
     // Em ambiente de produção, substitua $e->getMessage() por uma mensagem genérica
     die("Falha na conexão com o banco de dados: " . $e->getMessage()); 
}

// $pdo está agora disponível para uso em todos os arquivos que incluírem 'conexao.php'
?>