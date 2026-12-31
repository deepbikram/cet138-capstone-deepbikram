<?php
require 'includes/db.php';

// Get every court, cheapest first
$stmt = $pdo->prepare('SELECT id, name, price_per_hour FROM courts ORDER BY price_per_hour');
$stmt->execute();
$courts = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1>Our courts</h1>
<div class="row g-3">
    <?php foreach ($courts as $court): ?>
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($court['name']) ?></h5>
                    <p class="card-text">Rs. <?= htmlspecialchars($court['price_per_hour']) ?> per hour</p>
                    <a class="btn btn-success" href="book.php?court_id=<?= (int) $court['id'] ?>">Book this court</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
