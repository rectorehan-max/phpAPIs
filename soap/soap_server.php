<?php
require '../includes/connect_db.php';

class UserService {
    public function getUserByUsername($username) {
        global $pdo;

        $stmt = $pdo->prepare(
            "SELECT id, username, email, first_name, last_name, created_at FROM user WHERE username = :username"
        );
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }
}

$server = new SoapServer(null, [
    'uri' => 'urn:UserService'
]);

$server->setClass(UserService::class);
$server->handle();

