<?php
require_once 'auth.php';
verificarLogin();

// Get low stock products
$stmt = $pdo->query("
    SELECT m.*, c.nome as categoria_nome 
    FROM medicamentos m 
    LEFT JOIN categorias c ON m.categoria_id = c.id 
    WHERE m.quantidade <= m.quantidade_minima AND m.status = 'ativo'
    ORDER BY (m.quantidade / m.quantidade_minima) ASC
");
$estoque_baixo = $stmt->fetchAll();

// Get all products
$stmt = $pdo->query("
    SELECT m.*, c.nome as categoria_nome 
    FROM medicamentos m 
    LEFT JOIN categorias c ON m.categoria_id = c.id 
    WHERE m.status = 'ativo'
    ORDER BY m.nome
");
$medicamentos = $stmt->fetchAll();

// Get stock movements
$stmt = $pdo->query("
    SELECT em.*, m.nome as medicamento_nome, u.nome as usuario_nome 
    FROM estoque_movimentos em 
    JOIN medicamentos m ON em.medicamento_id = m.id 
    JOIN usuarios u ON em.usuario_id = u.id 
    ORDER BY em.data_movimento DESC 
    LIMIT 50
");
$movimentos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque - Sistema Farmacêutico</title>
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
                <!-- Alerts for low stock -->
                <?php if (count($estoque_baixo) > 0): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <h5><i class="fas fa-exclamation-triangle"></i> Atenção!</h5>
                    <p>Existem <?php echo count($estoque_baixo); ?> produtos com estoque baixo:</p>
                    <ul>
                        <?php foreach (array_slice($estoque_baixo, 0, 5) as $produto): ?>
                        <li><?php echo htmlspecialchars($produto['nome']); ?> - Estoque: <?php echo $produto['quantidade']; ?> / Mínimo: <?php echo $produto['quantidade_minima']; ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php endif; ?>
                
                <div class="row">
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="fas fa-boxes me-2"></i>Controle de Estoque</h5>
                                <button class="btn btn-light btn-sm" onclick="openModal('movimentoModal', 'create')">
                                    <i class="fas fa-exchange-alt me-2"></i>Registrar Movimento
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover" id="estoqueTable">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Medicamento</th>
                                                <th>Categoria</th>
                                                <th>Quantidade Atual</th>
                                                <th>Estoque Mínimo</th>
                                                <th>Status</th>
                                                <th>Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($medicamentos as $med): 
                                                $status_class = $med['quantidade'] <= $med['quantidade_minima'] ? 'text-danger' : 'text-success';
                                                $status_icon = $med['quantidade'] <= $med['quantidade_minima'] ? 'fa-exclamation-triangle' : 'fa-check-circle';
                                            ?>
                                            <tr>
                                                <td><?php echo $med['id']; ?></td>
                                                <td><?php echo htmlspecialchars($med['nome']); ?></td>
                                                <td><?php echo htmlspecialchars($med['categoria_nome']); ?></td>
                                                <td class="<?php echo $status_class; ?>">
                                                    <strong><?php echo $med['quantidade']; ?></strong>
                                                    <?php if ($med['quantidade'] <= $med['quantidade_minima']): ?>
                                                        <i class="fas <?php echo $status_icon; ?>"></i>
                                                    <?php endif; ?>
                                                 </td>
                                                <td><?php echo $med['quantidade_minima']; ?></td>
                                                <td>
                                                    <span class="badge <?php echo $med['status'] == 'ativo' ? 'badge-active' : 'badge-inactive'; ?>">
                                                        <?php echo ucfirst($med['status']); ?>
                                                    </span>
                                                 </td>
                                                <td>
                                                    <button class="btn btn-sm btn-success" onclick="ajustarEstoque(<?php echo $med['id']; ?>, 'entrada')">
                                                        <i class="fas fa-plus"></i> Entrada
                                                    </button>
                                                    <button class="btn btn-sm btn-warning" onclick="ajustarEstoque(<?php echo $med['id']; ?>, 'saida')">
                                                        <i class="fas fa-minus"></i> Saída
                                                    </button>
                                                 </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Últimos Movimentos</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Data/Hora</th>
                                                <th>Medicamento</th>
                                                <th>Tipo</th>
                                                <th>Quantidade</th>
                                                <th>Motivo</th>
                                                <th>Usuário</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($movimentos as $mov): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y H:i', strtotime($mov['data_movimento'])); ?></td>
                                                <td><?php echo htmlspecialchars($mov['medicamento_nome']); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $mov['tipo'] == 'entrada' ? 'bg-success' : 'bg-danger'; ?>">
                                                        <?php echo ucfirst($mov['tipo']); ?>
                                                    </span>
                                                 </td>
                                                <td><?php echo $mov['quantidade']; ?></td>
                                                <td><?php echo htmlspecialchars($mov['motivo']); ?></td>
                                                <td><?php echo htmlspecialchars($mov['usuario_nome']); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'footer.php'; ?>
        </div>
    </div>
    
    <!-- Estoque Movement Modal -->
    <div class="modal fade" id="movimentoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-exchange-alt me-2"></i>Registrar Movimento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="movimentoForm" action="estoque_movimento.php" method="POST">
                        <input type="hidden" name="medicamento_id" id="mov_medicamento_id">
                        <div class="mb-3">
                            <label for="medicamento_select" class="form-label">Medicamento *</label>
                            <select class="form-select" id="medicamento_select" required>
                                <option value="">Selecione</option>
                                <?php foreach ($medicamentos as $med): ?>
                                    <option value="<?php echo $med['id']; ?>"><?php echo htmlspecialchars($med['nome']); ?> (Estoque: <?php echo $med['quantidade']; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Movimento *</label>
                            <select class="form-select" name="tipo" id="mov_tipo" required>
                                <option value="entrada">Entrada (Compra)</option>
                                <option value="saida">Saída (Perda/Ajuste)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantidade" class="form-label">Quantidade *</label>
                            <input type="number" class="form-control" name="quantidade" id="mov_quantidade" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label for="motivo" class="form-label">Motivo *</label>
                            <input type="text" class="form-control" name="motivo" id="mov_motivo" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" onclick="registrarMovimento()">Registrar</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function ajustarEstoque(medicamentoId, tipo) {
            document.getElementById('mov_medicamento_id').value = medicamentoId;
            document.getElementById('mov_tipo').value = tipo;
            
            // Set focus on quantidade field
            setTimeout(() => {
                document.getElementById('mov_quantidade').focus();
            }, 500);
            
            new bootstrap.Modal(document.getElementById('movimentoModal')).show();
        }
        
        function registrarMovimento() {
            const form = document.getElementById('movimentoForm');
            const formData = new FormData(form);
            
            // Get selected medicine from dropdown if not set
            const select = document.getElementById('medicamento_select');
            if (select.value && !formData.get('medicamento_id')) {
                formData.append('medicamento_id', select.value);
            }
            
            fetch('estoque_movimento.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Sucesso!', 'Movimento registrado com sucesso!', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Erro!', data.message, 'error');
                }
            });
        }
    </script>
</body>
</html>