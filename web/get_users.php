<?php

require '../includes/connect_db.php';

header('Content-type: application/json');

try {
    $stmt = $pdo->prepare("SELECT id, username, email, first_name, last_name, created_at FROM user");
    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($users);
} catch (PDOException $e) {
    echo json_encode(['error' => 'Fetching users: ' . $e->getMessage()]);
}
