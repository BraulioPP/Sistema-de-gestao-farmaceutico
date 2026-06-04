<?php
require_once 'auth.php';
verificarLogin();

// Get dashboard statistics
require_once 'conexao.php';

// Get total sales today
$stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE DATE(data_venda) = CURDATE()");
$vendas_hoje = $stmt->fetch()['total'];

// Get total sales month
$stmt = $pdo->query("SELECT COALESCE(SUM(total), 0) as total FROM vendas WHERE MONTH(data_venda) = MONTH(CURDATE())");
$vendas_mes = $stmt->fetch()['total'];

// Get low stock products
$stmt = $pdo->query("SELECT COUNT(*) as total FROM medicamentos WHERE quantidade <= quantidade_minima AND status = 'ativo'");
$estoque_baixo = $stmt->fetch()['total'];

// Get total clients
$stmt = $pdo->query("SELECT COUNT(*) as total FROM clientes");
$total_clientes = $stmt->fetch()['total'];

// Get number of sales today
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vendas WHERE DATE(data_venda) = CURDATE()");
$numero_vendas_hoje = $stmt->fetch()['total'];

// Get number of sales this month
$stmt = $pdo->query("SELECT COUNT(*) as total FROM vendas WHERE MONTH(data_venda) = MONTH(CURDATE())");
$numero_vendas_mes = $stmt->fetch()['total'];

// Get average ticket
$ticket_medio = $numero_vendas_mes > 0 ? $vendas_mes / $numero_vendas_mes : 0;

// Get medications expiring soon (30 days)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM medicamentos WHERE validade IS NOT NULL AND DATEDIFF(validade, CURDATE()) <= 30 AND DATEDIFF(validade, CURDATE()) > 0 AND status = 'ativo'");
$med_expirando_30 = $stmt->fetch()['total'];

// Get medications expiring critically (15 days)
$stmt = $pdo->query("SELECT COUNT(*) as total FROM medicamentos WHERE validade IS NOT NULL AND DATEDIFF(validade, CURDATE()) <= 15 AND DATEDIFF(validade, CURDATE()) > 0 AND status = 'ativo'");
$med_expirando_15 = $stmt->fetch()['total'];
// Get list of medications expiring soon (for dashboard alert card)
$stmt = $pdo->query("
    SELECT id, nome, validade, DATEDIFF(validade, CURDATE()) as dias_restantes
    FROM medicamentos 
    WHERE validade IS NOT NULL AND DATEDIFF(validade, CURDATE()) <= 30 AND DATEDIFF(validade, CURDATE()) > 0 AND status = 'ativo'
    ORDER BY dias_restantes ASC
    LIMIT 5
");
$medicamentos_expirando = $stmt->fetchAll();

// Get sales for chart (last 7 days)
$stmt = $pdo->query("
    SELECT DATE(data_venda) as data, COALESCE(SUM(total), 0) as total 
    FROM vendas 
    WHERE data_venda >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(data_venda)
    ORDER BY data ASC
");
$sales_data = $stmt->fetchAll();

$labels = [];
$values = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($date));
    $found = false;
    foreach ($sales_data as $sale) {
        if ($sale['data'] == $date) {
            $values[] = floatval($sale['total']);
            $found = true;
            break;
        }
    }
    if (!$found) {
        $values[] = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema Farmacêutico</title>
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
                <!-- Stats Cards -->
                <div class="row mb-4 dashboard-cards">
                    <div class="col-md-3">
                        <div class="card card-stats">
                            <div class="card-body">
                                <div class="stats-icon bg-primary">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <p class="stats-number stats-number-dark">KZ <?php echo number_format($vendas_mes, 2, ',', '.'); ?></p>
                                <p class="stats-title stats-title-dark">Total de Vendas</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card card-stats">
                            <div class="card-body">
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <p class="stats-number stats-number-dark"><?php echo $numero_vendas_mes; ?></p>
                                <p class="stats-title stats-title-dark">Número de Vendas</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card card-stats">
                            <div class="card-body">
                                <div class="stats-icon bg-warning">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <p class="stats-number stats-number-dark">KZ <?php echo number_format($ticket_medio, 2, ',', '.'); ?></p>
                                <p class="stats-title stats-title-dark">Ticket Médio</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="card card-stats" <?php echo $med_expirando_15 > 0 ? 'style="background-color: #dc3545;"' : ''; ?>>
                            <div class="card-body">
                                <div class="stats-icon <?php echo $med_expirando_15 > 0 ? 'bg-danger' : 'bg-info'; ?>">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <p class="stats-number"><?php echo $med_expirando_15 + $med_expirando_30; ?></p>
                                <p class="stats-title">Medicamentos Expiram</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Chart and Carousel -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="chart-container">
                            <h5 class="mb-3"><i class="fas fa-chart-line me-2"></i>Vendas dos Últimos 7 Dias</h5>
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                    
                    <div class="col-lg-4 mb-4">
                        <div class="carousel-container">
                            <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Informações</h5>
                            <div id="infoCarousel" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <div class="text-center">
                                            <i class="fas fa-prescription-bottle" style="font-size: 48px; color: #667eea;"></i>
                                            <h6 class="mt-3">Controle de Medicamentos</h6>
                                            <p class="small">Gerencie todo seu estoque de medicamentos</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <div class="text-center">
                                            <i class="fas fa-chart-bar" style="font-size: 48px; color: #667eea;"></i>
                                            <h6 class="mt-3">Relatórios Detalhados</h6>
                                            <p class="small">Acompanhe suas vendas e estoque</p>
                                        </div>
                                    </div>
                                    <div class="carousel-item">
                                        <div class="text-center">
                                            <i class="fas fa-shield-alt" style="font-size: 48px; color: #667eea;"></i>
                                            <h6 class="mt-3">Sistema Seguro</h6>
                                            <p class="small">Controle de acesso por perfis</p>
                                        </div>
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#infoCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#infoCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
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
    <script src="script.js?v=20260603"></script>
    <script>
        // Initialize chart
        const chartData = {
            labels: <?php echo json_encode($labels); ?>,
            values: <?php echo json_encode($values); ?>
        };
        
        document.addEventListener('DOMContentLoaded', function() {
            initializeDashboardChart(chartData);
        });
    </script>
</body>
</html>