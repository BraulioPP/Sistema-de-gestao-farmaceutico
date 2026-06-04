<?php
$current_page = basename($_SERVER['PHP_SELF']);
require_once 'conexao.php';

$notifyStmt = $pdo->query("SELECT id, nome, validade, DATEDIFF(validade, CURDATE()) as dias_restantes FROM medicamentos WHERE validade IS NOT NULL AND DATEDIFF(validade, CURDATE()) <= 30 AND DATEDIFF(validade, CURDATE()) > 0 AND status = 'ativo' ORDER BY dias_restantes ASC LIMIT 5");
$notifyItems = $notifyStmt->fetchAll();
$notifyCount = count($notifyItems);
?>
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <button type="button" id="sidebarCollapse" class="btn btn-link">
            <i class="fas fa-bars"></i>
        </button>
        
        <div class="ms-auto">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item dropdown me-3">
                    <a class="nav-link position-relative" href="#" id="notifyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-bell"></i>
                        <?php if ($notifyCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo $notifyCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="notifyDropdown" style="min-width:320px;">
                        <li class="dropdown-header"><strong>Medicamentos próximos de expirar</strong></li>
                        <li><hr class="dropdown-divider"></li>
                        <?php if ($notifyCount === 0): ?>
                            <li class="px-3 text-muted">Nenhuma notificação</li>
                        <?php else: ?>
                            <?php foreach ($notifyItems as $item): 
                                $dias = intval($item['dias_restantes']);
                                $labelClass = $dias <= 15 ? 'bg-danger' : 'bg-warning text-dark';
                            ?>
                                <li class="px-2 py-2 d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="fw-bold"><?php echo htmlspecialchars($item['nome']); ?></div>
                                        <small class="text-muted">Validade: <?php echo date('d/m/Y', strtotime($item['validade'])); ?></small>
                                    </div>
                                    <span class="badge <?php echo $labelClass; ?>"><?php echo ($dias <= 15 ? 'CRÍTICO - ' : 'ATENÇÃO - ') . $dias . ' dias'; ?></span>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                            <?php endforeach; ?>
                            <li class="text-center"><a href="medicamentos.php">Ver todos</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user me-2"></i>Meu Perfil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>