<?php
require_once 'auth.php';
verificarPermissao('admin');
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'];
    $perfil = filter_input(INPUT_POST, 'perfil', FILTER_SANITIZE_STRING);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $status = filter_input(INPUT_POST, 'status', FILTER_SANITIZE_STRING);
    
    try {
        if ($id) {
            // Update
            if (!empty($senha)) {
                $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ?, perfil = ?, telefone = ?, status = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $hashed_password, $perfil, $telefone, $status, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, perfil = ?, telefone = ?, status = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $perfil, $telefone, $status, $id]);
            }
            $response['success'] = true;
            $response['message'] = 'Usuário atualizado com sucesso!';
        } else {
            // Insert
            $hashed_password = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, perfil, telefone, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $hashed_password, $perfil, $telefone, $status]);
            $response['success'] = true;
            $response['message'] = 'Usuário cadastrado com sucesso!';
        }
    } catch (PDOException $e) {
        $response['message'] = 'Erro ao salvar usuário: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>