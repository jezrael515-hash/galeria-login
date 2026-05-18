<?php
require_once __DIR__ . '/../classes/Photo.php';

if (!is_logged_in()) {
    json_response(['ok' => false, 'message' => 'No autorizado.'], 401);
}

$user = current_user();
$photos = Photo::list($user['id']);

foreach ($photos as &$photo) {
    $photo['url'] = 'api/photo_image.php?id=' . urlencode($photo['id']);
}

json_response(['ok' => true, 'photos' => $photos]);
