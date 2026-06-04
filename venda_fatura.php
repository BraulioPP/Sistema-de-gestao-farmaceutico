<?php
require_once 'auth.php';
verificarLogin();

function escapePdfText($text) {
    $text = str_replace('\\', '\\\\', $text);
    $text = str_replace('(', '\\(', $text);
    $text = str_replace(')', '\\)', $text);
    $text = str_replace(["\r", "\n"], ['', ' '], $text);
    return $text;
}

function pdfText($x, $y, $text, $fontSize = 12) {
    return sprintf("BT /F1 %s Tf %s %s Td (%s) Tj ET\n", $fontSize, $x, $y, escapePdfText($text));
}

function buildPdf($sale, $client, $user, $items, $settings) {
    $pharmacyName = $settings['nome_sistema'] ?? 'Farmácia Saúde';
    $pharmacyAddress = $settings['endereco'] ?? 'Endereço não informado';
    $pharmacyCnpj = $settings['cnpj'] ?? '';
    $pharmacyContact = $settings['telefone_contato'] ?? '';

    $date = date('d/m/Y H:i', strtotime($sale['data_venda']));
    $clientName = $client['nome'] ?? 'Consumidor Final';
    $attendantName = $user['nome'] ?? 'Atendente';
    $paymentMethod = ucwords(str_replace('_', ' ', $sale['forma_pagamento']));
    $observacoes = trim($sale['observacoes'] ?? '');
    $total = number_format($sale['total'], 2, ',', '.');
    $subtotal = number_format($sale['subtotal'], 2, ',', '.');
    $desconto = number_format($sale['desconto'], 2, ',', '.');

    $lines = [];
    $lines[] = pdfText(40, 800, $pharmacyName, 18);
    $lines[] = pdfText(40, 780, $pharmacyAddress, 10);
    if ($pharmacyContact) {
        $lines[] = pdfText(40, 765, 'Contato: ' . $pharmacyContact, 10);
    }
    if ($pharmacyCnpj) {
        $lines[] = pdfText(40, 750, 'CNPJ: ' . $pharmacyCnpj, 10);
    }
    $lines[] = pdfText(400, 800, 'NOTA FISCAL', 16);
    $lines[] = pdfText(400, 780, 'Nº ' . $sale['numero_venda'], 10);
    $lines[] = pdfText(400, 765, 'Data: ' . $date, 10);

    $lines[] = pdfText(40, 730, 'Cliente: ' . $clientName, 12);
    $lines[] = pdfText(40, 715, 'Atendente: ' . $attendantName, 12);
    $lines[] = pdfText(40, 700, 'Forma de Pagamento: ' . $paymentMethod, 12);

    $lines[] = pdfText(40, 670, 'Itens da Venda:', 12);
    $lines[] = pdfText(40, 655, 'Produto', 10);
    $lines[] = pdfText(260, 655, 'Qtd', 10);
    $lines[] = pdfText(320, 655, 'Unit.', 10);
    $lines[] = pdfText(400, 655, 'Subtotal', 10);

    $y = 640;
    foreach ($items as $item) {
        if ($y < 100) {
            break;
        }
        $nome = $item['medicamento_nome'] ?: 'Produto';
        $quantidade = intval($item['quantidade']);
        $unit = number_format($item['preco_unitario'], 2, ',', '.');
        $itemSubtotal = number_format($item['subtotal'], 2, ',', '.');

        $lines[] = pdfText(40, $y, $nome, 10);
        $lines[] = pdfText(260, $y, $quantidade, 10);
        $lines[] = pdfText(320, $y, 'KZ ' . $unit, 10);
        $lines[] = pdfText(400, $y, 'KZ ' . $itemSubtotal, 10);
        $y -= 15;
    }

    $y -= 10;
    $lines[] = pdfText(40, $y, 'Subtotal: KZ ' . $subtotal, 12);
    $y -= 15;
    $lines[] = pdfText(40, $y, 'Desconto: KZ ' . $desconto, 12);
    $y -= 15;
    $lines[] = pdfText(40, $y, 'Total: KZ ' . $total, 12);
    $y -= 25;
    if ($observacoes !== '') {
        $lines[] = pdfText(40, $y, 'Observações:', 12);
        $y -= 15;
        $lines[] = pdfText(40, $y, $observacoes, 10);
    }

    $stream = implode('', $lines);

    $objects = [];
    $objects[] = "%PDF-1.4\n";
    $objects[1] = "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
    $objects[2] = "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
    $objects[3] = "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
    $objects[4] = "4 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n";
    $objects[5] = "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";

    $xref = "xref\n0 " . (count($objects)) . "\n0000000000 65535 f \n";
    $offset = strlen($objects[0]);
    for ($i = 1; $i < count($objects); $i++) {
        $xref .= sprintf('%010d 00000 n \n', $offset);
        $offset += strlen($objects[$i]);
    }

    $xrefOffset = $offset;
    $pdf = implode('', $objects) . $xref . "trailer<< /Size " . count($objects) . " /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";

    return $pdf;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit('Venda inválida');
}

$stmt = $pdo->prepare('SELECT v.*, c.nome AS cliente_nome, u.nome AS usuario_nome FROM vendas v LEFT JOIN clientes c ON v.cliente_id = c.id LEFT JOIN usuarios u ON v.usuario_id = u.id WHERE v.id = ?');
$stmt->execute([$id]);
$sale = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$sale) {
    http_response_code(404);
    exit('Venda não encontrada');
}

$stmt = $pdo->prepare('SELECT vi.*, m.nome AS medicamento_nome FROM venda_items vi LEFT JOIN medicamentos m ON vi.medicamento_id = m.id WHERE vi.venda_id = ?');
$stmt->execute([$id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$settings = [];
if (file_exists('config.json')) {
    $settings = json_decode(file_get_contents('config.json'), true);
}

$pdf = buildPdf($sale, ['nome' => $sale['cliente_nome']], ['nome' => $sale['usuario_nome']], $items, $settings);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="nota_fiscal_' . $sale['numero_venda'] . '.pdf"');
header('Content-Length: ' . strlen($pdf));

ob_clean();
flush();
echo $pdf;
exit;
