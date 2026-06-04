<?php
require_once 'conexao.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM fornecedores WHERE id=?");
        $stmt->execute([$_GET['id']]);
        $fornecedor = $stmt->fetch();
        echo json_encode(['success' => true, 'fornecedor' => $fornecedor]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
    }
}
?>
