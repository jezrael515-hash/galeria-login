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

if (
    Database::driver() === 'postgres' &&
    is_string($imageData) &&
    str_starts_with($imageData, '\\x')
) {
    $imageData = hex2bin(substr($imageData, 2));
}

header('Content-Type: ' . $photo['mime_type']);
header('Content-Length: ' . strlen($imageData));

echo $imageData;
exit;