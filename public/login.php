<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirish</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="center-page">
    <div class="card">
        <h1>Kirish</h1>

        <!-- Login POST, chunki parol URL'da ko'rinmasligi kerak -->
        <form action="/login" method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Email" required><br><br>

            <label for="password">Parol</label>
            <input type="password" id="password" name="password" placeholder="Parol" required minlength="8"><br><br>

            <button type="submit" class="btn">Kirish</button>
        </form>
        <p><a href="#">Parolni unutdingizmi?</a></p>
        <p><a href="index.php">Bosh sahifaga qaytish</a></p>
    </div>
</div>  
</body>

</html>