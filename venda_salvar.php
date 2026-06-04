<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente_id = filter_input(INPUT_POST, 'cliente_id', FILTER_SANITIZE_NUMBER_INT) ?: null;
    $forma_pagamento = filter_input(INPUT_POST, 'forma_pagamento', FILTER_SANITIZE_STRING);
    $total = filter_input(INPUT_POST, 'total', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $observacoes = filter_input(INPUT_POST, 'observacoes', FILTER_SANITIZE_STRING);
    $items = json_decode($_POST['items'], true);
    
    try {
        if (!is_array($items) || count($items) === 0) {
            throw new Exception('Carrinho de venda vazio.');
        }

        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += floatval($item['subtotal']);
        }

        $total = floatval($total);
        $desconto = max(0, $subtotal - $total);

        $pdo->beginTransaction();
        
        // Generate sale number
        $numero_venda = 'VEN' . date('YmdHis') . rand(100, 999);
        
        // Insert sale
        $stmt = $pdo->prepare("
            INSERT INTO vendas (numero_venda, cliente_id, usuario_id, subtotal, desconto, total, forma_pagamento, observacoes, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'concluida')
        ");
        $stmt->execute([$numero_venda, $cliente_id, $_SESSION['usuario_id'], $subtotal, $desconto, $total, $forma_pagamento, $observacoes]);
        $venda_id = $pdo->lastInsertId();
        
        // Insert items and update stock
        foreach ($items as $item) {
            // Insert item
            $stmt = $pdo->prepare("
                INSERT INTO venda_items (venda_id, medicamento_id, quantidade, preco_unitario, subtotal) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$venda_id, $item['id'], $item['quantidade'], $item['preco'], $item['subtotal']]);
            
            // Update stock
            $stmt = $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade - ? WHERE id = ?");
            $stmt->execute([$item['quantidade'], $item['id']]);
            
            // Register stock movement
            $stmt = $pdo->prepare("
                INSERT INTO estoque_movimentos (medicamento_id, tipo, quantidade, motivo, usuario_id) 
                VALUES (?, 'saida', ?, 'Venda', ?)
            ");
            $stmt->execute([$item['id'], $item['quantidade'], $_SESSION['usuario_id']]);
        }
        
        $pdo->commit();
        $response['success'] = true;
        $response['message'] = 'Venda finalizada com sucesso!';
        $response['invoiceUrl'] = 'venda_fatura.php?id=' . $venda_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        $response['message'] = 'Erro ao finalizar venda: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>