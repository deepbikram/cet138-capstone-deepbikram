<?php
require 'includes/auth.php';
require 'includes/db.php';

$search = trim((string) filter_input(INPUT_GET, 'search'));

// JOIN gets the court name from the courts table. An empty search matches everyone.
// LEFT JOIN keeps bookings made by visitors, which have no admin.
$stmt = $pdo->prepare('SELECT bookings.*, courts.name AS court_name, admins.username AS admin_name
    FROM bookings
    JOIN courts ON bookings.court_id = courts.id
    LEFT JOIN admins ON bookings.admin_id = admins.id
    WHERE bookings.customer_name LIKE ?
    ORDER BY booking_date, start_time');
$stmt->execute(["%$search%"]);
$bookings = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1>Bookings</h1>

<a class="btn btn-success mb-3" href="booking_edit.php">Add booking</a>
<a class="btn btn-outline-success mb-3" href="court_admin.php">Manage courts</a>

<form method="get" class="d-flex gap-2 mb-3">
    <input class="form-control" name="search" placeholder="Search by customer name" value="<?= htmlspecialchars($search) ?>">
    <button class="btn btn-outline-success">Search</button>
</form>

<?php if (!$bookings): ?>
    <div class="alert alert-warning">No bookings found.</div>
<?php else: ?>
    <!-- table-responsive lets the table scroll sideways on a phone -->
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr><th>Name</th><th>Phone</th><th>Court</th><th>Date</th><th>Time</th><th>Added by</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['customer_name']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['court_name']) ?></td>
                        <td><?= htmlspecialchars($row['booking_date']) ?></td>
                        <td><?= htmlspecialchars(substr($row['start_time'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars($row['admin_name'] ?? 'Visitor') ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-primary" href="booking_edit.php?id=<?= (int) $row['id'] ?>">Edit</a>
                            <form method="post" action="booking_delete.php" class="d-inline" onsubmit="return confirm('Delete this booking?')">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require 'includes/footer.php'; ?>
