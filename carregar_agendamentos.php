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
    $mes = $_GET['mes'] ?? date('m');
    $ano = $_GET['ano'] ?? date('Y');

    $stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE user_id = :user_id AND MONTH(data_agendamento) = :mes AND YEAR(data_agendamento) = :ano ORDER BY data_agendamento, hora_agendamento");
    $stmt->execute([
        ':user_id' => $user_id,
        ':mes' => $mes,
        ':ano' => $ano
    ]);
    $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($agendamentos);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

