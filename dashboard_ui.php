<?php
session_start();
require 'dashboard.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$users = getAllUsers($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
        th {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Users List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Verified</th>
        <th>Status</th>
        <th>Created</th>
    </tr>

    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['reg_id']) ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['email_verified_at'] ?? 'Not Verified') ?></td>
            <td><?= htmlspecialchars($user['status']) ?></td>
            <td><?= htmlspecialchars($user['created_at']) ?></td>
        </tr>
    <?php endforeach; ?>

</table>

</body>
</html>