<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitob qo'shish</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>Kitob qo'shish</h1>

    <!-- Fayl yuborilgani uchun: POST + enctype="multipart/form-data" -->
    <!-- <form action="/books" method="POST" enctype="multipart/form-data"> -->
    <form action="save-book.php" method="POST" enctype="multipart/form-data">
        <label for="title">Kitob nomi</label>
        <input type="text" id="title" name="title" required><br><br>

        <label for="author">Muallif</label>
        <input type="text" id="author" name="author" required><br><br>

        <label for="price">Narxi (so'm)</label>
        <input type="number" id="price" name="price" min="0"><br><br>

        <label for="genre">Janr</label>
        <select id="genre" name="genre">
            <option value="fiction">Badiiy</option>
            <option value="programming">Dasturlash</option>
            <option value="history">Tarix</option>
        </select><br><br>

        <label for="year">Nashr yili</label>
        <input type="number" id="year" name="year" min="1900"><br><br>

        <label for="cover">Muqova rasmi</label>
        <input type="file" id="cover" name="cover"><br><br>

        <label for="description">Tavsif</label><br>
        <textarea id="description" name="description" rows="4"></textarea><br><br>

        <label>
            <input type="checkbox" name="in_stock" value="1" checked>
            Omborda bor
        </label>
        <br><br>

        <button type="submit" class="btn">Saqlash</button>
    </form>

    <hr>

    <!-- Qidiruv GET, chunki natijani saqlab qo'yish va ulashish mumkin bo'lishi kerak -->
    <form action="index.php" method="GET">
        <input type="search" name="q" placeholder="Kitob qidirish...">
        <button type="submit" class="btn">Qidirish</button>
    </form>

    <p><a href="index.php">Bosh sahifaga qaytish</a></p>
  
</body>
</html>
