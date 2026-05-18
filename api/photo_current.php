<?php
require_once __DIR__ . '/../classes/Photo.php';

if (!is_logged_in()) {
    json_response(['ok' => false, 'message' => 'No autorizado.'], 401);
}

$user = current_user();
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

$photo = Photo::getByOffset($user['id'], $offset);

if (!$photo) {
    json_response(['ok' => true, 'empty' => true, 'message' => 'No hay fotos subidas.']);
}

json_response([
    'ok' => true,
    'empty' => false,
    'photo' => [
        'id' => $photo['id'],
        'title' => $photo['title'],
        'created_at' => $photo['created_at'],
        'offset' => $photo['offset'],
        'total' => $photo['total'],
        'url' => 'api/photo_image.php?id=' . urlencode($photo['id'])
    ]
]);
