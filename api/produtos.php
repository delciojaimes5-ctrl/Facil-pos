<?php
require 'config.php';
exigirSessao();

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {

    case 'GET':
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome");
        echo json_encode($stmt->fetchAll());
        break;

    case 'POST':
        $d = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("
            INSERT INTO produtos (nome, tipo, codigo, categoria, preco, stock)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$d['nome'], $d['tipo'], $d['codigo'], $d['categoria'], $d['preco'], $d['stock']]);
        echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
        break;

    case 'PUT':
        $d = json_decode(file_get_contents('php://input'), true);
        $stmt = $pdo->prepare("
            UPDATE produtos SET nome=?, tipo=?, codigo=?, categoria=?, preco=?, stock=?
            WHERE id=?
        ");
        $stmt->execute([$d['nome'], $d['tipo'], $d['codigo'], $d['categoria'], $d['preco'], $d['stock'], $d['id']]);
        echo json_encode(['ok' => true]);
        break;

    case 'DELETE':
        $id = (int)($_GET['id'] ?? 0);
        $pdo->prepare("DELETE FROM produtos WHERE id = ?")->execute([$id]);
        echo json_encode(['ok' => true]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['erro' => 'Método não permitido']);
}
