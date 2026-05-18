<?php
declare(strict_types=1);

require_once __DIR__ . '/Auth.php';

class Photo {
    public static function upload(string $userId, array $file, string $title): array {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'message' => 'No se pudo subir la imagen.'];
        }

        if ($file['size'] > MAX_IMAGE_SIZE) {
            return ['ok' => false, 'message' => 'La imagen no debe superar 5 MB.'];
        }

        $mime = mime_content_type($file['tmp_name']);

        if (!in_array($mime, ALLOWED_IMAGE_TYPES, true)) {
            return ['ok' => false, 'message' => 'Formato no permitido. Usa JPG, PNG, WEBP o GIF.'];
        }

        $id = Auth::uuid();
        $title = trim($title) !== '' ? trim($title) : pathinfo($file['name'], PATHINFO_FILENAME);
        $data = file_get_contents($file['tmp_name']);

        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "INSERT INTO photos (id, user_id, title, mime_type, image_data)
             VALUES (:id, :user_id, :title, :mime_type, :image_data)"
        );

        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':mime_type', $mime);
        $stmt->bindValue(':image_data', $data, PDO::PARAM_LOB);

        $stmt->execute();

        return [
            'ok' => true,
            'message' => 'Foto subida correctamente en ' . Database::driver() . '.',
            'id' => $id
        ];
    }

    public static function list(string $userId): array {
        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "SELECT id, title, mime_type, created_at
             FROM photos
             WHERE user_id = :user_id
             ORDER BY created_at DESC"
        );

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    public static function getByOffset(string $userId, int $offset): ?array {
        $pdo = Database::connect();

        $countStmt = $pdo->prepare(
            "SELECT COUNT(*) AS total
             FROM photos
             WHERE user_id = :user_id"
        );

        $countStmt->execute([
            ':user_id' => $userId
        ]);

        $total = (int)$countStmt->fetch()['total'];

        if ($total === 0) {
            return null;
        }

        if ($offset < 0) {
            $offset = $total - 1;
        }

        if ($offset >= $total) {
            $offset = 0;
        }

        $stmt = $pdo->prepare(
            "SELECT id, title, mime_type, created_at
             FROM photos
             WHERE user_id = :user_id
             ORDER BY created_at DESC
             LIMIT 1 OFFSET :offset"
        );

        $stmt->bindValue(':user_id', $userId);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $photo = $stmt->fetch();

        if (!$photo) {
            return null;
        }

        $photo['offset'] = $offset;
        $photo['total'] = $total;

        return $photo;
    }

    public static function getImage(string $userId, string $photoId): ?array {
        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "SELECT mime_type, image_data
             FROM photos
             WHERE id = :id AND user_id = :user_id
             LIMIT 1"
        );

        $stmt->execute([
            ':id' => $photoId,
            ':user_id' => $userId
        ]);

        return $stmt->fetch() ?: null;
    }

    public static function delete(string $userId, string $photoId): bool {
        $pdo = Database::connect();

        $stmt = $pdo->prepare(
            "DELETE FROM photos
             WHERE id = :id AND user_id = :user_id"
        );

        $stmt->execute([
            ':id' => $photoId,
            ':user_id' => $userId
        ]);

        return $stmt->rowCount() > 0;
    }
}