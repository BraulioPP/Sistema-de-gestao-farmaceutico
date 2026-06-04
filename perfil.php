<?php
require_once 'auth.php';
verificarLogin();

$mensagem = '';
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $senha_atual = $_POST['senha_atual'];
    $nova_senha = $_POST['nova_senha'];
    
    // Verify current password
    $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['usuario_id']]);
    $usuario = $stmt->fetch();
    
    if (!password_verify($senha_atual, $usuario['senha'])) {
        $erro = 'Senha atual incorreta!';
    } else {
        try {
            if (!empty($nova_senha)) {
                $hashed_password = password_hash($nova_senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ?, senha = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $hashed_password, $_SESSION['usuario_id']]);
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, telefone = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $telefone, $_SESSION['usuario_id']]);
            }
            
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_email'] = $email;
            
            $mensagem = 'Perfil atualizado com sucesso!';
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar perfil: ' . $e->getMessage();
        }
    }
}

// Get user data
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Sistema Farmacêutico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="wrapper">
        <?php include 'sidebar.php'; ?>
        
        <div id="content">
            <?php include 'header.php'; ?>
            
            <div class="container-fluid p-4">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Meu Perfil</h5>
                            </div>
                            <div class="card-body">
                                <?php if ($mensagem): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i><?php echo $mensagem; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($erro): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $erro; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="POST" action="" class="needs-validation" novalidate>
                                    <div class="mb-3">
                                        <label for="nome" class="form-label">Nome Completo *</label>
                                        <input type="text" class="form-control" name="nome" id="nome" value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" name="email" id="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="telefone" class="form-label">Telefone</label>
                                        <input type="text" class="form-control" name="telefone" id="telefone" value="<?php echo htmlspecialchars($usuario['telefone']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="perfil" class="form-label">Perfil</label>
                                        <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('_', ' ', $usuario['perfil'])); ?>" disabled>
                                    </div>
                                    
                                    <hr class="my-4">
                                    
                                    <h6 class="mb-3">Alterar Senha</h6>
                                    
                                    <div class="mb-3">
                                        <label for="senha_atual" class="form-label">Senha Atual *</label>
                                        <input type="password" class="form-control" name="senha_atual" id="senha_atual" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="nova_senha" class="form-label">Nova Senha</label>
                                        <input type="password" class="form-control" name="nova_senha" id="nova_senha">
                                        <small class="text-muted">Deixe em branco para manter a senha atual</small>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="confirmar_senha" class="form-label">Confirmar Nova Senha</label>
                                        <input type="password" class="form-control" id="confirmar_senha">
                                    </div>
                                    
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Atualizar Perfil
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Estatísticas</h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-4 mb-3">
                                        <div class="border rounded p-3">
                                            <i class="fas fa-shopping-cart fa-2x text-primary mb-2"></i>
                                            <h3>
                                                <?php
                                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vendas WHERE usuario_id = ?");
                                                $stmt->execute([$_SESSION['usuario_id']]);
                                                echo $stmt->fetch()['total'];
                                                ?>
                                            </h3>
                                            <p class="text-muted mb-0">Vendas Realizadas</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="border rounded p-3">
                                            <i class="fas fa-dollar-sign fa-2x text-success mb-2"></i>
                                            <h3>
                                                KZ <?php
                                                $stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE usuario_id = ? AND DATE(data_venda) = CURDATE()");
                                                $stmt->execute([$_SESSION['usuario_id']]);
                                                echo number_format($stmt->fetch()['total'], 2, ',', '.');
                                                ?>
                                            </h3>
                                            <p class="text-muted mb-0">Vendas Hoje</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="border rounded p-3">
                                            <i class="fas fa-calendar-alt fa-2x text-warning mb-2"></i>
                                            <h3>
                                                <?php
                                                $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vendas WHERE usuario_id = ? AND MONTH(data_venda) = MONTH(CURDATE())");
                                                $stmt->execute([$_SESSION['usuario_id']]);
                                                echo $stmt->fetch()['total'];
                                                ?>
                                            </h3>
                                            <p class="text-muted mb-0">Vendas no Mês</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'footer.php'; ?>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        // Password confirmation validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const novaSenha = document.getElementById('nova_senha').value;
            const confirmarSenha = document.getElementById('confirmar_senha').value;
            
            if (novaSenha && novaSenha !== confirmarSenha) {
                e.preventDefault();
                Swal.fire('Erro!', 'As senhas não coincidem!', 'error');
            }
        });
    </script>
</body>
</html>