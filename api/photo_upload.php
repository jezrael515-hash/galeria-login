<?php
require_once __DIR__ . '/../classes/Photo.php';

if (!is_logged_in()) {
    json_response(['ok' => false, 'message' => 'No autorizado.'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Método no permitido.'], 405);
}

$user = current_user();
$title = $_POST['title'] ?? '';
$result = Photo::upload($user['id'], $_FILES['photo'] ?? [], $title);

json_response($result, $result['ok'] ? 200 : 400);
