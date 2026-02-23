<?php
require_once __DIR__ . '/includes/bootstrap.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $users = read_json(USERS_FILE);
    $foundUser = null;
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            $foundUser = $user;
            break;
        }
    }

    if (!$foundUser || !password_verify($password, $foundUser['password_hash'])) {
        $errors[] = 'Invalid username or password.';
    } else {
        $_SESSION['user'] = ['id' => $foundUser['id'], 'username' => $foundUser['username'], 'email' => $foundUser['email']];
        $next = $_GET['next'] ?? 'index.php';
        redirect($next);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<main class="container">
  <section class="card" style="max-width:500px;margin:2rem auto;">
    <h1>Login</h1>
    <?php if (!empty($_GET['msg'])): ?>
      <div class="msg success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php foreach ($errors as $error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
    <form method="post">
      <input name="username" placeholder="Username" required />
      <input name="password" type="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
    <p>Not registered? <a href="signup.php">Signup first</a></p>
  </section>
</main>
</body>
</html>
