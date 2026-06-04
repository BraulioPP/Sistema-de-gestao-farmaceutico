<?php
require_once 'auth.php';
verificarLogin();
header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_STRING);
    $rg = filter_input(INPUT_POST, 'rg', FILTER_SANITIZE_STRING);
    $data_nascimento = filter_input(INPUT_POST, 'data_nascimento', FILTER_SANITIZE_STRING);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $celular = filter_input(INPUT_POST, 'celular', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $cep = filter_input(INPUT_POST, 'cep', FILTER_SANITIZE_STRING);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);
    $numero = filter_input(INPUT_POST, 'numero', FILTER_SANITIZE_STRING);
    $complemento = filter_input(INPUT_POST, 'complemento', FILTER_SANITIZE_STRING);
    $bairro = filter_input(INPUT_POST, 'bairro', FILTER_SANITIZE_STRING);
    $cidade = filter_input(INPUT_POST, 'cidade', FILTER_SANITIZE_STRING);
    $estado = filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_STRING);
    
    try {
        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE clientes SET 
                nome = ?, cpf = ?, rg = ?, data_nascimento = ?, telefone = ?, 
                celular = ?, email = ?, cep = ?, endereco = ?, numero = ?, 
                complemento = ?, bairro = ?, cidade = ?, estado = ? 
                WHERE id = ?
            ");
            $stmt->execute([$nome, $cpf, $rg, $data_nascimento, $telefone, $celular, 
                           $email, $cep, $endereco, $numero, $complemento, $bairro, 
                           $cidade, $estado, $id]);
            $response['message'] = 'Cliente atualizado com sucesso!';
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO clientes (nome, cpf, rg, data_nascimento, telefone, celular, 
                email, cep, endereco, numero, complemento, bairro, cidade, estado) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$nome, $cpf, $rg, $data_nascimento, $telefone, $celular, 
                           $email, $cep, $endereco, $numero, $complemento, $bairro, 
                           $cidade, $estado]);
            $response['message'] = 'Cliente cadastrado com sucesso!';
        }
        $response['success'] = true;
    } catch (PDOException $e) {
        $response['message'] = 'Erro ao salvar cliente: ' . $e->getMessage();
    }
}

echo json_encode($response);
?>