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

    // Verificar se a coluna apelido existe, se não, criar
    try {
        $pdo->exec("ALTER TABLE usuarios ADD COLUMN apelido VARCHAR(255) NULL");
    } catch (PDOException $e) {
        // Coluna já existe, ignorar erro
        if (strpos($e->getMessage(), 'Duplicate column name') === false) {
            throw $e;
        }
    }

    $user_id = $_SESSION['user_id'];
    $dados = json_decode(file_get_contents('php://input'), true);

    if (!$dados) {
        echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
        exit;
    }

    $nome_completo = $dados['nome_completo'] ?? null;
    $apelido = $dados['apelido'] ?? null;

    // Atualizar nome completo se fornecido
    if ($nome_completo !== null && trim($nome_completo) !== '') {
        $stmt = $pdo->prepare("UPDATE usuarios SET nome_completo = :nome WHERE id = :user_id");
        $stmt->execute([
            ':nome' => trim($nome_completo),
            ':user_id' => $user_id
        ]);
        $_SESSION['user_name'] = trim($nome_completo);
    }

    // Atualizar apelido se fornecido
    if ($apelido !== null) {
        $stmt = $pdo->prepare("UPDATE usuarios SET apelido = :apelido WHERE id = :user_id");
        $stmt->execute([
            ':apelido' => trim($apelido) !== '' ? trim($apelido) : null,
            ':user_id' => $user_id
        ]);
    }

    // Buscar dados atualizados
    $stmt = $pdo->prepare("SELECT nome_completo, apelido FROM usuarios WHERE id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'message' => 'Perfil atualizado com sucesso!',
        'nome_completo' => $usuario['nome_completo'],
        'apelido' => $usuario['apelido']
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Erro no banco de dados: ' . $e->getMessage()]);
}
?>

