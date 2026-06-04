<?php
require_once 'auth.php';
verificarPermissao('super_admin');

$mensagem = '';
$erro = '';

// Update system settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_sistema = filter_input(INPUT_POST, 'nome_sistema', FILTER_SANITIZE_STRING);
    $email_contato = filter_input(INPUT_POST, 'email_contato', FILTER_SANITIZE_EMAIL);
    $telefone_contato = filter_input(INPUT_POST, 'telefone_contato', FILTER_SANITIZE_STRING);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);
    $cnpj = filter_input(INPUT_POST, 'cnpj', FILTER_SANITIZE_STRING);
    
    // Save settings to a JSON file or database table
    $settings = [
        'nome_sistema' => $nome_sistema,
        'email_contato' => $email_contato,
        'telefone_contato' => $telefone_contato,
        'endereco' => $endereco,
        'cnpj' => $cnpj,
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    if (file_put_contents('config.json', json_encode($settings))) {
        $mensagem = 'Configurações salvas com sucesso!';
    } else {
        $erro = 'Erro ao salvar configurações!';
    }
}

// Load current settings
$settings = [];
if (file_exists('config.json')) {
    $settings = json_decode(file_get_contents('config.json'), true);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Sistema Farmacêutico</title>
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
                                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Configurações do Sistema</h5>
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
                                
                                <form method="POST" action="">
                                    <div class="mb-3">
                                        <label for="nome_sistema" class="form-label">Nome do Sistema</label>
                                        <input type="text" class="form-control" name="nome_sistema" id="nome_sistema" 
                                               value="<?php echo htmlspecialchars($settings['nome_sistema'] ?? 'Farmácia Saúde'); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="cnpj" class="form-label">CNPJ</label>
                                        <input type="text" class="form-control" name="cnpj" id="cnpj" 
                                               value="<?php echo htmlspecialchars($settings['cnpj'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="email_contato" class="form-label">Email de Contato</label>
                                        <input type="email" class="form-control" name="email_contato" id="email_contato" 
                                               value="<?php echo htmlspecialchars($settings['email_contato'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="telefone_contato" class="form-label">Telefone de Contato</label>
                                        <input type="text" class="form-control" name="telefone_contato" id="telefone_contato" 
                                               value="<?php echo htmlspecialchars($settings['telefone_contato'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="endereco" class="form-label">Endereço</label>
                                        <textarea class="form-control" name="endereco" id="endereco" rows="3"><?php echo htmlspecialchars($settings['endereco'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <hr class="my-4">
                                    
                                    <h6 class="mb-3">Backup do Banco de Dados</h6>
                                    
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-success" onclick="realizarBackup()">
                                            <i class="fas fa-database me-2"></i>Realizar Backup
                                        </button>
                                    </div>
                                    
                                    <hr class="my-4">
                                    
                                    <h6 class="mb-3">Cache do Sistema</h6>
                                    
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-warning" onclick="limparCache()">
                                            <i class="fas fa-trash-alt me-2"></i>Limpar Cache
                                        </button>
                                    </div>
                                    
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Salvar Configurações
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informações do Sistema</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="200">Versão do PHP:</th>
                                        <td><?php echo phpversion(); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Versão do MySQL:</th>
                                        <td><?php echo $pdo->getAttribute(PDO::ATTR_SERVER_VERSION); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Sistema Operacional:</th>
                                        <td><?php echo php_uname(); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Último Backup:</th>
                                        <td><?php echo $settings['last_backup'] ?? 'Nunca realizado'; ?></td>
                                    </tr>
                                </table>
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
        function realizarBackup() {
            Swal.fire({
                title: 'Confirmar Backup',
                text: 'Deseja realizar backup do banco de dados?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sim, realizar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'backup.php';
                }
            });
        }
        
        function limparCache() {
            Swal.fire({
                title: 'Confirmar',
                text: 'Deseja limpar o cache do sistema?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sim, limpar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('limpar_cache.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Sucesso!', 'Cache limpo com sucesso!', 'success');
                            } else {
                                Swal.fire('Erro!', 'Erro ao limpar cache!', 'error');
                            }
                        });
                }
            });
        }
    </script>
</body>
</html>