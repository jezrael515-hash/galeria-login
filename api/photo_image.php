<?php
require_once __DIR__ . '/../classes/Photo.php';

if (!is_logged_in()) {
    http_response_code(401);
    exit('No autorizado');
}

$id = $_GET['id'] ?? '';
$user = current_user();

$photo = Photo::getImage($user['id'], $id);

if (!$photo) {
    http_response_code(404);
    exit('Imagen no encontrada');
}

header('Content-Type: ' . $photo['mime_type']);
header('Cache-Control: private, max-age=300');
echo $photo['image_data'];
