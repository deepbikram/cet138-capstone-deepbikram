<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Makes the page fit a phone screen -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Futsal Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php">Futsal Booking</a>
        <div class="navbar-nav flex-row flex-wrap gap-3">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="courts.php">Courts</a>
            <a class="nav-link" href="book.php">Book</a>
            <?php if (isset($_SESSION["admin_id"])): ?>
                <a class="nav-link" href="admin.php">Admin</a>
                <a class="nav-link" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
