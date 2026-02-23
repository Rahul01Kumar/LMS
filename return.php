<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$issueId = (int)($_GET['issue_id'] ?? 0);
$issues = read_json(ISSUES_FILE);
$user = current_user();
$target = null;

foreach ($issues as $idx => $issue) {
    if ((int)$issue['id'] === $issueId && $issue['username'] === $user['username']) {
        $target = [$idx, $issue];
        break;
    }
}

if (!$target) {
    redirect('index.php?msg=Issue record not found.');
}

[$idx, $issue] = $target;
if ($issue['status'] !== 'issued') {
    redirect('index.php?msg=Book already returned.');
}

$fine = calculate_fine($issue['due_date']);
if ($fine > 0 && empty($_GET['paid'])) {
    redirect('pay_fine.php?issue_id=' . $issueId);
}

$issues[$idx]['status'] = 'returned';
$issues[$idx]['returned_on'] = (new DateTimeImmutable('today'))->format('Y-m-d');
if ($fine > 0) {
    $issues[$idx]['fine_paid'] = true;
}
write_json(ISSUES_FILE, $issues);

$books = read_json(BOOKS_FILE);
foreach ($books as &$book) {
    if ((int)$book['id'] === (int)$issue['book_id']) {
        $book['copies'] = (int)$book['copies'] + 1;
    }
}
unset($book);
write_json(BOOKS_FILE, $books);

redirect('index.php?msg=Book returned successfully.');
