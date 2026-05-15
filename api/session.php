<?php
require 'config.php';

if (!empty($_SESSION['user']) && time() < ($_SESSION['expira'] ?? 0)) {
    echo json_encode(['ok' => true, 'user' => $_SESSION['user']]);
} else {
    session_destroy();
    http_response_code(401);
    echo json_encode(['ok' => false]);
}
