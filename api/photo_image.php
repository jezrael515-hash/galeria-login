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

$imageData = $photo['image_data'];

if (is_resource($imageData)) {
    $imageData = stream_get_contents($imageData);
}

header('Content-Type: ' . $photo['mime_type']);
header('Content-Length: ' . strlen($imageData));
header('Cache-Control: private, max-age=300');

echo $imageData;
exit;