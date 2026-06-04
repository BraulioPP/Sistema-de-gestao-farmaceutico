<?php
require_once 'auth.php';
verificarLogin();

// Get date filters
$data_inicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : date('Y-m-01');
$data_fim = isset($_GET['data_fim']) ? $_GET['data_fim'] : date('Y-m-d');

// Sales report
$stmt = $pdo->prepare("
    SELECT 
        DATE(v.data_venda) as data,
        COUNT(*) as total_vendas,
        SUM(v.total) as valor_total,
        AVG(v.total) as ticket_medio
    FROM vendas v
    WHERE DATE(v.data_venda) BETWEEN ? AND ?
    GROUP BY DATE(v.data_venda)
    ORDER BY data DESC
");
$stmt->execute([$data_inicio, $data_fim]);
$vendas_diarias = $stmt->fetchAll();

// Top products
$stmt = $pdo->prepare("
    SELECT 
        m.nome,
        SUM(vi.quantidade) as quantidade_vendida,
        SUM(vi.subtotal) as total_vendido
    FROM venda_items vi
    JOIN medicamentos m ON vi.medicamento_id = m.id
    JOIN vendas v ON vi.venda_id = v.id
    WHERE DATE(v.data_venda) BETWEEN ? AND ?
    GROUP BY m.id, m.nome
    ORDER BY quantidade_vendida DESC
    LIMIT 10
");
$stmt->execute([$data_inicio, $data_fim]);
$top_produtos = $stmt->fetchAll();

// Payment methods
$stmt = $pdo->prepare("
    SELECT 
        forma_pagamento,
        COUNT(*) as quantidade,
        SUM(total) as total
    FROM vendas
    WHERE DATE(data_venda) BETWEEN ? AND ?
    GROUP BY forma_pagamento
");
$stmt->execute([$data_inicio, $data_fim]);
$forma_pagamento = $stmt->fetchAll();

// Total sales value
$stmt = $pdo->prepare("
    SELECT 
        COALESCE(SUM(total), 0) as total_vendas,
        COUNT(*) as num_vendas
    FROM vendas
    WHERE DATE(data_venda) BETWEEN ? AND ?
");
$stmt->execute([$data_inicio, $data_fim]);
$totais = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - Sistema Farmacêutico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="wrapper">
        <?php include 'sidebar.php'; ?>
        
        <div id="content">
            <?php include 'header.php'; ?>
            
            <div class="container-fluid p-4">
                <h4 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Relatórios Gerenciais</h4>
                
                <!-- Filters -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="" class="row g-3">
                            <div class="col-md-4">
                                <label for="data_inicio" class="form-label">Data Início</label>
                                <input type="date" class="form-control" name="data_inicio" id="data_inicio" value="<?php echo $data_inicio; ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="data_fim" class="form-label">Data Fim</label>
                                <input type="date" class="form-control" name="data_fim" id="data_fim" value="<?php echo $data_fim; ?>">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-2"></i>Filtrar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card card-stats bg-primary text-white">
                            <div class="card-body">
                                <div class="stats-icon bg-white text-primary">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <p class="stats-number">KZ <?php echo number_format($totais['total_vendas'], 2, ',', '.'); ?></p>
                                <p class="stats-title">Total de Vendas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-stats bg-success text-white">
                            <div class="card-body">
                                <div class="stats-icon bg-white text-success">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <p class="stats-number"><?php echo $totais['num_vendas']; ?></p>
                                <p class="stats-title">Número de Vendas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card card-stats bg-info text-white">
                            <div class="card-body">
                                <div class="stats-icon bg-white text-info">
                                    <i class="fas fa-ticket-alt"></i>
                                </div>
                                <p class="stats-number">KZ <?php echo $totais['num_vendas'] > 0 ? number_format($totais['total_vendas'] / $totais['num_vendas'], 2, ',', '.') : '0,00'; ?></p>
                                <p class="stats-title">Ticket Médio</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Daily Sales Chart -->
                    <div class="col-md-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>Vendas Diárias</h6>
                            </div>
                            <div class="card-body" style="height: 350px; display: flex; align-items: center;">
                                <canvas id="salesChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Methods Chart -->
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Formas de Pagamento</h6>
                            </div>
                            <div class="card-body" style="height: 350px; display: flex; align-items: center;">
                                <canvas id="paymentChart"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Top Products -->
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-star me-2"></i>Produtos Mais Vendidos</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Produto</th>
                                                <th>Quantidade Vendida</th>
                                                <th>Total Vendido</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($top_produtos as $produto): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                                <td><?php echo $produto['quantidade_vendida']; ?> unidades</td>
                                                <td>KZ <?php echo number_format($produto['total_vendido'], 2, ',', '.'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Daily Sales Table -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Vendas por Dia</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Número de Vendas</th>
                                                <th>Total Vendido</th>
                                                <th>Ticket Médio</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($vendas_diarias as $venda): ?>
                                            <tr>
                                                <td><?php echo date('d/m/Y', strtotime($venda['data'])); ?></td>
                                                <td><?php echo $venda['total_vendas']; ?></td>
                                                <td>KZ <?php echo number_format($venda['valor_total'], 2, ',', '.'); ?></td>
                                                <td>KZ <?php echo number_format($venda['ticket_medio'], 2, ',', '.'); ?></td>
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
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="script.js"></script>
    <script>
        // Sales chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesData = <?php 
            $labels = array_reverse(array_column($vendas_diarias, 'data'));
            $values = array_reverse(array_column($vendas_diarias, 'valor_total'));
            echo json_encode(['labels' => array_map(function($d) { return date('d/m', strtotime($d)); }, $labels), 'values' => $values]);
        ?>;
        
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [{
                    label: 'Vendas (KZ)',
                    data: salesData.values,
                    backgroundColor: 'rgba(30, 125, 69, 0.1)',
                    borderColor: '#1e7d45',
                    borderWidth: 3,
                    pointBackgroundColor: '#28a745',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#1e7d45',
                    pointRadius: 5,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#333',
                            font: { size: 13, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 125, 69, 0.9)',
                        callbacks: {
                            label: function(context) {
                                return `KZ ${context.raw.toFixed(2).replace('.', ',')}`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            color: '#666',
                            callback: function(value) {
                                return 'KZ ' + value.toFixed(0);
                            }
                        },
                        grid: {
                            color: 'rgba(200, 200, 200, 0.1)'
                        }
                    },
                    x: {
                        ticks: { color: '#666' },
                        grid: { display: false }
                    }
                }
            }
        });
        
        // Payment methods chart
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        const paymentData = <?php 
            $labels = array_column($forma_pagamento, 'forma_pagamento');
            $values = array_column($forma_pagamento, 'total');
            echo json_encode(['labels' => array_map(function($l) { return ucfirst(str_replace('_', ' ', $l)); }, $labels), 'values' => $values]);
        ?>;
        
        new Chart(paymentCtx, {
            type: 'pie',
            data: {
                labels: paymentData.labels,
                datasets: [{
                    data: paymentData.values,
                    backgroundColor: ['#1e7d45', '#28a745', '#43b77f', '#56cc8f', '#6fd49f', '#88dcaf']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#333',
                            font: { size: 12, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 125, 69, 0.9)',
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                const total = paymentData.values.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return `KZ ${context.raw.toFixed(2).replace('.', ',')} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>