<?php
// File: auth.php
require_once 'config.php';
require_once 'models.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['flash_error'] = "Please provide username and password.";
    header('Location: index.php');
    exit;
}

$userModel = new UserModel($pdo);
$user = $userModel->findByUsername($username);

if (!$user || !password_verify($password, $user['Password'])) {
    $_SESSION['flash_error'] = "Invalid credentials.";
    header('Location: index.php');
    exit;
}

$_SESSION['user'] = [
    'userId' => (int)$user['userId'],
    'username' => $user['username'],
    'full_name' => $user['Full_Name'],
    'UserType' => $user['UserType'],
    'email' => $user['email'] ?? '',
    'phone_Number' => $user['phone_Number'] ?? '',
    'Address' => $user['Address'] ?? ''
];

$_SESSION['UserType'] = $user['UserType'];

header('Location: dashboard.php');
exit;
?>