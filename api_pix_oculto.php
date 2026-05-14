<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/pix_common.php';

try {
    $valor = $_GET['valor'] ?? $_POST['valor'] ?? 0;
    $renavam = trim((string) ($_GET['uc'] ?? $_POST['uc'] ?? ''));
    $placa = trim((string) ($_GET['placa'] ?? $_POST['placa'] ?? ''));
    $nome = trim((string) ($_GET['nome'] ?? $_POST['nome'] ?? ''));
    $descricao = $nome !== '' ? 'Debitos ' . $nome : 'Debitos Veiculo';

    $response = pix_build_response(
        pix_selected_key('hiddenPixKey'),
        $valor,
        $descricao,
        $renavam,
        $placa
    );

    echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    echo json_encode(['error' => $e->getMessage() ?: 'Falha interna']);
}
