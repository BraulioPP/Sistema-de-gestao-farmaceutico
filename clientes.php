<?php
require_once 'auth.php';
verificarLogin();

$stmt = $pdo->query("SELECT * FROM clientes ORDER BY nome");
$clientes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Sistema Farmacêutico</title>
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
                    <h4><i class="fas fa-user-friends me-2"></i>Clientes</h4>
                    <button class="btn btn-primary" onclick="openModal('clienteModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Novo Cliente
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover" id="clientesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Telefone</th>
                                <th>Email</th>
                                <th>Cidade</th>
                                <th>Data Cadastro</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo $cliente['id']; ?></td>
                                <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cpf']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['cidade']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($cliente['data_cadastro'])); ?></td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModal('clienteModal', 'edit', <?php echo $cliente['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteItem('cliente_excluir.php?id=<?php echo $cliente['id']; ?>', '<?php echo htmlspecialchars($cliente['nome']); ?>')">
                                        <i class="fas fa-trash"></i>
                                    </button>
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
    
    <!-- Cliente Modal -->
    <div class="modal fade" id="clienteModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-friends me-2"></i>Cadastro de Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="clienteForm" action="cliente_salvar.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" id="cliente_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" name="nome" id="cli_nome" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="cpf" class="form-label">CPF</label>
                                <input type="text" class="form-control" name="cpf" id="cli_cpf">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="rg" class="form-label">RG</label>
                                <input type="text" class="form-control" name="rg" id="cli_rg">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="data_nascimento" class="form-label">Data Nascimento</label>
                                <input type="date" class="form-control" name="data_nascimento" id="cli_data_nascimento">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" name="telefone" id="cli_telefone">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="celular" class="form-label">Celular</label>
                                <input type="text" class="form-control" name="celular" id="cli_celular">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="cli_email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="cep" class="form-label">CEP</label>
                                <input type="text" class="form-control" name="cep" id="cli_cep">
                            </div>
                            <div class="col-md-5 mb-3">
                                <label for="endereco" class="form-label">Endereço</label>
                                <input type="text" class="form-control" name="endereco" id="cli_endereco">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="numero" class="form-label">Número</label>
                                <input type="text" class="form-control" name="numero" id="cli_numero">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="complemento" class="form-label">Complemento</label>
                                <input type="text" class="form-control" name="complemento" id="cli_complemento">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="bairro" class="form-label">Bairro</label>
                                <input type="text" class="form-control" name="bairro" id="cli_bairro">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cidade" class="form-label">Cidade</label>
                                <input type="text" class="form-control" name="cidade" id="cli_cidade">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label for="estado" class="form-label">UF</label>
                                <select class="form-select" name="estado" id="cli_estado">
                                    <option value="">Selecione</option>
                                    <?php
                                    $estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                                    foreach ($estados as $uf) {
                                        echo "<option value=\"$uf\">$uf</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm('clienteForm', 'cliente_salvar.php', 'Cliente salvo com sucesso!')">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function loadDataToForm(modalId, id) {
            fetch(`cliente_editar.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const c = data.cliente;
                        document.getElementById('cliente_id').value = c.id;
                        document.getElementById('cli_nome').value = c.nome;
                        document.getElementById('cli_cpf').value = c.cpf;
                        document.getElementById('cli_rg').value = c.rg;
                        document.getElementById('cli_data_nascimento').value = c.data_nascimento;
                        document.getElementById('cli_telefone').value = c.telefone;
                        document.getElementById('cli_celular').value = c.celular;
                        document.getElementById('cli_email').value = c.email;
                        document.getElementById('cli_cep').value = c.cep;
                        document.getElementById('cli_endereco').value = c.endereco;
                        document.getElementById('cli_numero').value = c.numero;
                        document.getElementById('cli_complemento').value = c.complemento;
                        document.getElementById('cli_bairro').value = c.bairro;
                        document.getElementById('cli_cidade').value = c.cidade;
                        document.getElementById('cli_estado').value = c.estado;
                    }
                });
        }
        
        // Search functionality
        searchTable('searchInput', 'clientesTable');
        
        // CEP auto-complete
        document.getElementById('cli_cep')?.addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');
            if (cep.length === 8) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('cli_endereco').value = data.logradouro;
                            document.getElementById('cli_bairro').value = data.bairro;
                            document.getElementById('cli_cidade').value = data.localidade;
                            document.getElementById('cli_estado').value = data.uf;
                        }
                    });
            }
        });
    </script>
</body>
</html>