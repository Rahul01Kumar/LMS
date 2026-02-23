<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!is_logged_in()) {
    redirect('login.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? 'index.php'));
}

$bookId = (int)($_GET['book_id'] ?? 0);
$book = find_book($bookId);
if (!$book) {
    redirect('index.php?msg=Book not found.');
}
if ((int)$book['copies'] < 1) {
    redirect('index.php?msg=No copies currently available.');
}

$user = current_user();
if (active_issue_for_user_book($user['username'], $bookId)) {
    redirect('index.php?msg=You already issued this book.');
}

$books = read_json(BOOKS_FILE);
foreach ($books as &$b) {
    if ((int)$b['id'] === $bookId) {
        $b['copies'] = (int)$b['copies'] - 1;
    }
}
unset($b);
write_json(BOOKS_FILE, $books);

$issues = read_json(ISSUES_FILE);
$nextId = $issues ? (max(array_column($issues, 'id')) + 1) : 1;
$issueDate = new DateTimeImmutable('today');
$dueDate = $issueDate->modify('+7 days');
$issues[] = [
    'id' => $nextId,
    'username' => $user['username'],
    'book_id' => $bookId,
    'issue_date' => $issueDate->format('Y-m-d'),
    'due_date' => $dueDate->format('Y-m-d'),
    'status' => 'issued',
    'returned_on' => null,
    'fine_paid' => false,
];
write_json(ISSUES_FILE, $issues);

redirect('index.php?msg=Book issued for 1 week. Due date: ' . $dueDate->format('Y-m-d'));
