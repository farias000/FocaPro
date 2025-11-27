<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificar se está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Não autorizado']);
    exit;
}

// Configuração DB
$host = 'mysql.hostinger.com';
$dbname = 'u354897631_login_foca';
$usuario = 'u354897631_focapro';
$senha_db = '261088Fe.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Criar tabela se não existir
    $pdo->exec("CREATE TABLE IF NOT EXISTS agendamentos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        user_email VARCHAR(255) NOT NULL,
        data_agendamento DATE NOT NULL,
        hora_agendamento TIME,
        titulo VARCHAR(255) NOT NULL,
        descricao TEXT,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_user_date (user_id, data_agendamento)
    )");

    $user_id = $_SESSION['user_id'];
    $user_email = $_SESSION['user_email'];
    $dados = json_decode(file_get_contents('php://input'), true);

    if (!$dados || !isset($dados['data']) || !isset($dados['titulo'])) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO agendamentos (user_id, user_email, data_agendamento, hora_agendamento, titulo, descricao) VALUES (:user_id, :user_email, :data, :hora, :titulo, :descricao)");
    $stmt->execute([
        ':user_id' => $user_id,
        ':user_email' => $user_email,
        ':data' => $dados['data'],
        ':hora' => $dados['hora'] ?? null,
        ':titulo' => $dados['titulo'],
        ':descricao' => $dados['descricao'] ?? null
    ]);

    echo json_encode(['success' => true, 'message' => 'Agendamento salvo com sucesso', 'id' => $pdo->lastInsertId()]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

