<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $medicamento_id = filter_input(INPUT_POST, 'medicamento_id', FILTER_SANITIZE_NUMBER_INT);
    $tipo = filter_input(INPUT_POST, 'tipo', FILTER_SANITIZE_STRING);
    $quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_SANITIZE_NUMBER_INT);
    $motivo = filter_input(INPUT_POST, 'motivo', FILTER_SANITIZE_STRING);
    
    try {
        $pdo->beginTransaction();
        
        // Update stock
        if ($tipo == 'entrada') {
            $stmt = $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade + ? WHERE id = ?");
            $stmt->execute([$quantidade, $medicamento_id]);
        } else {
            // Check if enough stock
            $stmt = $pdo->prepare("SELECT quantidade FROM medicamentos WHERE id = ?");
            $stmt->execute([$medicamento_id]);
            $estoque_atual = $stmt->fetch()['quantidade'];
            
            if ($estoque_atual < $quantidade) {
                throw new Exception('Estoque insuficiente!');
            }
            
            $stmt = $pdo->prepare("UPDATE medicamentos SET quantidade = quantidade - ? WHERE id = ?");
            $stmt->execute([$quantidade, $medicamento_id]);
        }
        
        // Register movement
        $stmt = $pdo->prepare("
            INSERT INTO estoque_movimentos (medicamento_id, tipo, quantidade, motivo, usuario_id) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$medicamento_id, $tipo, $quantidade, $motivo, $_SESSION['usuario_id']]);
        
        $pdo->commit();
        $response['success'] = true;
        $response['message'] = 'Movimento registrado com sucesso!';
    } catch (Exception $e) {
        $pdo->rollBack();
        $response['message'] = 'Erro: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>