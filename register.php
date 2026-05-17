<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'conn.php';
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = strtolower(trim($_POST['email']));
    $password = trim($_POST['password']);

    // check duplicate email
    $stmt = $conn->prepare("SELECT reg_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        exit("Email already exists.");
    }
    $stmt->close();

    // generate code + expiry
    $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $expires = date("Y-m-d H:i:s", strtotime("+10 minutes"));

    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // insert user
    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password, verification_code, verification_expires, attempts, status)
        VALUES (?, ?, ?, ?, ?, 0, 'pending')
    ");

    $stmt->bind_param("sssss", $name, $email, $hashed, $code, $expires);
    $stmt->execute();
    $stmt->close();

    // send email
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'syncdeskus@gmail.com';
        $mail->Password = 'jtuv ldjw dqun iffz';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('syncdeskus@gmail.com', 'System');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Verify your email";
        $mail->Body = "Your verification code is: <b>$code</b>";

        $mail->send();

        header("Location: verify.php?email=" . urlencode($email));
        exit();

    } catch (Exception $e) {
        exit("Mail error: " . $mail->ErrorInfo);
    }
}
?>