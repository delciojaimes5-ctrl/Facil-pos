<?php
require 'config.php';

$user = 'admin';
$pass = 'Admin@2026';
$hash = hash('sha256', $pass);

$stmt = $pdo->prepare("SELECT id FROM usuarios WHERE user = ?");
$stmt->execute([$user]);

if ($stmt->fetch()) {
    $pdo->prepare("UPDATE usuarios SET pass_hash = ? WHERE user = ?")
        ->execute([$hash, $user]);
    echo "Utilizador admin atualizado com sucesso.";
} else {
    $pdo->prepare("INSERT INTO usuarios (user, pass_hash) VALUES (?, ?)")
        ->execute([$user, $hash]);
    echo "Utilizador admin criado com sucesso.";
}

echo "<br>Utilizador: <b>admin</b> | Senha: <b>Admin@2026</b>";
echo "<br><br><b>Apaga este ficheiro depois de usar!</b>";
