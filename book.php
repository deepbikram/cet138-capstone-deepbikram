<?php
require 'includes/db.php';
require 'includes/booking.php';

$errors = [];
$min_date = date("Y-m-d"); // The date picker will not offer past days

// Coming from the courts page: pre-select the court in the dropdown
$booking['court_id'] = (string) filter_input(INPUT_GET, 'court_id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking = read_booking();
    $errors = check_booking($booking, $courts, $slots);

    // Visitors cannot book a time in the past
    if (!$errors && strtotime($booking['booking_date'] . ' ' . $booking['start_time']) < time()) {
        $errors[] = 'That time has already passed.';
    }

    if (!$errors) {
        try {
            // Prepared statement: values are sent separately from the SQL
            $stmt = $pdo->prepare('INSERT INTO bookings (court_id, customer_name, phone, booking_date, start_time) VALUES (:court_id, :customer_name, :phone, :booking_date, :start_time)');
            $stmt->execute($booking);
            // Redirect so that refreshing the page does not book twice
            header('Location: book.php?success=1');
            exit;
        } catch (PDOException $e) {
            // 23000 means a database rule was broken: the slot is already taken
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors[] = 'That court is already booked at that time.';
        }
    }
}

require 'includes/header.php';
?>

<h1>Book a court</h1>

<?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Your booking is saved.</div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" class="col-md-6">
    <?php require 'includes/booking_fields.php'; ?>
    <button class="btn btn-success" type="submit">Book</button>
</form>

<?php require 'includes/footer.php'; ?>
