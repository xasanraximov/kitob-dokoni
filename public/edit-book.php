<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Genre;

$id = (int) ($_GET['id'] ?? 0);
$book = bookRepository()->find($id);

if ($book === null) {
    echo '<p>Kitob topilmadi.</p><a href="/index.php">Orqaga</a>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Kitobni tahrirlash</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Kitobni tahrirlash</h1>

    <form action="/update-book.php" method="POST">
        <input type="hidden" name="id" value="<?= e((string) $book->id) ?>">

        <label for="title">Kitob nomi</label>
        <input type="text" id="title" name="title" value="<?= e($book->title) ?>">

        <label for="author">Muallif</label>
        <input type="text" id="author" name="author" value="<?= e($book->author) ?>">

        <label for="genre">Janr</label>
        <select id="genre" name="genre">
            <?php foreach (Genre::cases() as $genre): ?>
                <option value="<?= e($genre->value) ?>" <?= $book->genre === $genre ? 'selected' : '' ?>>
                    <?= e($genre->label()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="price">Narxi (so'm)</label>
        <input type="number" id="price" name="price" value="<?= e((string) $book->price) ?>">

        <button type="submit" class="btn">Saqlash</button>
        <a href="/index.php" class="btn">Bekor qilish</a>
    </form>
</body>
</html>