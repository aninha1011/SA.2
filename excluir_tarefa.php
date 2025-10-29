<?php
// Arquivo: excluir_tarefa.php - Ação Padrão
include 'verifica_login.php';
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;

    if ($id && is_numeric($id)) {
        try {
            // Garante que o usuário só pode excluir suas próprias tarefas
            $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$id, $usuario_id]);

            if ($stmt->rowCount() > 0) {
                header("Location: dashboard.php?msg=delete_ok");
                exit();
            } else {
                // Tarefa não existe ou não pertence ao usuário logado
                header("Location: dashboard.php?msg=delete_fail_perm");
                exit();
            }
        } catch (PDOException $e) {
            // Em caso de erro de banco de dados
            header("Location: dashboard.php?msg=delete_fail_db");
            exit();
        }
    }
}

// Redireciona para o dashboard se o acesso não for POST ou o ID for inválido
header("Location: dashboard.php");
exit();
?>