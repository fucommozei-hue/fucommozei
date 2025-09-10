<?php
$idCliente = trim($_POST['idCliente']);

$clientesFile = __DIR__ . "/clientes.json";
$clientes = file_exists($clientesFile) ? json_decode(file_get_contents($clientesFile), true) : [];

// Procura o cliente pelo ID
foreach ($clientes as $c) {
    if ($c['idCliente'] === $idCliente) {
        // Redireciona para o formulário com o ID do cliente
        header("Location: index.html?idCliente=" . urlencode($idCliente));
        exit;
    }
}

// Se chegou aqui, não encontrou o cliente
die("
    <div style='font-family: Arial; padding: 20px;'>
        <h2 style='color: red;'>ID de cliente não encontrado</h2>
        <p>Verifique se digitou corretamente o seu código.</p>
        <a href='inicial.html' style='display:inline-block; padding:10px 15px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Voltar</a>
    </div>
");