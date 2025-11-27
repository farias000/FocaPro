<?php
session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['logged_in' => false]);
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
            // Se não for erro de coluna duplicada, relançar
        }
    }
    
    $stmt = $pdo->prepare("SELECT nome_completo, apelido FROM usuarios WHERE id = :user_id");
    $stmt->execute([':user_id' => $_SESSION['user_id']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'logged_in' => true,
        'user_id' => $_SESSION['user_id'],
        'user_email' => $_SESSION['user_email'],
        'user_name' => $_SESSION['user_name'],
        'apelido' => $usuario['apelido'] ?? null
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'logged_in' => true,
        'user_id' => $_SESSION['user_id'],
        'user_email' => $_SESSION['user_email'],
        'user_name' => $_SESSION['user_name'],
        'apelido' => null
    ]);
}
?>

