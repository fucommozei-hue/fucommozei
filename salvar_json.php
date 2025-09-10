 <?php
header('Content-Type: application/json');

$arquivo = __DIR__ . "/dados.json";
$uploadDir = __DIR__ . "/pdfs";

if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Lê dados existentes
$dados = file_exists($arquivo) ? json_decode(file_get_contents($arquivo), true) : [];
if (!is_array($dados)) $dados = [];

// Recebe entrada JSON
$input = json_decode(file_get_contents("php://input"), true);
if (!$input) {
    echo json_encode(["success" => false, "msg" => "Nenhum dado recebido"]);
    exit;
}

// ===============================
// 1. Atualização de status de contrato (admin)
// ===============================
if (!empty($input['atualizar']) && !empty($input['dados'])) {
    file_put_contents($arquivo, json_encode($input['dados'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(["success" => true, "msg" => "Status atualizado"]);
    exit;
}

// ===============================
// 2. Criação de novo contrato (sem PDF ainda)
// ===============================
if (!empty($input['name']) && !empty($input['idCliente'])) {
    $idContrato = $input['idContrato'] ?? uniqid("FUCOM-");

    // Se for primeira chamada (sem PDF ainda)
    if (empty($input['filedata'])) {
        $novoContrato = [
            "idContrato" => $idContrato,
            "idCliente" => $input['idCliente'],
            "nome" => $input['name'],
            "telefone" => $input['phone'] ?? null,
            "morada" => $input['address'] ?? null,
            "valor" => $input['principal'] ?? null,
            "juros" => $input['interest'] ?? null,
            "total" => $input['total'] ?? null,
            "data" => $input['issueDate'] ?? null,
            "pdf" => null,
            "status" => "Pendente",
            "pagamentoStatus" => null
        ];
        $dados[] = $novoContrato;
        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["success" => true, "idContrato" => $idContrato]);
        exit;
    }

    // Se for segunda chamada (com PDF)
    if (!empty($input['filedata']) && !empty($input['idContrato'])) {
        foreach ($dados as &$contrato) {
            if ($contrato['idContrato'] === $input['idContrato']) {
                $pdfPath = $uploadDir . "/" . basename($input['filename']);
                file_put_contents($pdfPath, base64_decode($input['filedata']));
                $contrato['pdf'] = "pdfs/" . basename($input['filename']);
                break;
            }
        }
        unset($contrato);
        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["success" => true, "idContrato" => $input['idContrato']]);
        exit;
    }
}

// ===============================
// 3. Pagamento pelo cliente
// ===============================
if (!empty($input['acao']) && $input['acao'] === 'pagar' && !empty($input['idContrato'])) {
    $atualizado = false;
    foreach ($dados as &$contrato) {
        if ($contrato['idContrato'] === $input['idContrato']) {
            $contrato['pagamentoStatus'] = 'Aguardando'; // aguardando confirmação do admin
            $atualizado = true;
            break;
        }
    }
    unset($contrato);

    if ($atualizado) {
        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["success" => true, "msg" => "Pagamento registrado, aguardando confirmação do admin"]);
    } else {
        echo json_encode(["success" => false, "msg" => "Contrato não encontrado"]);
    }
    exit;
}

// ===============================
// 4. Confirmação de pagamento (admin)
// ===============================
if (!empty($input['acao']) && $input['acao'] === 'confirmar_pagamento' && !empty($input['idContrato']) && !empty($input['dataPagamento'])) {
    $atualizado = false;
    foreach ($dados as &$contrato) {
        if ($contrato['idContrato'] === $input['idContrato']) {
            $contrato['pagamentoStatus'] = 'Pago';
            $contrato['dataPagamento'] = $input['dataPagamento'];
            $atualizado = true;
            break;
        }
    }
    unset($contrato);

    if ($atualizado) {
        file_put_contents($arquivo, json_encode($dados, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        echo json_encode(["success" => true, "msg" => "Pagamento confirmado"]);
    } else {
        echo json_encode(["success" => false, "msg" => "Contrato não encontrado"]);
    }
    exit;
}

// ===============================
// 5. Atualização em lote (sobrescrever JSON)
// ===============================
if (!empty($input['atualizar']) && $input['atualizar'] === true && !empty($input['dados'])) {
    file_put_contents($arquivo, json_encode($input['dados'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    echo json_encode(["success" => true, "msg" => "Arquivo sobrescrito com sucesso"]);
    exit;
}

echo json_encode(["success" => false, "msg" => "Ação inválida ou dados insuficientes"]);