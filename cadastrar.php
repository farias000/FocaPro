<?php
// cadastrar.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Configuração DB
$host = 'mysql.hostinger.com';
$dbname = 'u354897631_login_foca';
$usuario = 'u354897631_focapro';
$senha_db = '261088Fe.'; // ajuste conforme seu banco

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $senha_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verifica se recebeu POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo "Use método POST para enviar os dados.";
        exit;
    }

    $nome_completo = $_POST['nome_completo'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($nome_completo) || empty($email) || empty($senha)) {
        echo "Preencha todos os campos!";
        exit;
    }

    // Valida email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "E-mail inválido!";
        exit;
    }

    // Verifica se email já existe
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $stmt->execute([':email' => $email]);
    
    if ($stmt->fetch()) {
        echo "Este e-mail já está cadastrado.";
        exit;
    }

    // Criptografa a senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Insere novo usuário
    $stmt = $pdo->prepare("INSERT INTO usuarios (nome_completo, email, senha) VALUES (:nome, :email, :senha)");
    $stmt->execute([
        ':nome' => $nome_completo,
        ':email' => $email,
        ':senha' => $senha_hash
    ]);
    echo "Cadastro realizado com sucesso!";

} catch (PDOException $e) {
    echo "Erro no banco de dados: " . $e->getMessage();
}
?>