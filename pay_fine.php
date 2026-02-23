<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$issueId = (int)($_GET['issue_id'] ?? 0);
$issues = read_json(ISSUES_FILE);
$user = current_user();
$currentIssue = null;

foreach ($issues as $issue) {
    if ((int)$issue['id'] === $issueId && $issue['username'] === $user['username']) {
        $currentIssue = $issue;
        break;
    }
}

if (!$currentIssue) {
    redirect('index.php?msg=Issue record missing.');
}

$fine = calculate_fine($currentIssue['due_date']);
if ($fine <= 0) {
    redirect('return.php?issue_id=' . $issueId);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    redirect('return.php?issue_id=' . $issueId . '&paid=1');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pay Fine</title>
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<main class="container">
  <section class="card" style="max-width:560px;margin:2rem auto;">
    <h1>Late Return Fine</h1>
    <p>You are late. Fine is <strong>₹<?= $fine ?></strong> (₹10/day).</p>
    <p>Demo payment option only: no real transaction is processed.</p>
    <form method="post">
      <button type="submit" class="btn success">Pay Now (Mock Payment)</button>
      <a class="btn secondary" href="index.php">Cancel</a>
    </form>
  </section>
</main>
</body>
</html>
