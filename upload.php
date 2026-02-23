<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!is_logged_in()) {
    redirect('login.php?next=upload.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $copies = (int)($_POST['copies'] ?? 0);
    $cover = trim($_POST['cover'] ?? '');

    if ($title === '' || $author === '') {
        $errors[] = 'Title and author are required.';
    }
    if ($copies < 1) {
        $errors[] = 'Copies must be at least 1.';
    }
    if ($cover !== '' && !filter_var($cover, FILTER_VALIDATE_URL)) {
        $errors[] = 'Cover must be a valid URL.';
    }

    if (!$errors) {
        $books = read_json(BOOKS_FILE);
        $nextId = $books ? (max(array_column($books, 'id')) + 1) : 1;
        $books[] = [
            'id' => $nextId,
            'title' => $title,
            'author' => $author,
            'copies' => $copies,
            'cover' => $cover ?: 'https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=400',
        ];
        write_json(BOOKS_FILE, $books);
        redirect('index.php?msg=Book uploaded successfully.');
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Upload Book</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<main class="container">
  <section class="card" style="max-width:600px;margin:2rem auto;">
    <h1>Upload a Book</h1>
    <p>Add books from anywhere by sharing basic details and optional image URL.</p>
    <?php foreach ($errors as $error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endforeach; ?>
    <form method="post">
      <input name="title" placeholder="Book Title" required />
      <input name="author" placeholder="Author" required />
      <input name="copies" type="number" min="1" value="1" required />
      <input name="cover" type="url" placeholder="Cover image URL (optional)" />
      <button type="submit">Upload</button>
    </form>
    <p><a href="index.php">← Back to portal</a></p>
  </section>
</main>
</body>
</html>
