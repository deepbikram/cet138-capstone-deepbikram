<?php
require 'includes/auth.php';
require 'includes/db.php';

// Only delete on a form submit (POST), never just by visiting a link
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare('DELETE FROM courts WHERE id = ?');
        $stmt->execute([filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT)]);
    } catch (PDOException $e) {
        // 23000: the foreign key stops us deleting a court that has bookings
        if ($e->getCode() !== '23000') {
            throw $e;
        }
        header('Location: court_admin.php?in_use=1');
        exit;
    }
}
header('Location: court_admin.php');
exit;
