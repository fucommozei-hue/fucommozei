<?php
$nome = trim($_POST['nome']);
$telefone = trim($_POST['telefone']);

$clientesFile = __DIR__ . "/clientes.json";
$clientes = file_exists($clientesFile) ? json_decode(file_get_contents($clientesFile), true) : [];

// Verifica duplicados
foreach ($clientes as $c) {
    if (strcasecmp($c['nome'], $nome) === 0 && $c['telefone'] === $telefone) {
        die("Já existe um cliente com este nome e telefone. <a href='index.html'>Voltar</a>");
    }
}

// Cria ID único
$idCliente = "FUCOM-" . date("Ymd") . "-" . strtoupper(substr(md5(uniqid()),0,6));

$clientes[] = [
    "idCliente" => $idCliente,
    "nome" => $nome,
    "telefone" => $telefone
];

file_put_contents($clientesFile, json_encode($clientes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Redireciona para formulário
header("Location: index.html?idCliente=" . urlencode($idCliente));
exit;