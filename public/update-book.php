<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Book;
use App\Genre;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$genre = Genre::tryFrom($_POST['genre'] ?? '');

if ($id <= 0 || $genre === null) {
    echo 'Noto‘g‘ri ma’lumot yuborildi. <a href="/index.php">Orqaga</a>';
    exit;
}

try {
    $book = new Book(
        title: trim($_POST['title'] ?? ''),
        author: trim($_POST['author'] ?? ''),
        genre: $genre,
        price: (int) ($_POST['price'] ?? 0),
        id: $id,
    );

    bookRepository()->update($book);

    header('Location: /index.php');
    exit;
} catch (InvalidArgumentException $e) {
    echo '<p>Xato: ' . e($e->getMessage()) . '</p>';
    echo '<a href="/edit-book.php?id=' . $id . '">Orqaga</a>';
}