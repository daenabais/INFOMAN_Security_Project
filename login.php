<?php
session_start();
require 'conn.php';

if (isset($_POST['login'])) {

    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("
        SELECT reg_id, password, email_verified_at, status
        FROM users
        WHERE email = ?
    ");

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        exit("No account found.");
    }

    $user = $result->fetch_assoc();

    if ($user['status'] !== 'active') {
        exit("Account not active.");
    }

    if ($user['email_verified_at'] === null) {
        exit("Email not verified.");
    }

    if (!password_verify($password, $user['password'])) {
        exit("Invalid password.");
    }

    $_SESSION['user_id'] = $user['reg_id'];

    header("Location: dashboard_ui.php");
    exit();
}
?>