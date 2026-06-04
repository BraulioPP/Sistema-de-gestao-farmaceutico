<?php
require_once 'auth.php';
verificarLogin();

$stmt = $pdo->query("SELECT * FROM categorias ORDER BY nome");
$categorias = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorias - Sistema Farmacêutico</title>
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
                    <h4><i class="fas fa-tags me-2"></i>Categorias de Medicamentos</h4>
                    <button class="btn btn-primary" onclick="openModal('categoriaModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Nova Categoria
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Descrição</th>
                                <th>Status</th>
                                <th>Total Medicamentos</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categorias as $categoria): 
                                $stmt_med = $pdo->prepare("SELECT COUNT(*) as total FROM medicamentos WHERE categoria_id = ?");
                                $stmt_med->execute([$categoria['id']]);
                                $total_med = $stmt_med->fetch()['total'];
                            ?>
                            <tr>
                                <td><?php echo $categoria['id']; ?></td>
                                <td><?php echo htmlspecialchars($categoria['nome']); ?></td>
                                <td><?php echo htmlspecialchars($categoria['descricao']); ?></td>
                                <td>
                                    <span class="badge <?php echo $categoria['status'] == 'ativo' ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo ucfirst($categoria['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $total_med; ?> medicamentos</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModal('categoriaModal', 'edit', <?php echo $categoria['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($total_med == 0): ?>
                                    <button class="btn btn-sm btn-danger" onclick="deleteItem('categoria_excluir.php?id=<?php echo $categoria['id']; ?>', '<?php echo htmlspecialchars($categoria['nome']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled title="Não pode excluir categoria com medicamentos">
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
    
    <!-- Categoria Modal -->
    <div class="modal fade" id="categoriaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-tag me-2"></i>Cadastro de Categoria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="categoriaForm" action="categoria_salvar.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" id="categoria_id">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome *</label>
                            <input type="text" class="form-control" name="nome" id="cat_nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <textarea class="form-control" name="descricao" id="cat_descricao" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status" id="cat_status">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm('categoriaForm', 'categoria_salvar.php', 'Categoria salva com sucesso!')">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function loadDataToForm(modalId, id) {
            fetch(`categoria_editar.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('categoria_id').value = data.categoria.id;
                        document.getElementById('cat_nome').value = data.categoria.nome;
                        document.getElementById('cat_descricao').value = data.categoria.descricao;
                        document.getElementById('cat_status').value = data.categoria.status;
                    }
                });
        }
    </script>
</body>
</html>