<?php
require_once 'auth.php';
verificarLogin();

$stmt = $pdo->query("SELECT * FROM fornecedores ORDER BY nome");
$fornecedores = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fornecedores - Sistema Farmacêutico</title>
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
                    <h4><i class="fas fa-truck me-2"></i>Fornecedores</h4>
                    <button class="btn btn-primary" onclick="openModal('fornecedorModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Novo Fornecedor
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover" id="fornecedoresTable">
                        <thead>
                            <tr>
                                <th>ID</th><th>Nome</th><th>CNPJ</th><th>Telefone</th><th>Email</th><th>Contato</th><th>Cidade</th><th>Status</th><th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($fornecedores as $forn): ?>
                            <tr>
                                <td><?php echo $forn['id']; ?></td>
                                <td><?php echo htmlspecialchars($forn['nome']); ?></td>
                                <td><?php echo htmlspecialchars($forn['cnpj']); ?></td>
                                <td><?php echo htmlspecialchars($forn['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($forn['email']); ?></td>
                                <td><?php echo htmlspecialchars($forn['contato_nome']); ?></td>
                                <td><?php echo htmlspecialchars($forn['cidade']); ?></td>
                                <td><span class="badge <?php echo $forn['status'] == 'ativo' ? 'badge-active' : 'badge-inactive'; ?>"><?php echo ucfirst($forn['status']); ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModal('fornecedorModal', 'edit', <?php echo $forn['id']; ?>)"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteItem('fornecedor_excluir.php?id=<?php echo $forn['id']; ?>', '<?php echo htmlspecialchars($forn['nome']); ?>')"><i class="fas fa-trash"></i></button>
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
    <div class="modal fade" id="fornecedorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-truck me-2"></i>Cadastro de Fornecedor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="fornecedorForm" action="fornecedor_salvar.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" id="fornecedor_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome *</label>
                                <input type="text" class="form-control" name="nome" id="forn_nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cnpj" class="form-label">CNPJ</label>
                                <input type="text" class="form-control" name="cnpj" id="forn_cnpj">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" name="telefone" id="forn_telefone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="forn_email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contato_nome" class="form-label">Contato</label>
                                <input type="text" class="form-control" name="contato_nome" id="forn_contato_nome">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cidade" class="form-label">Cidade</label>
                                <input type="text" class="form-control" name="cidade" id="forn_cidade">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status" id="forn_status">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm('fornecedorForm', 'fornecedor_salvar.php', 'Fornecedor salvo com sucesso!')">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function loadDataToForm(modalId, id) {
            fetch(`fornecedor_editar.php?id=${id}`).then(r=>r.json()).then(d=>{
                if(d.success) {
                    document.getElementById('fornecedor_id').value = d.fornecedor.id;
                    document.getElementById('forn_nome').value = d.fornecedor.nome;
                    document.getElementById('forn_cnpj').value = d.fornecedor.cnpj || '';
                    document.getElementById('forn_telefone').value = d.fornecedor.telefone || '';
                    document.getElementById('forn_email').value = d.fornecedor.email || '';
                    document.getElementById('forn_contato_nome').value = d.fornecedor.contato_nome || '';
                    document.getElementById('forn_cidade').value = d.fornecedor.cidade || '';
                    document.getElementById('forn_status').value = d.fornecedor.status;
                }
            });
        }
    </script>
</body>
</html>
