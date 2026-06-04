<?php
require_once 'conexao.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) && $_POST['id'] ? $_POST['id'] : null;
    $nome = $_POST['nome'] ?? '';
    $categoria_id = $_POST['categoria_id'] ?? null;
    $codigo_barras = trim($_POST['codigo_barras'] ?? '');
    $principio_ativo = $_POST['principio_ativo'] ?? '';
    $fabricante = $_POST['fabricante'] ?? '';
    $dosagem = $_POST['dosagem'] ?? '';
    $unidade = $_POST['unidade'] ?? '';
    $preco_compra = $_POST['preco_compra'] ?? 0;
    $preco_venda = $_POST['preco_venda'] ?? 0;
    $quantidade = $_POST['quantidade'] ?? 0;
    $quantidade_minima = $_POST['quantidade_minima'] ?? 10;
    $lote = $_POST['lote'] ?? '';
    $validade = $_POST['validade'] ?? null;
    $receita_obrigatoria = isset($_POST['receita_obrigatoria']) ? 1 : 0;
    $status = $_POST['status'] ?? 'ativo';

    try {
        if (empty($codigo_barras) && !empty($nome)) {
            $codigo_barras = 'QR:' . trim($nome);
        }

        if (empty($codigo_barras)) {
            $codigo_barras = 'QR' . strtoupper(uniqid()) . rand(100, 999);
        }

        if ($id) {
            $stmt = $pdo->prepare("UPDATE medicamentos SET nome=?, categoria_id=?, codigo_barras=?, principio_ativo=?, fabricante=?, dosagem=?, unidade=?, preco_compra=?, preco_venda=?, quantidade=?, quantidade_minima=?, lote=?, validade=?, receita_obrigatoria=?, status=? WHERE id=?");
            $result = $stmt->execute([$nome, $categoria_id, $codigo_barras, $principio_ativo, $fabricante, $dosagem, $unidade, $preco_compra, $preco_venda, $quantidade, $quantidade_minima, $lote, $validade, $receita_obrigatoria, $status, $id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO medicamentos (nome, categoria_id, codigo_barras, principio_ativo, fabricante, dosagem, unidade, preco_compra, preco_venda, quantidade, quantidade_minima, lote, validade, receita_obrigatoria, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $result = $stmt->execute([$nome, $categoria_id, $codigo_barras, $principio_ativo, $fabricante, $dosagem, $unidade, $preco_compra, $preco_venda, $quantidade, $quantidade_minima, $lote, $validade, $receita_obrigatoria, $status]);
        }
        echo json_encode(['success' => true, 'message' => 'Medicamento salvo com sucesso']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
    }
}
?>
