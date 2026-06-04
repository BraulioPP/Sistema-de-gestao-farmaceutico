<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    
    // Check if client has sales
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM vendas WHERE cliente_id = ?");
    $stmt->execute([$id]);
    $total = $stmt->fetch()['total'];
    
    if ($total > 0) {
        $response['message'] = 'Não é possível excluir cliente com vendas vinculadas!';
    } else {
        $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
        if ($stmt->execute([$id])) {
            $response['success'] = true;
            $response['message'] = 'Cliente excluído com sucesso!';
        } else {
            $response['message'] = 'Erro ao excluir cliente!';
        }
    }
}

echo json_encode($response);
?>