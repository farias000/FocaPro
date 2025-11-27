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

    $user_id = $_SESSION['user_id'];
    $dados = json_decode(file_get_contents('php://input'), true);
    $agendamento_id = $dados['id'] ?? null;

    if (!$agendamento_id) {
        echo json_encode(['success' => false, 'message' => 'ID do agendamento não fornecido']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM agendamentos WHERE id = :id AND user_id = :user_id");
    $stmt->execute([
        ':id' => $agendamento_id,
        ':user_id' => $user_id
    ]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Agendamento deletado com sucesso']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Agendamento não encontrado']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

