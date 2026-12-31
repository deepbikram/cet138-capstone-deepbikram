<?php
// Adds a new booking, or edits one when the URL has ?id=
require 'includes/auth.php';
require 'includes/db.php';
require 'includes/booking.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$errors = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT court_id, customer_name, phone, booking_date, start_time FROM bookings WHERE id = ?');
    $stmt->execute([$id]);
    $booking = $stmt->fetch();
    if (!$booking) {
        header('Location: admin.php');
        exit;
    }
    // The database gives 07:00:00, the dropdown uses 07:00
    $booking['start_time'] = substr($booking['start_time'], 0, 5);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking = read_booking();
    $errors = check_booking($booking, $courts, $slots);

    if (!$errors) {
        try {
            if ($id) {
                $stmt = $pdo->prepare('UPDATE bookings SET court_id = :court_id, customer_name = :customer_name, phone = :phone, booking_date = :booking_date, start_time = :start_time WHERE id = :id');
                $stmt->execute($booking + ['id' => $id]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO bookings (court_id, customer_name, phone, booking_date, start_time, admin_id) VALUES (:court_id, :customer_name, :phone, :booking_date, :start_time, :admin_id)');
                // Also record which admin added the booking
                $stmt->execute($booking + ['admin_id' => $_SESSION['admin_id']]);
            }
            header('Location: admin.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors[] = 'That court is already booked at that time.';
        }
    }
}

require 'includes/header.php';
?>

<h1><?= $id ? 'Edit booking' : 'Add booking' ?></h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" class="col-md-6">
    <?php require 'includes/booking_fields.php'; ?>
    <button class="btn btn-success" type="submit">Save</button>
    <a class="btn btn-secondary" href="admin.php">Cancel</a>
</form>

<?php require 'includes/footer.php'; ?>
