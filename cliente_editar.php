<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false];

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    
    $stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();
    
    if ($cliente) {
        $response['success'] = true;
        $response['cliente'] = $cliente;
    }
}

echo json_encode($response);
?>