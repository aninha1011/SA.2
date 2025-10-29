<?php
// Arquivo: dashboard.php - Versão Lilás/Preto/Branco (Frase Otimizada - Sem Negrito)
include 'verifica_login.php'; 
include 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];

$tarefas_agrupadas = ['Pendente' => [], 'Em Andamento' => [], 'Concluída' => []];
$mensagem_alerta = '';

// Lógica de Mensagens (feedback ao usuário)
if (isset($_GET['msg'])) {
    $tipo = 'success';
    $texto = '';
    
    switch ($_GET['msg']) {
        case 'create_ok': $texto = 'Tarefa criada com sucesso!'; break;
        case 'edit_ok': $texto = 'Tarefa atualizada com sucesso!'; break;
        case 'delete_ok': $texto = 'Tarefa excluída com sucesso!'; $tipo = 'danger'; break;
        case 'status_ok': $texto = 'Status da tarefa alterado com sucesso!'; break;
        case 'delete_fail_perm':
        case 'status_fail_perm': $texto = 'Erro: Ação negada. A tarefa não foi encontrada ou não pertence a você.'; $tipo = 'danger'; break;
        default: $texto = 'Operação realizada com sucesso.'; break;
    }
    $mensagem_alerta = "<div class='alert alert-{$tipo} alert-dismissible fade show' role='alert'>
                            <i class='fas fa-info-circle me-2'></i> {$texto}
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                        </div>";
}

// Lógica de Carregamento de Tarefas
try {
    $stmt = $pdo->prepare("SELECT id, titulo, descricao, status, data_criacao FROM tarefas WHERE usuario_id = ? ORDER BY data_criacao DESC");
    $stmt->execute([$usuario_id]);
    $tarefas = $stmt->fetchAll();

    foreach ($tarefas as $tarefa) {
        if (isset($tarefas_agrupadas[$tarefa['status']])) {
            $tarefas_agrupadas[$tarefa['status']][] = $tarefa;
        }
    }
} catch (PDOException $e) {
    $mensagem_alerta = "<div class='alert alert-danger' role='alert'>
                            <i class='fas fa-exclamation-triangle me-2'></i> Erro ao carregar tarefas: Falha no banco de dados.
                        </div>";
}

$status_info = [
    'Pendente' => ['cor_class' => 'danger', 'icone' => 'fa-hourglass-half', 'label' => 'Pendente'], 
    'Em Andamento' => ['cor_class' => 'warning', 'icone' => 'fa-spinner fa-spin', 'label' => 'Em Andamento'], 
    'Concluída' => ['cor_class' => 'success', 'icone' => 'fa-check-double', 'label' => 'Concluída'], 
];

$titulo_pagina = "Gestão Pessoal de Tarefas";
include 'template_header.php';

echo $mensagem_alerta;
?>

<div class="d-flex justify-content-between align-items-center mb-5 pb-3">
    <h2 class="h3 fw-bold text-dark-emphasis">
        Gestão Pessoal de Tarefas
    </h2>

</div>

<?php if (empty($tarefas)): ?>
    <div class="alert text-center py-5 shadow-sm" role="alert" style="background-color: #EDE7F6; color: var(--text-dark); border-color: #D3D3F9;">
        <i class="fas fa-lightbulb fa-3x mb-3" style="color: var(--primary-color);"></i>
        <h4 class="alert-heading fw-bold">Comece a Organizar!</h4>
        <p class="lead mb-4">Clique em "Adicionar Nova Tarefa" abaixo para adicionar sua primeira atividade.</p>
        <a href="cadastrar_tarefa.php" class="btn btn-primary-custom btn-lg">
            <i class="fas fa-plus-circle me-2"></i> Adicionar Nova Tarefa
        </a>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-3 g-4 align-items-stretch">
        
        <?php foreach ($status_info as $status => $info): ?>
            <div class="col">
                <div class="kanban-column">
                    <div class="kanban-column-header header-<?php echo $status; ?>">
                        <span><?php echo $info['label']; ?></span>
                        <span class="badge text-bg-secondary ms-2"><?php echo count($tarefas_agrupadas[$status]); ?></span>
                    </div>
                    <div class="column-body flex-grow-1">
                        <?php if (empty($tarefas_agrupadas[$status])): ?>
                            <div class="text-center text-muted p-4 border rounded" style="background-color: var(--light-bg);">
                                <small>Nenhuma tarefa neste status.</small>
                            </div>
                        <?php else: ?>
                            
                            <?php foreach ($tarefas_agrupadas[$status] as $tarefa): ?>
                                <div class="kanban-task-card task-border-<?php echo $status; ?>">
                                    <h5 class="task-title fw-bold mb-1"><?php echo htmlspecialchars($tarefa['titulo']); ?></h5>
                                    <p class="task-description small text-muted mb-2">
                                        <?php echo nl2br(htmlspecialchars(substr($tarefa['descricao'], 0, 80) . (strlen($tarefa['descricao']) > 80 ? '...' : ''))); ?>
                                    </p>
                                    <small class="task-meta d-block mb-3">
                                        Criada em: <?php echo date('d/m/Y H:i', strtotime($tarefa['data_criacao'])); ?>
                                    </small>
                                    
                                    <div class="d-flex gap-2">
                                        <a href="editar_tarefa.php?id=<?php echo $tarefa['id']; ?>" class="btn btn-editar btn-sm">
                                            Editar
                                        </a>
                                        
                                        <form action="excluir_tarefa.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta tarefa?');" class="d-inline">
                                            <input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">
                                            <button type="submit" class="btn btn-excluir btn-sm">
                                                Excluir
                                            </button>
                                        </form>
                                        
                                        <div class="dropdown">
                                            <button class="btn btn-mover btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Mover para
                                            </button>
                                            <ul class="dropdown-menu">
                                                <?php foreach ($status_info as $target_status => $target_info): ?>
                                                    <?php if ($target_status !== $status): ?>
                                                        <li>
                                                            <a class="dropdown-item" href="mudar_status.php?id=<?php echo $tarefa['id']; ?>&status=<?php echo urlencode($target_status); ?>">
                                                                <?php echo $target_info['label']; ?>
                                                            </a>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
    </div>
<?php endif; ?>

<?php include 'template_footer.php'; ?>