<?php
require_once 'auth.php';
verificarLogin();

$stmt = $pdo->query("
    SELECT m.*, c.nome as categoria_nome, 
           DATEDIFF(m.validade, CURDATE()) as dias_para_expirar
    FROM medicamentos m 
    LEFT JOIN categorias c ON m.categoria_id = c.id 
    ORDER BY m.nome
");
$medicamentos = $stmt->fetchAll();

$categorias = $pdo->query("SELECT * FROM categorias WHERE status = 'ativo'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medicamentos - Sistema Farmacêutico</title>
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
                    <div>
                        <h4><i class="fas fa-capsules me-2"></i>Medicamentos</h4>
                        <p class="text-muted mb-0">Gerencie o estoque farmacêutico com rapidez e segurança.</p>
                    </div>
                    <button class="btn btn-primary" onclick="openModal('medicamentoModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Novo Medicamento
                    </button>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <input type="text" class="form-control" id="searchInput" placeholder="Pesquisar medicamentos...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover" id="medicamentosTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>QR Code</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço Venda</th>
                                <th>Quantidade</th>
                                <th>Estoque Mínimo</th>
                                <th>Validade</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicamentos as $med): 
                                $dias_restantes = $med['dias_para_expirar'];
                                $classe_alerta = '';
                                $texto_alerta = '';
                                
                                if ($dias_restantes !== null) {
                                    if ($dias_restantes <= 0) {
                                        $classe_alerta = 'bg-danger text-white';
                                        $texto_alerta = 'EXPIRADO';
                                    } elseif ($dias_restantes <= 15) {
                                        $classe_alerta = 'bg-danger text-white';
                                        $texto_alerta = 'Faltam ' . $dias_restantes . ' dias';
                                    } elseif ($dias_restantes <= 30) {
                                        $classe_alerta = 'bg-warning text-dark';
                                        $texto_alerta = 'Faltam ' . $dias_restantes . ' dias';
                                    }
                                }
                            ?>
                            <tr <?php echo $classe_alerta ? 'class="' . $classe_alerta . '"' : ''; ?>>
                                <td><?php echo $med['id']; ?></td>
                                <td>
                                    <?php if (!empty($med['codigo_barras'])): ?>
                                        <div class="text-center">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?php echo urlencode($med['codigo_barras']); ?>" alt="QR Code" style="width: 50px; height: 50px; object-fit: contain; display: block; margin: 0 auto;" title="<?php echo htmlspecialchars($med['codigo_barras']); ?>" onerror="this.style.display='none';" />
                                            <small class="text-muted d-block mt-1" style="word-break: break-all; font-size: 11px;"><?php echo htmlspecialchars($med['codigo_barras']); ?></small>
                                        </div>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($med['nome']); ?></td>
                                <td><?php echo htmlspecialchars($med['categoria_nome']); ?></td>
                                <td>KZ <?php echo number_format($med['preco_venda'], 2, ',', '.'); ?></td>
                                <td>
                                    <?php echo $med['quantidade']; ?>
                                    <?php if ($med['quantidade'] <= $med['quantidade_minima']): ?>
                                        <i class="fas fa-exclamation-triangle text-warning" title="Estoque baixo"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $med['quantidade_minima']; ?></td>
                                <td>
                                    <?php if ($med['validade']): ?>
                                        <span title="<?php echo $texto_alerta; ?>">
                                            <?php echo date('d/m/Y', strtotime($med['validade'])); ?>
                                            <?php if ($dias_restantes !== null && $dias_restantes <= 30): ?>
                                                <i class="fas fa-<?php echo $dias_restantes <= 15 ? 'exclamation-circle' : 'alert'; ?>" style="color: <?php echo $dias_restantes <= 15 ? '#dc3545' : '#ffc107'; ?>;"></i>
                                            <?php endif; ?>
                                        </span>
                                        <br><small><?php echo $texto_alerta; ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Não informado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo $med['status'] == 'ativo' ? 'badge-active' : 'badge-inactive'; ?>">
                                        <?php echo ucfirst($med['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="openModal('medicamentoModal', 'edit', <?php echo $med['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteItem('medicamento_excluir.php?id=<?php echo $med['id']; ?>', '<?php echo htmlspecialchars($med['nome']); ?>')">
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
    
    <!-- Medicamento Modal -->
    <div class="modal fade" id="medicamentoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-capsules me-2"></i>Cadastro de Medicamento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="medicamentoForm" action="medicamento_salvar.php" method="POST" class="needs-validation" novalidate>
                        <input type="hidden" name="id" id="medicamento_id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nome" class="form-label">Nome *</label>
                                <input type="text" class="form-control" name="nome" id="med_nome" required>
                                <input type="hidden" name="codigo_barras" id="med_codigo_barras">
                                <div class="mt-2 text-center">
                                    <img id="qrPreview" src="" alt="QR Code Preview" style="display:none;width:120px;height:120px;border:1px solid #ddd;padding:8px;border-radius:8px;margin:auto;" />
                                    <div id="qrPreviewPlaceholder" class="form-text">Digite o nome para gerar o QR Code automaticamente.</div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="categoria_id" class="form-label">Categoria *</label>
                                <select class="form-select" name="categoria_id" id="med_categoria_id" required>
                                    <option value="">Selecione</option>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nome']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="principio_ativo" class="form-label">Princípio Ativo</label>
                                <input type="text" class="form-control" name="principio_ativo" id="med_principio_ativo">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fabricante" class="form-label">Fabricante</label>
                                <input type="text" class="form-control" name="fabricante" id="med_fabricante">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dosagem" class="form-label">Dosagem</label>
                                <input type="text" class="form-control" name="dosagem" id="med_dosagem">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label for="preco_compra" class="form-label">Preço Compra *</label>
                                <input type="number" step="0.01" class="form-control" name="preco_compra" id="med_preco_compra" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="preco_venda" class="form-label">Preço Venda *</label>
                                <input type="number" step="0.01" class="form-control" name="preco_venda" id="med_preco_venda" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="quantidade" class="form-label">Quantidade *</label>
                                <input type="number" class="form-control" name="quantidade" id="med_quantidade" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label for="quantidade_minima" class="form-label">Estoque Mínimo *</label>
                                <input type="number" class="form-control" name="quantidade_minima" id="med_quantidade_minima" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lote" class="form-label">Lote</label>
                                <input type="text" class="form-control" name="lote" id="med_lote">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="validade" class="form-label">Validade</label>
                                <input type="date" class="form-control" name="validade" id="med_validade">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="receita_obrigatoria" id="med_receita_obrigatoria" value="1">
                                <label class="form-check-label" for="med_receita_obrigatoria">Requer receita médica</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" name="status" id="med_status">
                                <option value="ativo">Ativo</option>
                                <option value="inativo">Inativo</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm('medicamentoForm', 'medicamento_salvar.php', 'Medicamento salvo com sucesso!')">Salvar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function loadDataToForm(modalId, id) {
            fetch(`medicamento_editar.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('medicamento_id').value = data.medicamento.id;
                        document.getElementById('med_nome').value = data.medicamento.nome;
                        document.getElementById('med_categoria_id').value = data.medicamento.categoria_id;
                        document.getElementById('med_codigo_barras').value = data.medicamento.codigo_barras;
                        updateQrPreview();
                        document.getElementById('med_principio_ativo').value = data.medicamento.principio_ativo;
                        document.getElementById('med_fabricante').value = data.medicamento.fabricante;
                        document.getElementById('med_dosagem').value = data.medicamento.dosagem;
                        document.getElementById('med_preco_compra').value = data.medicamento.preco_compra;
                        document.getElementById('med_preco_venda').value = data.medicamento.preco_venda;
                        document.getElementById('med_quantidade').value = data.medicamento.quantidade;
                        document.getElementById('med_quantidade_minima').value = data.medicamento.quantidade_minima;
                        document.getElementById('med_lote').value = data.medicamento.lote;
                        document.getElementById('med_validade').value = data.medicamento.validade;
                        document.getElementById('med_receita_obrigatoria').checked = data.medicamento.receita_obrigatoria == 1;
                        document.getElementById('med_status').value = data.medicamento.status;
                    }
                });
        }

        document.getElementById('med_nome')?.addEventListener('input', updateQrPreview);
        
        // Search functionality
        searchTable('searchInput', 'medicamentosTable');
    </script>
</body>
</html>