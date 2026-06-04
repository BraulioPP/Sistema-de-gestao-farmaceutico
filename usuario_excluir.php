<?php
require_once 'auth.php';
verificarPermissao('admin');
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    
    // Check if user is super admin
    $stmt = $pdo->prepare("SELECT perfil FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch();
    
    if ($usuario && $usuario['perfil'] === 'super_admin') {
        $response['message'] = 'Não é possível excluir o Super Admin!';
    } else {
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
        if ($stmt->execute([$id])) {
            $response['success'] = true;
            $response['message'] = 'Usuário excluído com sucesso!';
        } else {
            $response['message'] = 'Erro ao excluir usuário!';
        }
    }
}

echo json_encode($response);
?>