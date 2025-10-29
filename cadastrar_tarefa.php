<?php
// Arquivo: cadastrar_tarefa.php - Versão Lilás/Preto/Branco
include 'verifica_login.php';
include 'conexao.php';

$mensagem_alerta = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $status = 'Pendente'; 
    $usuario_id_logado = $usuario_id;

    if (empty($titulo)) {
        $mensagem_alerta = "<div class='alert alert-danger' role='alert'>O campo Título é obrigatório.</div>";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, status, usuario_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$titulo, $descricao, $status, $usuario_id_logado]);
            
            header("Location: dashboard.php?msg=create_ok");
            exit();

        } catch (PDOException $e) {
            $mensagem_alerta = "<div class='alert alert-danger' role='alert'>Erro de Banco de Dados: Não foi possível salvar a tarefa.</div>";
        }
    }
}

$titulo_pagina = "Cadastrar Nova Tarefa";
include 'template_header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-7 col-xl-6">
        <div class="card shadow-lg border-0">
            <div class="card-header text-center" style="background-color: #EDE7F6; color: var(--primary-color);">
                <h3 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i> Criar Nova Tarefa</h3>
            </div>
            <div class="card-body p-4 p-md-5">
                <?php echo $mensagem_alerta; ?>
                
                <form method="POST">
                    <div class="mb-4">
                        <label for="titulo" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" id="titulo" name="titulo" class="form-control form-control-lg" required value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>" placeholder="Ex: Planejar reunião com a equipe">
                    </div>

                    <div class="mb-4">
                        <label for="descricao" class="form-label">Descrição (Opcional)</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="5" placeholder="Detalhes da tarefa..."><?php echo htmlspecialchars($_POST['descricao'] ?? ''); ?></textarea>
                    </div>

                    <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-4">
                        <a href="dashboard.php" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times me-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-save me-1"></i> Salvar Tarefa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'template_footer.php'; ?>