<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'conn.php';

if (isset($_POST['verify'])) {

    $email = strtolower(trim($_POST['email']));
    $code = trim($_POST['code']);

    $stmt = $conn->prepare("
        SELECT reg_id, verification_code, verification_expires, email_verified_at, attempts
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

    $now = date("Y-m-d H:i:s");

    if ($user['email_verified_at']) {
        exit("Already verified.");
    }

    if ($user['attempts'] >= 5) {
        exit("Too many attempts. Try again later.");
    }

    if ($user['verification_expires'] < $now) {
        exit("Code expired. Please register again.");
    }

    // correct code
    if (hash_equals($user['verification_code'], $code)) {

        $stmt = $conn->prepare("
            UPDATE users
            SET email_verified_at = NOW(),
                verification_code = NULL,
                verification_expires = NULL,
                attempts = 0,
                status = 'active'
            WHERE reg_id = ?
        ");

        $stmt->bind_param("i", $user['reg_id']);
        $stmt->execute();

        echo "Email verified successfully. You can now login.";

    } else {

        $stmt = $conn->prepare("
            UPDATE users
            SET attempts = attempts + 1,
                last_attempt_at = NOW()
            WHERE reg_id = ?
        ");

        $stmt->bind_param("i", $user['reg_id']);
        $stmt->execute();

        echo "Invalid code.";
    }
}
?>