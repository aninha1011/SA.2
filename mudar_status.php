<?php
// Arquivo: mudar_status.php - Ação Padrão
include 'verifica_login.php';
include 'conexao.php';

$id = $_GET['id'] ?? null;
$novo_status = $_GET['status'] ?? null;
$status_validos = ['Pendente', 'Em Andamento', 'Concluída'];

if ($id && is_numeric($id) && in_array($novo_status, $status_validos)) {
    try {
        // Garante que o usuário só pode mudar o status de suas próprias tarefas
        $stmt = $pdo->prepare("UPDATE tarefas SET status = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$novo_status, $id, $usuario_id]);

        if ($stmt->rowCount() > 0) {
            header("Location: dashboard.php?msg=status_ok");
            exit();
        } else {
            // Tarefa não encontrada ou não pertence ao usuário
            header("Location: dashboard.php?msg=status_fail_perm");
            exit();
        }
    } catch (PDOException $e) {
        // Erro de banco de dados
        header("Location: dashboard.php?msg=status_fail_db");
        exit();
    }
}

// Redireciona para o dashboard se os parâmetros forem inválidos
header("Location: dashboard.php");
exit();
?>