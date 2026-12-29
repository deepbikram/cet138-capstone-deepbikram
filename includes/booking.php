<?php
// Shared by the public booking page and the admin add/edit page
date_default_timezone_set('Asia/Kathmandu');

$stmt = $pdo->prepare('SELECT id, name FROM courts ORDER BY name');
$stmt->execute();
$courts = $stmt->fetchAll();

// Hourly slots from 06:00 to 20:00
$slots = [];
for ($hour = 6; $hour <= 20; $hour++) {
    $slots[] = sprintf('%02d:00', $hour);
}

// An empty form
$booking = ['court_id' => '', 'customer_name' => '', 'phone' => '', 'booking_date' => '', 'start_time' => ''];

// Read the five form fields
function read_booking()
{
    return [
        'court_id' => (string) filter_input(INPUT_POST, 'court_id'),
        'customer_name' => trim((string) filter_input(INPUT_POST, 'customer_name')),
        'phone' => trim((string) filter_input(INPUT_POST, 'phone')),
        'booking_date' => (string) filter_input(INPUT_POST, 'booking_date'),
        'start_time' => (string) filter_input(INPUT_POST, 'start_time'),
    ];
}

// Check everything again in PHP, because HTML checks can be bypassed
function check_booking($booking, $courts, $slots)
{
    $errors = [];
    if (!in_array($booking['court_id'], array_column($courts, 'id'))) {
        $errors[] = 'Choose a court.';
    }
    if ($booking['customer_name'] === '' || mb_strlen($booking['customer_name']) > 100) {
        $errors[] = 'Enter your name (up to 100 characters).';
    }
    if (!preg_match('/^[0-9]{10}$/', $booking['phone'])) {
        $errors[] = 'Phone number must be 10 digits.';
    }
    if (!in_array($booking['start_time'], $slots, true)) {
        $errors[] = 'Choose a time.';
    }
    // The date must be real, for example not 30 February
    $date = DateTime::createFromFormat('Y-m-d', $booking['booking_date']);
    if (!$date || $date->format('Y-m-d') !== $booking['booking_date']) {
        $errors[] = 'Choose a valid date.';
    }
    return $errors;
}
