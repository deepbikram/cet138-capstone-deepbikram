<?php
require 'includes/auth.php';
require 'includes/db.php';

// Only delete on a form submit (POST), never just by visiting a link
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
    $stmt->execute([filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)]);
}
header('Location: admin.php');
exit;
