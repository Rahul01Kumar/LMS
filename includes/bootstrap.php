<?php
session_start();

define('DATA_DIR', dirname(__DIR__) . '/data');
define('USERS_FILE', DATA_DIR . '/users.json');
define('BOOKS_FILE', DATA_DIR . '/books.json');
define('ISSUES_FILE', DATA_DIR . '/issues.json');
define('FINE_PER_DAY', 10);

function ensure_data_files(): void
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0777, true);
    }

    if (!file_exists(USERS_FILE)) {
        file_put_contents(USERS_FILE, json_encode([], JSON_PRETTY_PRINT));
    }

    if (!file_exists(BOOKS_FILE)) {
        $seedBooks = [
            ['id' => 1, 'title' => 'Clean Code', 'author' => 'Robert C. Martin', 'copies' => 3, 'cover' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400'],
            ['id' => 2, 'title' => 'Atomic Habits', 'author' => 'James Clear', 'copies' => 4, 'cover' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400'],
            ['id' => 3, 'title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'copies' => 2, 'cover' => 'https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400']
        ];
        file_put_contents(BOOKS_FILE, json_encode($seedBooks, JSON_PRETTY_PRINT));
    }

    if (!file_exists(ISSUES_FILE)) {
        file_put_contents(ISSUES_FILE, json_encode([], JSON_PRETTY_PRINT));
    }
}

function read_json(string $file): array
{
    $content = file_get_contents($file);
    $decoded = json_decode($content ?: '[]', true);
    return is_array($decoded) ? $decoded : [];
}

function write_json(string $file, array $data): void
{
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function find_book(int $bookId): ?array
{
    foreach (read_json(BOOKS_FILE) as $book) {
        if ((int)$book['id'] === $bookId) {
            return $book;
        }
    }
    return null;
}

function active_issue_for_user_book(string $username, int $bookId): ?array
{
    foreach (read_json(ISSUES_FILE) as $issue) {
        if ($issue['username'] === $username && (int)$issue['book_id'] === $bookId && $issue['status'] === 'issued') {
            return $issue;
        }
    }
    return null;
}

function calculate_fine(string $dueDate): int
{
    $now = new DateTimeImmutable('today');
    $due = new DateTimeImmutable($dueDate);
    if ($now <= $due) {
        return 0;
    }

    $daysLate = (int)$due->diff($now)->format('%a');
    return $daysLate * FINE_PER_DAY;
}

ensure_data_files();
