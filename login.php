<?php
// login.php
require_once __DIR__ . '/db.php';       // must define $pdo
require_once __DIR__ . '/helpers.php';  // session already started here

// If already logged in, send to homepage
if (is_logged_in()) {
    header('Location: /Cozycafe/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        flash_set('error', 'Please enter email and password.');
    } else {
        $stmt = $pdo->prepare("SELECT id, password_hash, role, name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($u && password_verify($password, $u['password_hash'])) {
            // login success
            session_regenerate_id(true);
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['user_role'] = $u['role'];
            $_SESSION['user_name'] = $u['name'];
            flash_set('success', 'Welcome back, ' . $u['name'] . '!');
            header('Location: /Cozycafe/index.php');
            exit;
        } else {
            flash_set('error', 'Invalid email or password.');
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<?php if ($m = flash_get('error')): ?><p style="color:red"><?=htmlspecialchars($m)?></p><?php endif; ?>
<?php if ($m = flash_get('success')): ?><p style="color:green"><?=htmlspecialchars($m)?></p><?php endif; ?>

<form action="/Cozycafe/login.php" method="post">
  <label>Email<br><input name="email" type="email" required></label><br>
  <label>Password<br><input name="password" type="password" required></label><br>
  <button type="submit">Sign In</button>
</form>

<p><a href="/Cozycafe/register.php">Create account</a></p>
</body>
</html>
