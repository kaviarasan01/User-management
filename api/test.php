<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/user-mgmt/lib/User.class.php");
require_once($_SERVER['DOCUMENT_ROOT'] . "/user-mgmt/lib/Database.class.php");

header('Content-Type: application/json');

try {
    $test = $_GET['test'] ?? null;
    
    if ($test === 'exists') {
        $username = $_GET['username'] ?? null;
        if (!$username) {
            http_response_code(400);
            echo json_encode([
                'status' => false,
                'error' => 'username is required',
            ], JSON_PRETTY_PRINT);
            exit;
        }
        $exists = User::userExists($username);
        echo json_encode([
            'status' => true,
            'exists' => $exists,
            'username' => $username,
        ], JSON_PRETTY_PRINT);
        exit;
    }
    
    $username = $_POST['username'] ?? $_GET['username'] ?? null;
    $email = $_POST['email'] ?? $_GET['email'] ?? null;
    $password = $_POST['password'] ?? $_GET['password'] ?? null;

    if (!$username || !$email || !$password) {
        http_response_code(400);
        echo json_encode([
            'status' => false,
            'error' => 'username, email, and password are required',
        ], JSON_PRETTY_PRINT);
        exit;
    }

    $user = User::create($username, $email, $password);
    $userId = mysqli_insert_id(Database::getConnection());
    echo json_encode([
        'status' => true,
        'message' => 'user created',
        'user_id' => $userId,
    ], JSON_PRETTY_PRINT);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode([
        'status' => false,
        'error' => $e->getMessage(),
    ], JSON_PRETTY_PRINT);

}
