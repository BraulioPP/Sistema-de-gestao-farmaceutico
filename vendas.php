<?php
require_once 'auth.php';
verificarLogin();

// Get today's sales
$stmt = $pdo->query("
    SELECT v.*, c.nome as cliente_nome, u.nome as usuario_nome 
    FROM vendas v 
    LEFT JOIN clientes c ON v.cliente_id = c.id 
    LEFT JOIN usuarios u ON v.usuario_id = u.id 
    WHERE DATE(v.data_venda) = CURDATE() 
    ORDER BY v.data_venda DESC
");
$vendas_hoje = $stmt->fetchAll();

// Get all sales
$stmt = $pdo->query("
    SELECT v.*, c.nome as cliente_nome, u.nome as usuario_nome 
    FROM vendas v 
    LEFT JOIN clientes c ON v.cliente_id = c.id 
    LEFT JOIN usuarios u ON v.usuario_id = u.id 
    ORDER BY v.data_venda DESC 
    LIMIT 100
");
$vendas = $stmt->fetchAll();

$clientes = $pdo->query("SELECT * FROM clientes ORDER BY nome")->fetchAll();
$medicamentos = $pdo->query("SELECT * FROM medicamentos WHERE status = 'ativo' AND quantidade > 0 ORDER BY nome")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendas - Sistema Farmacêutico</title>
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
                    <h4><i class="fas fa-shopping-cart me-2"></i>Vendas</h4>
                    <button class="btn btn-primary" onclick="openModal('vendaModal', 'create')">
                        <i class="fas fa-plus me-2"></i>Nova Venda
                    </button>
                </div>
                
                <ul class="nav nav-tabs mb-4" id="vendasTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#hoje" type="button" role="tab">
                            Vendas de Hoje
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#todas" type="button" role="tab">
                            Todas as Vendas
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="hoje">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>N° Venda</th>
                                        <th>Cliente</th>
                                        <th>Data/Hora</th>
                                        <th>Total</th>
                                        <th>Forma Pagamento</th>
                                        <th>Status</th>
                                        <th>Usuário</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vendas_hoje as $venda): ?>
                                    <tr>
                                        <td><?php echo $venda['numero_venda']; ?></td>
                                        <td><?php echo htmlspecialchars($venda['cliente_nome'] ?? 'Consumidor Final'); ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($venda['data_venda'])); ?></td>
                                        <td>KZ <?php echo number_format($venda['total'], 2, ',', '.'); ?></td>
                                        <td><?php echo str_replace('_', ' ', ucfirst($venda['forma_pagamento'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $venda['status'] == 'concluida' ? 'active' : 'inactive'; ?>">
                                                <?php echo ucfirst($venda['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($venda['usuario_nome']); ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-info" onclick="viewSale(<?php echo $venda['id']; ?>)">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if ($venda['status'] == 'pendente'): ?>
                                            <button class="btn btn-sm btn-danger" onclick="cancelSale(<?php echo $venda['id']; ?>)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="tab-pane fade" id="todas">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>N° Venda</th>
                                        <th>Cliente</th>
                                        <th>Data</th>
                                        <th>Total</th>
                                        <th>Forma Pagamento</th>
                                        <th>Status</th>
                                     </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($vendas as $venda): ?>
                                    <tr>
                                        <td><?php echo $venda['numero_venda']; ?></td>
                                        <td><?php echo htmlspecialchars($venda['cliente_nome'] ?? 'Consumidor Final'); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($venda['data_venda'])); ?></td>
                                        <td>KZ <?php echo number_format($venda['total'], 2, ',', '.'); ?></td>
                                        <td><?php echo str_replace('_', ' ', ucfirst($venda['forma_pagamento'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $venda['status'] == 'concluida' ? 'active' : 'inactive'; ?>">
                                                <?php echo ucfirst($venda['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'footer.php'; ?>
        </div>
    </div>
    
    <!-- Sale Modal -->
    <div class="modal fade" id="vendaModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-shopping-cart me-2"></i>Nova Venda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="vendaForm" action="venda_salvar.php" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="cliente_id" class="form-label">Cliente</label>
                                <select class="form-select" name="cliente_id" id="cliente_id">
                                    <option value="">Consumidor Final</option>
                                    <?php foreach ($clientes as $cliente): ?>
                                        <option value="<?php echo $cliente['id']; ?>"><?php echo htmlspecialchars($cliente['nome']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="forma_pagamento" class="form-label">Forma de Pagamento</label>
                                <select class="form-select" name="forma_pagamento" id="forma_pagamento" required>
                                    <option value="dinheiro">Dinheiro</option>
                                    <option value="cartao_credito">Cartão de Crédito</option>
                                    <option value="cartao_debito">Cartão de Débito</option>
                                    <option value="pix">PIX</option>
                                    <option value="boleto">Boleto</option>
                                    <option value="convenio">Convênio</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Adicionar Produto</label>
                            <div class="input-group">
                                <select class="form-select" id="produto_select">
                                    <option value="">Selecione um medicamento</option>
                                    <?php foreach ($medicamentos as $med): ?>
                                        <option value="<?php echo $med['id']; ?>" data-preco="<?php echo $med['preco_venda']; ?>" data-estoque="<?php echo $med['quantidade']; ?>">
                                            <?php echo htmlspecialchars($med['nome']); ?> - KZ <?php echo number_format($med['preco_venda'], 2, ',', '.'); ?> (Estoque: <?php echo $med['quantidade']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" id="quantidade_produto" class="form-control" placeholder="Quantidade" style="width: 120px;" min="1">
                                <button class="btn btn-primary" type="button" onclick="addProduct()">
                                    <i class="fas fa-plus"></i> Adicionar
                                </button>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered" id="carrinho">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Quantidade</th>
                                        <th>Preço Unitário</th>
                                        <th>Subtotal</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="carrinho_body"></tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                        <td colspan="2"><strong id="total_venda">KZ 0,00</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        
                        <input type="hidden" name="items" id="items_input">
                        <input type="hidden" name="total" id="total_input">
                        
                        <div class="mb-3">
                            <label for="observacoes" class="form-label">Observações</label>
                            <textarea class="form-control" name="observacoes" id="observacoes" rows="2"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="finalizarVenda()">
                        <i class="fas fa-check"></i> Finalizar Venda
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        let carrinho = [];
        
        function addProduct() {
            const select = document.getElementById('produto_select');
            const produtoId = select.value;
            const quantidade = parseInt(document.getElementById('quantidade_produto').value);
            
            if (!produtoId || !quantidade || quantidade < 1) {
                Swal.fire('Atenção', 'Selecione um produto e informe a quantidade', 'warning');
                return;
            }
            
            const option = select.options[select.selectedIndex];
            const nome = option.text.split(' - ')[0];
            const preco = parseFloat(option.dataset.preco);
            const estoque = parseInt(option.dataset.estoque);
            
            if (quantidade > estoque) {
                Swal.fire('Erro', `Estoque insuficiente. Disponível: ${estoque}`, 'error');
                return;
            }
            
            const existingItem = carrinho.find(item => item.id == produtoId);
            
            if (existingItem) {
                const newQuantidade = existingItem.quantidade + quantidade;
                if (newQuantidade > estoque) {
                    Swal.fire('Erro', `Estoque insuficiente. Disponível: ${estoque}`, 'error');
                    return;
                }
                existingItem.quantidade = newQuantidade;
                existingItem.subtotal = existingItem.quantidade * existingItem.preco;
            } else {
                carrinho.push({
                    id: produtoId,
                    nome: nome,
                    quantidade: quantidade,
                    preco: preco,
                    subtotal: quantidade * preco
                });
            }
            
            atualizarCarrinho();
            document.getElementById('quantidade_produto').value = '';
            select.value = '';
        }
        
        function atualizarCarrinho() {
            const tbody = document.getElementById('carrinho_body');
            tbody.innerHTML = '';
            let total = 0;
            
            carrinho.forEach((item, index) => {
                total += item.subtotal;
                const row = tbody.insertRow();
                row.insertCell(0).innerHTML = item.nome;
                row.insertCell(1).innerHTML = `
                    <input type="number" value="${item.quantidade}" min="1" 
                           onchange="updateQuantity(${index}, this.value)" class="form-control form-control-sm" style="width: 80px;">
                `;
                row.insertCell(2).innerHTML = `KZ ${item.preco.toFixed(2)}`;
                row.insertCell(3).innerHTML = `KZ ${item.subtotal.toFixed(2)}`;
                row.insertCell(4).innerHTML = `<button class="btn btn-sm btn-danger" onclick="removeProduct(${index})">
                                                    <i class="fas fa-trash"></i>
                                                </button>`;
            });
            
            document.getElementById('total_venda').innerHTML = `KZ ${total.toFixed(2)}`;
            document.getElementById('total_input').value = total;
            document.getElementById('items_input').value = JSON.stringify(carrinho);
        }
        
        function updateQuantity(index, quantidade) {
            quantidade = parseInt(quantidade);
            if (quantidade < 1) quantidade = 1;
            carrinho[index].quantidade = quantidade;
            carrinho[index].subtotal = quantidade * carrinho[index].preco;
            atualizarCarrinho();
        }
        
        function removeProduct(index) {
            carrinho.splice(index, 1);
            atualizarCarrinho();
        }
        
        function finalizarVenda() {
            if (carrinho.length === 0) {
                Swal.fire('Atenção', 'Adicione pelo menos um produto à venda', 'warning');
                return;
            }
            
            const form = document.getElementById('vendaForm');
            const formData = new FormData(form);
            const invoiceWindow = window.open('', '_blank');
            
            fetch('venda_salvar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (invoiceWindow) {
                        invoiceWindow.location = data.invoiceUrl;
                    }
                    Swal.fire('Sucesso!', 'Venda finalizada com sucesso! A nota fiscal será exibida em outra aba.', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    if (invoiceWindow) {
                        invoiceWindow.close();
                    }
                    Swal.fire('Erro!', data.message, 'error');
                }
            })
            .catch(() => {
                if (invoiceWindow) {
                    invoiceWindow.close();
                }
                Swal.fire('Erro!', 'Não foi possível processar a venda.', 'error');
            });
        }
        
        function viewSale(id) {
            // Implement view sale details
            window.open(`venda_editar.php?id=${id}`, '_blank');
        }
        
        function cancelSale(id) {
            Swal.fire({
                title: 'Cancelar Venda?',
                text: 'Esta ação não pode ser desfeita!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sim, cancelar!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`venda_excluir.php?id=${id}`, { method: 'POST' })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Cancelada!', 'Venda cancelada com sucesso.', 'success').then(() => {
                                    location.reload();
                                });
                            }
                        });
                }
            });
        }
    </script>
</body>
</html>