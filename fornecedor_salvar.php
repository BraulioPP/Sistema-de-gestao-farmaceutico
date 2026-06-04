<?php
require_once 'conexao.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && $_POST['id'] ? $_POST['id'] : null;
    $nome = $_POST['nome'] ?? '';
    $cnpj = $_POST['cnpj'] ?? '';
    $ie = $_POST['ie'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $celular = $_POST['celular'] ?? '';
    $email = $_POST['email'] ?? '';
    $contato_nome = $_POST['contato_nome'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $complemento = $_POST['complemento'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $cep = $_POST['cep'] ?? '';
    $status = $_POST['status'] ?? 'ativo';

    try {
        if ($id) {
            $stmt = $pdo->prepare("UPDATE fornecedores SET nome=?, cnpj=?, ie=?, telefone=?, celular=?, email=?, contato_nome=?, endereco=?, numero=?, complemento=?, bairro=?, cidade=?, estado=?, cep=?, status=? WHERE id=?");
            $stmt->execute([$nome, $cnpj, $ie, $telefone, $celular, $email, $contato_nome, $endereco, $numero, $complemento, $bairro, $cidade, $estado, $cep, $status, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO fornecedores (nome, cnpj, ie, telefone, celular, email, contato_nome, endereco, numero, complemento, bairro, cidade, estado, cep, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $cnpj, $ie, $telefone, $celular, $email, $contato_nome, $endereco, $numero, $complemento, $bairro, $cidade, $estado, $cep, $status]);
        }
        echo json_encode(['success' => true, 'message' => 'Fornecedor salvo com sucesso']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
    }
}
?>
