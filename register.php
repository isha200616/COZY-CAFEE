<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php'; // helpers starts session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        flash_set('error', 'Please fill all fields.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash_set('error', 'Invalid email.');
    } elseif ($password !== $confirm) {
        flash_set('error', 'Passwords do not match.');
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            flash_set('error', 'Email already registered.');
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);

            // Auto-login: set session
            $newId = $pdo->lastInsertId();
            $_SESSION['user_id'] = (int)$newId;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'customer';
            $_SESSION['logged_in'] = true;

            flash_set('success', 'Welcome! You are logged in.');

            header('Location: /Cozycafe/index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Register</title></head>
<body>
<?php if ($m = flash_get('error')): ?><p style="color:red"><?=htmlspecialchars($m)?></p><?php endif; ?>
<?php if ($m = flash_get('success')): ?><p style="color:green"><?=htmlspecialchars($m)?></p><?php endif; ?>

<form action="/Cozycafe/register.php" method="post">
  <input name="name" placeholder="Full Name" required><br>
  <input name="email" placeholder="Email" type="email" required><br>
  <input name="password" placeholder="Password" type="password" required><br>
  <input name="confirm_password" placeholder="Confirm Password" type="password" required><br>
  <button type="submit">Register</button>
</form>
</body>
</html>
