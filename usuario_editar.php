<?php
require_once 'auth.php';
verificarPermissao('admin');
header('Content-Type: application/json');

$response = ['success' => false];

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    
    $stmt = $pdo->prepare("SELECT id, nome, email, perfil, telefone, status FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        $response['success'] = true;
        $response['usuario'] = $usuario;
    }
}

echo json_encode($response);
?>