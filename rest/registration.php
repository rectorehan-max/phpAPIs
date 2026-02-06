<?php

require '../includes/connect_db.php'; 

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['username']) && isset($data['password']) && isset($data['email'])) {
    $username = htmlspecialchars($data['username']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT); 
    $email = htmlspecialchars($data['email']);
    $first_name = isset($data['first_name']) ? htmlspecialchars($data['first_name']) : null;
    $last_name = isset($data['last_name']) ? htmlspecialchars($data['last_name']) : null;

    try {
        $stmt = $pdo->prepare("INSERT INTO user (username, user_password, email, first_name, last_name) 
                               VALUES (:username, :user_password, :email, :first_name, :last_name)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':user_password', $password);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':first_name', $first_name);
        $stmt->bindParam(':last_name', $last_name);

        $stmt->execute();

        echo json_encode(['message' => 'User registered successfully.']);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Missing required fields (username, password, email).']);
}
?>

