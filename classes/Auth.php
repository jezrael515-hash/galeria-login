<?php
declare(strict_types=1);

require_once __DIR__ . '/Database.php';

class Auth {
    public static function uuid(): string {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public static function register(string $username, string $email, string $password): array {
        $username = trim($username);
        $email = trim($email);

        if ($username === '' || $email === '' || $password === '') {
            return ['ok' => false, 'message' => 'Todos los campos son obligatorios.'];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Correo no válido.'];
        }
        if (strlen($password) < 6) {
            return ['ok' => false, 'message' => 'La contraseña debe tener mínimo 6 caracteres.'];
        }

        $id = self::uuid();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "INSERT INTO users (id, username, email, password_hash)
             VALUES (:id, :username, :email, :password_hash)"
        );
        $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $hash
        ]);
        return ['ok' => true, 'message' => 'Registro exitoso en ' . Database::driver() . '. Ahora inicia sesión.'];
    }

    public static function login(string $userOrEmail, string $password): array {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            "SELECT id, username, email, password_hash
             FROM users
             WHERE username = :value OR email = :value
             LIMIT 1"
        );
        $stmt->execute([':value' => trim($userOrEmail)]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return ['ok' => false, 'message' => 'Usuario/correo o contraseña incorrectos.'];
        }
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'db' => Database::driver()
        ];
        return ['ok' => true, 'message' => 'Login correcto.'];
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
    }
}
