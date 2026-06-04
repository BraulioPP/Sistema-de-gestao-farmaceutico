<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if (isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    
    // Check if category has any medicines
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM medicamentos WHERE categoria_id = ?");
    $stmt->execute([$id]);
    $total = $stmt->fetch()['total'];
    
    if ($total > 0) {
        $response['message'] = 'Não é possível excluir categoria com medicamentos vinculados!';
    } else {
        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
        if ($stmt->execute([$id])) {
            $response['success'] = true;
            $response['message'] = 'Categoria excluída com sucesso!';
        } else {
            $response['message'] = 'Erro ao excluir categoria!';
        }
    }
}

echo json_encode($response);
?>