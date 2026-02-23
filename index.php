<?php
require_once __DIR__ . '/includes/bootstrap.php';

$books = read_json(BOOKS_FILE);
$issues = read_json(ISSUES_FILE);
$user = current_user();

$myIssues = [];
if ($user) {
    foreach ($issues as $issue) {
        if ($issue['username'] === $user['username']) {
            $myIssues[] = $issue;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Online Library Portal</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<header>
  <nav class="container">
    <div>
      <strong>📚 Online Library Portal</strong>
      <a href="index.php">Home</a>
      <a href="upload.php">Upload Book</a>
    </div>
    <div>
      <?php if ($user): ?>
        <span>Welcome, <?= htmlspecialchars($user['username']) ?></span>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="signup.php">Signup</a>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>
  </nav>
</header>

<main class="container">
  <?php if (!empty($_GET['msg'])): ?>
    <div class="msg success"><?= htmlspecialchars($_GET['msg']) ?></div>
  <?php endif; ?>

  <section class="card" style="margin-bottom:1rem;">
    <h2>Available Books</h2>
    <p>Browse books, issue for <strong>1 week</strong>, and return on time to avoid ₹10/day late fine.</p>
  </section>

  <section class="grid">
    <?php foreach ($books as $book): ?>
      <article class="card book">
        <img src="<?= htmlspecialchars($book['cover']) ?>" alt="<?= htmlspecialchars($book['title']) ?> cover" />
        <h3><?= htmlspecialchars($book['title']) ?></h3>
        <p>By <?= htmlspecialchars($book['author']) ?></p>
        <span class="badge">Available copies: <?= (int)$book['copies'] ?></span>
        <div style="margin-top:0.8rem;">
          <?php if (!$user): ?>
            <a class="btn" href="login.php?next=issue.php%3Fbook_id%3D<?= (int)$book['id'] ?>">Issue Book (Login Required)</a>
          <?php else: ?>
            <a class="btn success" href="issue.php?book_id=<?= (int)$book['id'] ?>">Issue Book</a>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>
  </section>

  <?php if ($user): ?>
    <section class="card" style="margin-top:1rem;">
      <h2>My Issued Books</h2>
      <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Book</th>
            <th>Issue Date</th>
            <th>Due Date</th>
            <th>Status</th>
            <th>Fine</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$myIssues): ?>
            <tr><td colspan="6">No issue history yet.</td></tr>
          <?php endif; ?>
          <?php foreach ($myIssues as $issue): $book = find_book((int)$issue['book_id']); ?>
            <tr>
              <td><?= htmlspecialchars($book['title'] ?? 'Unknown') ?></td>
              <td><?= htmlspecialchars($issue['issue_date']) ?></td>
              <td><?= htmlspecialchars($issue['due_date']) ?></td>
              <td><?= htmlspecialchars($issue['status']) ?></td>
              <td>₹<?= calculate_fine($issue['due_date']) ?></td>
              <td>
                <?php if ($issue['status'] === 'issued'): ?>
                  <a class="btn secondary" href="return.php?issue_id=<?= (int)$issue['id'] ?>">Return</a>
                <?php else: ?>
                  Returned on <?= htmlspecialchars($issue['returned_on'] ?? '-') ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
