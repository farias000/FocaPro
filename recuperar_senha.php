<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuração DB
$host = 'mysql.hostinger.com';
$dbname = 'u354897631_login_foca';
$usuario = 'u354897631_focapro';
$senha_db = '261088Fe.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se recebeu POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Use método POST']);
        exit;
    }

    $dados = json_decode(file_get_contents('php://input'), true);
    $email = $dados['email'] ?? '';
    $nova_senha = $dados['nova_senha'] ?? '';

    if (empty($email) || empty($nova_senha)) {
        echo json_encode(['success' => false, 'message' => 'Preencha todos os campos!']);
        exit;
    }

    // Valida email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'E-mail inválido!']);
        exit;
    }

    // Verifica se senha tem pelo menos 6 caracteres
    if (strlen($nova_senha) < 6) {
        echo json_encode(['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres!']);
        exit;
    }

    // Busca usuário pelo email
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        echo json_encode(['success' => false, 'message' => 'E-mail não encontrado!']);
        exit;
    }

    // Criptografa a nova senha
    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

    // Atualiza a senha
    $stmt = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE email = :email");
    $stmt->execute([
        ':senha' => $senha_hash,
        ':email' => $email
    ]);

    echo json_encode(['success' => true, 'message' => 'Senha alterada com sucesso!']);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

