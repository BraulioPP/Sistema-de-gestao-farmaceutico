<?php
require_once 'auth.php';
verificarPermissao('admin');

$stmt = $pdo->query("SELECT * FROM usuarios ORDER BY nome");
$usuarios = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - Sistema Farmacêutico</title>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4><i class="fas fa-users me-2"></i>Usuários do Sistema</h4>
                    <button class="btn btn-primary" onclick="openModal('usuarioModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Novo Usuário
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Email</th>
                                <th>Perfil</th>
                                <th>Telefone</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                            <tr>
                                <td><?php echo $usuario['id']; ?></td>
                                <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td>
                                    <?php
                                    $perfil_nome = [
                                        'super_admin' => 'Super Admin',
                                        'admin' => 'Admin',
                                        'atendente' => 'Atendente'
                                    ];
                                    echo $perfil_nome[$usuario['perfil']];
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($usuario['telefone']); ?></td>
                                <td>
                                    <span class="badge <?php echo $usuario['status'] == 'ativo' ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo ucfirst($usuario['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModal('usuarioModal', 'edit', <?php echo $usuario['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($usuario['perfil'] !== 'super_admin'): ?>
                                    <button class="btn btn-sm btn-danger" onclick="deleteItem('usuario_excluir.php?id=<?php echo $usuario['id']; ?>', '<?php echo htmlspecialchars($usuario['nome']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <?php include 'footer.php'; ?>
        </div>
    </div>
    
    <!-- User Modal -->
    <div class="modal fade" id="usuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user me-2"></i>Cadastro de Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="usuarioForm" action="usuario_salvar.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" id="usuario_id">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome *</label>
                            <input type="text" class="form-control" name="nome" id="nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha <?php echo isset($usuario) ? '(Deixe em branco para manter)' : '*'; ?></label>
                            <input type="password" class="form-control" name="senha" id="senha" <?php echo !isset($usuario) ? 'required' : ''; ?>>
                        </div>
                        <div class="mb-3">
                            <label for="perfil" class="form-label">Perfil *</label>
                            <select class="form-select" name="perfil" id="perfil" required>
                                <option value="">Selecione</option>
                                <option value="super_admin">Super Admin</option>
                                <option value="admin">Admin</option>
                                <option value="atendente">Atendente</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="text" class="form-control" name="telefone" id="telefone">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm('usuarioForm', 'usuario_salvar.php', 'Usuário salvo com sucesso!')">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function loadDataToForm(modalId, id) {
            fetch(`usuario_editar.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('usuario_id').value = data.usuario.id;
                        document.getElementById('nome').value = data.usuario.nome;
                        document.getElementById('email').value = data.usuario.email;
                        document.getElementById('perfil').value = data.usuario.perfil;
                        document.getElementById('telefone').value = data.usuario.telefone;
                        document.getElementById('status').value = data.usuario.status;
                        document.getElementById('senha').required = false;
                    }
                });
        }
    </script>
</body>
</html>