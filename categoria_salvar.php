<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $descricao = filter_input(INPUT_POST, 'descricao', FILTER_SANITIZE_STRING);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
    
    try {
        if ($id) {
            // Update
            $stmt = $pdo->prepare("UPDATE categorias SET nome = ?, descricao = ?, status = ? WHERE id = ?");
            $stmt->execute([$nome, $descricao, $status, $id]);
            $response['message'] = 'Categoria atualizada com sucesso!';
        } else {
            // Insert
            $stmt = $pdo->prepare("INSERT INTO categorias (nome, descricao, status) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $descricao, $status]);
            $response['message'] = 'Categoria cadastrada com sucesso!';
        }
        $response['success'] = true;
    } catch (PDOException $e) {
        $response['message'] = 'Erro ao salvar categoria: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>