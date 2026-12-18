<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Genre;

$searchQuery = trim($_GET['q'] ?? '');
$selectedGenreValue = $_GET['genre'] ?? '';
$selectedGenre = Genre::tryFrom($selectedGenreValue);

$books = bookRepository()->search($searchQuery, $selectedGenre);
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Kitoblar</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Kitoblar (Jami: <?= count($books) ?> ta)</h1>
    <a href="/add-book.php" class="btn">+ Yangi kitob</a>

    <form method="GET" action="/index.php" style="margin: 16px 0; display: flex; gap: 8px; flex-wrap: wrap;">
        <input
            type="text"
            name="q"
            placeholder="Kitob nomi yoki muallif..."
            value="<?= e($searchQuery) ?>"
        >
        <select name="genre">
            <option value="">Barcha janrlar</option>
            <?php foreach (Genre::cases() as $genre): ?>
                <option value="<?= e($genre->value) ?>" <?= $selectedGenre === $genre ? 'selected' : '' ?>>
                    <?= e($genre->label()) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Qidirish</button>
        <?php if ($searchQuery !== '' || $selectedGenre !== null): ?>
            <a href="/index.php" class="btn">Tozalash</a>
        <?php endif; ?>
    </form>

    <table>

    <table>
        <thead>
            <tr>
                <th>Nomi</th>
                <th>Muallif</th>
                <th>Janr</th>
                <th>Narxi</th>
                <th>Amallar</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= e($book->title) ?></td>
                    <td><?= e($book->author) ?></td>
                    <td><?= e($book->genre->label()) ?></td>
                    <td><?= e($book->formatPrice()) ?></td>
                    <td style="display: flex; gap: 6px;">
                        <a href="/edit-book.php?id=<?= e((string) $book->id) ?>" class="btn">Tahrirlash</a>
                        <form method="POST" action="/delete-book.php" onsubmit="return confirm('Rostdan ham o‘chirmoqchimisiz?');" style="margin: 0;">
                            <input type="hidden" name="id" value="<?= e((string) $book->id) ?>">
                            <button type="submit" class="btn" style="background: #dc2626;">O‘chirish</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if ($books === []): ?>
                <tr>
                    <td colspan="5">Hozircha kitoblar yo'q</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
