<?php
$email = strtolower(trim($_GET['email'] ?? ''));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Email</title>
</head>
<body>

<h2>Verify Email</h2>

<form action="verifyemail.php" method="POST">

    <input type="hidden" name="email"
           value="<?php echo htmlspecialchars($email); ?>">

    <input type="text" name="code" placeholder="6-digit code" required>

    <button type="submit" name="verify">Verify</button>

</form>

</body>
</html>