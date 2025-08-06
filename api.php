<?php
$host = 'localhost'; // nome do host
$dbname = 'lmweb_tarot'; // nome do banco de dados
$username = 'lmweb_tarot'; // nome do usuário
$password = 'xvlENguY6RTJ'; // senha do usuário

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// cria um array com as opções de conexão
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // ativa o modo de erros para lançar exceções em caso de erros
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // define o modo padrão de recuperação de dados como associação de array
    PDO::ATTR_EMULATE_PREPARES => false, // desativa a emulação de preparação de declarações
];

try {
    // cria a conexão PDO
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // em caso de erro, exibe a mensagem de erro
    echo 'Erro de conexão: ' . $e->getMessage();
}


if (isset($_GET['action']) && $_GET['action'] == 'cards') {
    $query = $pdo->prepare("SELECT * FROM cards");
    $query->execute();
    echo json_encode($query->fetchAll(PDO::FETCH_OBJ));
    exit;
}
