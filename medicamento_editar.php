<?php
require_once 'conexao.php';
header('Content-Type: application/json');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM medicamentos WHERE id=?");
        $stmt->execute([$id]);
        $medicamento = $stmt->fetch();
        if ($medicamento) {
            echo json_encode(['success' => true, 'medicamento' => $medicamento]);
        } else {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Medicamento não encontrado']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID inválido']);
}
?>
