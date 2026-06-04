<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-hospital me-2"></i>Farmácia Saúde</h3>
        <p>Sistema de Gestão</p>
    </div>
    
    <ul class="components list-unstyled">
        <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        
        <?php if (temPermissao('admin')): ?>
        <li class="<?php echo $current_page == 'usuarios.php' ? 'active' : ''; ?>">
            <a href="usuarios.php">
                <i class="fas fa-users"></i> Usuários
            </a>
        </li>
        <?php endif; ?>
        
        <li class="<?php echo $current_page == 'medicamentos.php' ? 'active' : ''; ?>">
            <a href="medicamentos.php">
                <i class="fas fa-capsules"></i> Medicamentos
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'categorias.php' ? 'active' : ''; ?>">
            <a href="categorias.php">
                <i class="fas fa-tags"></i> Categorias
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'clientes.php' ? 'active' : ''; ?>">
            <a href="clientes.php">
                <i class="fas fa-user-friends"></i> Clientes
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'fornecedores.php' ? 'active' : ''; ?>">
            <a href="fornecedores.php" target="_blank" rel="noopener noreferrer">
                <i class="fas fa-truck"></i> Fornecedores
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'vendas.php' ? 'active' : ''; ?>">
            <a href="vendas.php">
                <i class="fas fa-shopping-cart"></i> Vendas
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'estoque.php' ? 'active' : ''; ?>">
            <a href="estoque.php">
                <i class="fas fa-boxes"></i> Estoque
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'relatorios.php' ? 'active' : ''; ?>">
            <a href="relatorios.php">
                <i class="fas fa-chart-bar"></i> Relatórios
            </a>
        </li>
        
        <li class="<?php echo $current_page == 'perfil.php' ? 'active' : ''; ?>">
            <a href="perfil.php">
                <i class="fas fa-user-circle"></i> Perfil
            </a>
        </li>
        
        <?php if (temPermissao('super_admin')): ?>
        <li class="<?php echo $current_page == 'configuracoes.php' ? 'active' : ''; ?>">
            <a href="configuracoes.php">
                <i class="fas fa-cog"></i> Configurações
            </a>
        </li>
        <?php endif; ?>
        
        <li>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </li>
    </ul>
</div>