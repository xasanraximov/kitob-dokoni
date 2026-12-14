<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$books = bookRepository()->all();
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

    <table>
        <thead>
            <tr>
                <th>Nomi</th>
                <th>Muallif</th>
                <th>Janr</th>
                <th>Narxi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($books as $book): ?>
                <tr>
                    <td><?= e($book->title) ?></td>
                    <td><?= e($book->author) ?></td>
                    <td><?= e($book->genre->label()) ?></td>
                    <td><?= e($book->formatPrice()) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if ($books === []): ?>
                <tr>
                    <td colspan="4">Hozircha kitoblar yo'q</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
