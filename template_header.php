<?php 
// template_header.php - Versão Gestor de Tarefas (Lilás/Preto/Branco)
$titulo_pagina = $titulo_pagina ?? "Gestor de Tarefas"; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?> - Gestor de Tarefas</title>
    
    
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    
<style>
        :root {
            /* Paleta Lilás/Preto/Branco */
            --primary-color: #9C27B0;   /* Lilás/Roxo Principal */
            --primary-hover: #7B1FA2;   /* Lilás mais escuro para hover */
            --dark-color: #ac61b9ff;      /* Preto/Cinza escuro para Navbar e texto principal */
            --light-bg: #F8F9FA;        /* Fundo bem claro, quase branco */
            --card-bg: #FFFFFF;         /* Fundo do card branco puro */
            --border-color: #E0E0E0;    /* Cinza claro para bordas */
            --text-dark: #212529;       /* Texto escuro */
            
            /* Cores de Destaque */
            --danger-color: #DC3545;    /* Vermelho para Perigo (Excluir) */
            --info-color: #0D6EFD;      /* Azul para Informação (Mover/Iniciar) */
            --warning-color: #86b99aff;   /* Amarelo para Em Andamento */
            --success-color: #28A745;   /* Verde para Concluída (mantendo o verde para o conceito de 'sucesso') */
            
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            color: var(--text-dark);
        }

        /* Navbar Styling */
        .navbar {
            background-color: var(--dark-color) !important;
            box-shadow: 0 4px 10px var(--shadow-medium);
        }
        .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            color: white !important;
            font-size: 1.2rem;
        }
        .user-info-text {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            font-size: 0.95rem;
        }
        /* Botão "Sair" */
        .btn-logout {
            color: white !important; 
            border: 1px solid white;
            background-color: transparent;
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .btn-logout:hover {
            background-color: white;
            color: var(--dark-color) !important;
        }
        
        /* Botões Primários (Lilás) */
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            transition: all 0.3s ease;
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: white;
        }
        
        /* Kanban Styles (mantidas do passo anterior) */
        .kanban-column {
            background-color: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 4px 12px var(--shadow-light);
            padding: 10px;
        }
        .kanban-column-header {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Cores de status */
        .header-Pendente { border-color: var(--danger-color); color: var(--danger-color); }
        .header-EmAndamento { border-color: var(--warning-color); color: var(--warning-color); }
        .header-Concluída { border-color: var(--success-color); color: var(--success-color); }
        
        /* Card da Tarefa */
        .kanban-task-card {
            border: 1px solid var(--border-color);
            border-left: 5px solid; 
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 1px 3px var(--shadow-light);
            background-color: var(--card-bg);
        }
        .task-border-Pendente { border-left-color: var(--danger-color); }
        .task-border-EmAndamento { border-left-color: var(--warning-color); }
        .task-border-Concluída { border-left-color: var(--success-color); }
        
        /* Ações na Tarefa */
        .btn-editar {
            background-color: var(--warning-color);
            color: var(--text-dark);
            border: none;
            padding: 0.2rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 4px;
        }
        .btn-excluir {
            background-color: var(--danger-color); /* Vermelho */
            color: white;
            border: none;
            padding: 0.2rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 4px;
        }
        .btn-mover {
            background-color: var(--info-color); /* Azul */
            color: white;
            border: none;
            padding: 0.2rem 0.5rem;
            font-size: 0.8rem;
            border-radius: 4px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid container-xl">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tasks me-2"></i> Gestor de Tarefas
            </a>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <li class="nav-item me-3">
                            <span class="user-info-text">
                                Bem-vindo(a), <?php echo htmlspecialchars($usuario_nome ?? 'Usuário'); ?>!
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-logout" href="logout.php">
                                Sair
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container-fluid container-xl flex-grow-1 mt-5 pt-4">