<?php
require_once __DIR__ . '/includes/bootstrap.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '') {
        $errors[] = 'Username is required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, '@') === false) {
        $errors[] = 'Valid email with @ is required.';
    }
    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        $errors[] = 'Password must be at least 8 characters and alphanumeric combination.';
    }

    $users = read_json(USERS_FILE);
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            $errors[] = 'Username already exists.';
        }
        if ($user['email'] === $email) {
            $errors[] = 'Email already exists.';
        }
    }

    if (!$errors) {
        $users[] = [
            'id' => count($users) + 1,
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ];
        write_json(USERS_FILE, $users);
        redirect('login.php?msg=Signup successful, please login.');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<main class="container">
  <section class="card" style="max-width:500px;margin:2rem auto;">
    <h1>Create account</h1>
    <?php foreach ($errors as $error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
    <form method="post">
      <input name="username" placeholder="Username" required />
      <input name="email" type="email" placeholder="Email ID" required />
      <input name="password" type="password" placeholder="Password (8+ alphanumeric)" required />
      <button type="submit">Signup</button>
    </form>
    <p>Already registered? <a href="login.php">Login</a></p>
  </section>
</main>
</body>
</html>
