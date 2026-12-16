<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Book;
use App\Genre;

$genre = Genre::tryFrom($_POST['genre'] ?? '');
if ($genre === null) {
    echo "Noto'g'ri janr tanlandi. <a href=\"/add-book.php\">Orqaga</a>";
    exit;
}

try {
    $book = new Book(
        title: trim($_POST['title'] ?? ''),
        author: trim($_POST['author'] ?? ''),
        genre: $genre,
        price: (int) ($_POST['price'] ?? 0),
    );

    bookRepository()->save($book);

    header('Location: /index.php');
    exit;
} catch (InvalidArgumentException $e) {
    echo '<p>Xato: ' . e($e->getMessage()) . '</p>';
    echo '<a href="/add-book.php">Orqaga</a>';
}
