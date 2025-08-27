<?php
define('EMAILS_FILE', 'emails.txt');

function send_json_response($success, $message) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(false, 'Método não permitido. Utilize POST.');
}

if (empty($_POST['email'])) {
    send_json_response(false, 'O campo de e-mail é obrigatório.');
}

$email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json_response(false, 'E-mail inválido. Por favor, insira um e-mail válido.');
}

$entry = $email . ' | ' . date('Y-m-d H:i:s') . PHP_EOL;

if (file_put_contents(EMAILS_FILE, $entry, FILE_APPEND | LOCK_EX) !== false) {
    header("Location: obrigado.php?email=" . urlencode($email));
    exit();
} else {
    send_json_response(false, 'Erro ao salvar o e-mail. Por favor, tente novamente mais tarde.');
}
?>
