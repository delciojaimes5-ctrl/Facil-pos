<?php
require 'config.php';

$dados       = json_decode(file_get_contents('php://input'), true);
$user        = trim($dados['user']        ?? '');
$pass        = $dados['pass']             ?? '';
$passConfirm = $dados['passConfirm']      ?? '';

if (!$user || !$pass || !$passConfirm) {
    http_response_code(400);
    echo json_encode(['erro' => 'Preencha todos os campos']);
    exit;
}

if (strlen($user) < 3) {
    http_response_code(400);
    echo json_encode(['erro' => 'O utilizador deve ter pelo menos 3 caracteres']);
    exit;
}

if (strlen($pass) < 6) {
    http_response_code(400);
    echo json_encode(['erro' => 'A senha deve ter pelo menos 6 caracteres']);
    exit;
}

if ($pass !== $passConfirm) {
    http_response_code(400);
    echo json_encode(['erro' => 'As senhas não coincidem']);
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(user) = LOWER(?)");
$stmt->execute([$user]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['erro' => 'Este utilizador já existe']);
    exit;
}

$hash = hash('sha256', $pass);
$pdo->prepare("INSERT INTO usuarios (user, pass_hash) VALUES (?, ?)")->execute([$user, $hash]);

echo json_encode(['ok' => true]);
