<?php require __DIR__ . '/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <title>Kitob qo'shish</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <h1>Yangi kitob</h1>

    <form action="/save-book.php" method="POST">
        <label for="title">Kitob nomi</label>
        <input type="text" id="title" name="title">

        <label for="author">Muallif</label>
        <input type="text" id="author" name="author">

        <label for="genre">Janr</label>
        <select id="genre" name="genre">
            <?php foreach (App\Genre::cases() as $genre): ?>
                <option value="<?= e($genre->value) ?>"><?= e($genre->label()) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="price">Narxi (so'm)</label>
        <input type="number" id="price" name="price">

        <button type="submit" class="btn">Saqlash</button>
    </form>
</body>
</html>
