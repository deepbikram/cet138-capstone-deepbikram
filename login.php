<?php
session_start();
require 'includes/db.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) filter_input(INPUT_POST, 'username'));
    $password = (string) filter_input(INPUT_POST, 'password');

    $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = ?');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // password_verify compares the typed password with the stored hash
    if ($admin && password_verify($password, $admin['password_hash'])) {
        session_regenerate_id(true); // New session ID after login, for safety
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: admin.php');
        exit;
    }
    // Same message for both mistakes, so nobody learns which usernames exist
    $error = 'Wrong username or password.';
}

require 'includes/header.php';
?>

<h1>Admin login</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="col-md-4">
    <label class="form-label" for="username">Username</label>
    <input class="form-control mb-3" id="username" name="username" required value="<?= htmlspecialchars($username) ?>">

    <label class="form-label" for="password">Password</label>
    <input class="form-control mb-3" type="password" id="password" name="password" required>

    <button class="btn btn-success" type="submit">Log in</button>
</form>

<?php require 'includes/footer.php'; ?>
