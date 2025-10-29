<?php
// Arquivo: editar_tarefa.php - Versão Lilás/Preto/Branco
include 'verifica_login.php';
include 'conexao.php';

$mensagem_alerta = '';
$tarefa = null;
$id = $_GET['id'] ?? null;
$status_opcoes = ['Pendente', 'Em Andamento', 'Concluída'];

// ... (Lógica de Carregamento e Processamento POST permanece a mesma) ...

if (!$id || !is_numeric($id)) {
    header("Location: dashboard.php");
    exit();
}

// 1. Carregar a tarefa
try {
    $stmt = $pdo->prepare("SELECT id, titulo, descricao, status, usuario_id FROM tarefas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    $tarefa = $stmt->fetch();

    if (!$tarefa) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Tarefa não encontrada ou acesso negado.</div>";
        $id = null;
    }
} catch (PDOException $e) {
    $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Erro ao carregar a tarefa: Falha de comunicação.</div>";
    $id = null;
}

// 2. Processar a edição
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $id) {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = $_POST['status'] ?? '';

    if (empty($titulo)) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>O campo Título é obrigatório.</div>";
    } elseif (!in_array($status, $status_opcoes)) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Status inválido.</div>";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$titulo, $descricao, $status, $id, $usuario_id]);
            
            header("Location: dashboard.php?msg=edit_ok");
            exit();

        } catch (PDOException $e) {
            $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Erro ao atualizar a tarefa: Falha no banco de dados.</div>";
        }
    }
    
    if (isset($tarefa)) {
        $tarefa['titulo'] = $titulo;
        $tarefa['descricao'] = $descricao;
        $tarefa['status'] = $status;
    }
}

$titulo_pagina = "Editar Tarefa";
include 'template_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7 col-xl-6">
        <div class="card shadow-lg border-0">
            <div class="card-header text-center" style="background-color: #EDE7F6; color: var(--primary-color);">
                <h3 class="mb-0 fw-bold"><i class="fas fa-edit me-2"></i> Editar Tarefa</h3>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php echo $mensagem_alerta; ?>
                
                <?php if ($tarefa): ?>
                <form method="POST">
                    <div class="mb-4">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" id="titulo" name="titulo" class="form-control form-control-lg" required value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" placeholder="Ex: Planejar reunião com a equipe">
                    </div>

                    <div class="mb-4">
                        <label for="descricao" class="form-label">Descrição (Opcional)</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="5" placeholder="Detalhes da tarefa..."><?php echo htmlspecialchars($tarefa['descricao']); ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select form-control-lg" required>
                            <?php foreach ($status_opcoes as $op): ?>
                                <option value="<?php echo $op; ?>" <?php echo ($tarefa['status'] == $op) ? 'selected' : ''; ?>>
                                    <?php echo $op; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-4">
                        <a href="dashboard.php" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-save me-1"></i> Salvar Edições
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'template_footer.php'; ?>