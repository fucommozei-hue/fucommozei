  <?php
$host = "sql212.infinityfree.com";  // Servidor do banco de dados
$dbname = "if0_39893689_fucom";  // Nome do banco de dados
$user = "if0_39893689";  // Usuário do banco de dados
$password = "iHhiDepasXJtBW";  // Senha do banco de dados

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,  // Ativar erros para depuração
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // Pegar resultados como array associativo
        PDO::ATTR_EMULATE_PREPARES => false,  // Melhor segurança contra SQL Injection
    ]);
} catch (PDOException $e) {
    die("Erro ao conectar ao banco de dados: " . $e->getMessage());
}
