<?php
require 'includes/auth.php';
require 'includes/db.php';

$stmt = $pdo->prepare('SELECT id, name, price_per_hour FROM courts ORDER BY name');
$stmt->execute();
$courts = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1>Manage courts</h1>

<?php if (isset($_GET['in_use'])): ?>
    <div class="alert alert-danger">That court has bookings, so it cannot be deleted.</div>
<?php endif; ?>

<a class="btn btn-success mb-3" href="court_edit.php">Add court</a>
<a class="btn btn-outline-success mb-3" href="admin.php">Back to bookings</a>

<?php if (!$courts): ?>
    <div class="alert alert-warning">No courts yet.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr><th>Name</th><th>Price per hour</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($courts as $court): ?>
                    <tr>
                        <td><?= htmlspecialchars($court['name']) ?></td>
                        <td>Rs. <?= htmlspecialchars($court['price_per_hour']) ?></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-primary" href="court_edit.php?id=<?= (int) $court['id'] ?>">Edit</a>
                            <form method="post" action="court_delete.php" class="d-inline" onsubmit="return confirm('Delete this court?')">
                                <input type="hidden" name="id" value="<?= (int) $court['id'] ?>">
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
