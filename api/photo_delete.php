<?php
require_once __DIR__ . '/../classes/Photo.php';

if (!is_logged_in()) {
    json_response(['ok' => false, 'message' => 'No autorizado.'], 401);
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? '';

if ($id === '') {
    json_response(['ok' => false, 'message' => 'ID de foto requerido.'], 400);
}

$user = current_user();
$deleted = Photo::delete($user['id'], $id);

json_response([
    'ok' => $deleted,
    'message' => $deleted ? 'Foto eliminada correctamente.' : 'No se encontró la foto.'
], $deleted ? 200 : 404);
