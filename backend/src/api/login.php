<?php
session_start();

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/../config/database.php';

requireMethod('POST');

$input = getJsonInput();
$mode = strtolower(trim($input['mode'] ?? 'login'));
$email = trim($input['email'] ?? '');
$customerPassword = trim($input['password'] ?? '');
$customerName = trim($input['username'] ?? ($input['name'] ?? ''));
$telephone = trim($input['telephone'] ?? '');
$address = trim($input['address'] ?? '');

if ($email === '' || $customerPassword === '') {
    jsonResponse([
        'success' => false,
        'message' => 'Email and password are required.',
    ], 422);
}

try {
    $pdo = getPDO();

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($mode === 'signup' || $mode === 'register') {
        if ($user) {
            jsonResponse([
                'success' => false,
                'message' => 'This email is already registered. Please log in instead.',
            ], 409);
        }

        if ($customerName === '') {
            $customerName = strstr($email, '@', true) ?: $email;
        }

        $stmt = $pdo->prepare('
            INSERT INTO users (username, telephone, email, password, address, role)
            VALUES (:username, :telephone, :email, :password, :address, "customer")
        ');
        $stmt->execute([
            ':username' => $customerName,
            ':telephone' => $telephone,
            ':email' => $email,
            ':password' => password_hash($customerPassword, PASSWORD_DEFAULT),
            ':address' => $address,
        ]);

        $stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = :id LIMIT 1');
        $stmt->execute([':id' => (int) $pdo->lastInsertId()]);
        $user = $stmt->fetch();
    } else {
        if (!$user) {
            jsonResponse([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        if (!password_verify($customerPassword, $user['password'])) {
            jsonResponse([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }
    }

    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_name'] = $user['username'];
    $_SESSION['user_email'] = $user['email'];

    jsonResponse([
        'success' => true,
        'message' => $mode === 'signup' || $mode === 'register'
            ? 'Sign up success.'
            : 'Login success.',
        'data' => [
            'id' => (int) $user['user_id'],
            'username' => $user['username'],
            'telephone' => $user['telephone'],
            'email' => $user['email'],
            'address' => $user['address'],
            'role' => $user['role'],
        ],
    ]);
} catch (Throwable $e) {
    jsonResponse([
        'success' => false,
        'message' => 'Login failed.',
        'error' => $e->getMessage(),
    ], 500);
}
