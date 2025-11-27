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
    $pdo->exec("CREATE TABLE IF NOT EXISTS dados_usuario (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        user_email VARCHAR(255) NOT NULL,
        dados_json TEXT NOT NULL,
        data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user (user_id)
    )");

    $user_id = $_SESSION['user_id'];
    $user_email = $_SESSION['user_email'];
    $dados = file_get_contents('php://input');
    $dados_json = json_decode($dados, true);

    if ($dados_json === null) {
        echo json_encode(['success' => false, 'message' => 'JSON inválido']);
        exit;
    }

    // Verificar se já existe registro para este usuário
    $stmt = $pdo->prepare("SELECT id FROM dados_usuario WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $existe = $stmt->fetch();

    if ($existe) {
        // Atualizar
        $stmt = $pdo->prepare("UPDATE dados_usuario SET dados_json = :dados WHERE user_id = :user_id");
        $stmt->execute([
            ':dados' => $dados,
            ':user_id' => $user_id
        ]);
    } else {
        // Inserir
        $stmt = $pdo->prepare("INSERT INTO dados_usuario (user_id, user_email, dados_json) VALUES (:user_id, :user_email, :dados)");
        $stmt->execute([
            ':user_id' => $user_id,
            ':user_email' => $user_email,
            ':dados' => $dados
        ]);
    }

    echo json_encode(['success' => true, 'message' => 'Dados salvos com sucesso']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

