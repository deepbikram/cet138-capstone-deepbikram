<?php
// Adds a new court, or edits one when the URL has ?id=
require 'includes/auth.php';
require 'includes/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$court = ['name' => '', 'price_per_hour' => ''];
$errors = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT name, price_per_hour FROM courts WHERE id = ?');
    $stmt->execute([$id]);
    $court = $stmt->fetch();
    if (!$court) {
        header('Location: court_admin.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $court = [
        'name' => trim((string) filter_input(INPUT_POST, 'name')),
        'price_per_hour' => trim((string) filter_input(INPUT_POST, 'price_per_hour')),
    ];

    if ($court['name'] === '' || mb_strlen($court['name']) > 100) {
        $errors[] = 'Enter a court name (up to 100 characters).';
    }
    // The price must be a whole number from 1 to 100000
    $range = ['options' => ['min_range' => 1, 'max_range' => 100000]];
    if (filter_var($court['price_per_hour'], FILTER_VALIDATE_INT, $range) === false) {
        $errors[] = 'Price must be a whole number from 1 to 100000.';
    }

    if (!$errors) {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE courts SET name = :name, price_per_hour = :price_per_hour WHERE id = :id');
            $stmt->execute($court + ['id' => $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO courts (name, price_per_hour) VALUES (:name, :price_per_hour)');
            $stmt->execute($court);
        }
        header('Location: court_admin.php');
        exit;
    }
}

require 'includes/header.php';
?>

<h1><?= $id ? 'Edit court' : 'Add court' ?></h1>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endforeach; ?>

<form method="post" class="col-md-6">
    <label class="form-label" for="name">Name</label>
    <input class="form-control mb-3" id="name" name="name" maxlength="100" required value="<?= htmlspecialchars($court['name']) ?>">

    <label class="form-label" for="price_per_hour">Price per hour (Rs.)</label>
    <input class="form-control mb-3" type="number" id="price_per_hour" name="price_per_hour" min="1" max="100000" required value="<?= htmlspecialchars($court['price_per_hour']) ?>">

    <button class="btn btn-success" type="submit">Save</button>
    <a class="btn btn-secondary" href="court_admin.php">Cancel</a>
</form>

<?php require 'includes/footer.php'; ?>
