<?php
// verifica_login.php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    // Redireciona para o login se não houver ID de usuário na sessão
    header("Location: login.php");
    exit();
}

// Se o usuário estiver logado, as variáveis de sessão são carregadas para uso fácil
$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];

// Este arquivo deve ser incluído no topo de dashboard.php, cadastrar_tarefa.php e editar_tarefa.php
?>