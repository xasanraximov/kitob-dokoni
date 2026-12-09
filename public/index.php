<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitob do'koni</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        h1 {
            color: red;
        }
    </style>
</head>

<body>

    <header class="topbar">
        <h1>Kitob do'koni</h1>
        <nav class="menu">
            <ul>
                <li><a href="index.php">Bosh sahifa</a></li>
                <li><a href="add-book.php">Kitob qo'shish</a></li>
                <li><a href="login.php">Kirish</a></li>
            </ul>
        </nav>
    </header>
<!-- <div class="layout">
    <aside class="sidebar">
        <a href="index/html"> kitoblar</a>
        <a href="add-book.php">kitob qo'shish</a>
    </aside>
    <main class="content">
        <section>
            ... pragraflar, rasm, ro'yhat ...
        </section>
    </main>
</div> -->

    <main>
        <section>
            <p>Kitob do'konimizga xush kelibsiz! Bizda badiiy adabiyot, ilmiy-ommabop
                kitoblar, darsliklar va bolalar uchun qiziqarli asarlar jamlangan.
                Har bir kitob sifatli nashrda va qulay narxlarda taqdim etiladi.
            </p>
            <p style="color:blueviolet">
                Maqsadimiz kitobxonlikni targ'ib qilish va har bir inson o'ziga mos
                kitobni osongina topishiga yordam berishdir. Yangi kelgan kitoblarimiz
                bilan muntazam tanishib boring va sevimli asaringizni tanlang.
            </p>

            <img src="images.jpg" alt="Kitoblar muqovasi" width="250">

            <h3>Eng ko'p sotilgan 3 ta kitob</h3>
            <ol>
                <li>O'tkan kunlar</li>
                <li>Sariq devni minib</li>
                <li>Oltin tarvuz</li>
            </ol>
        </section>

        <section>
            <h2>Kitoblar ro'yxati</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nomi</th>
                        <th>Muallif</th>
                        <th>Janr</th>
                        <th>Narxi</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>O'tkan kunlar</td>
                        <td>Abdulla Qodiriy</td>
                        <td><span class="badge">Badiiy</span></td>
                        <td>45 000 so'm</td>
                        <td>
                            <a href="/books/1/edit">Tahrirlash</a>
                            <form action="/books/1/delete" method="POST">
                                <button type="submit" class="btn btn-danger">O'chirish</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Mehrobdan chayon</td>
                        <td>Abdulla Qodiriy</td>
                        <td><span class="badge">Ommabop</span></td>
                        <td>38 000 so'm</td>
                        <td>
                            <a href="/books/2/edit">Tahrirlash</a>
                            <form action="/books/2/delete" method="POST">
                                <button type="submit" class="btn btn-danger">O'chirish</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Ikki eshik orasi</td>
                        <td>O'tkir Hoshimov</td>
                        <td><span class="badge">Ilmiy</span></td>
                        <td>40 000 so'm</td>
                        <td>
                            <a href="/books/3/edit">Tahrirlash</a>
                            <form action="/books/3/delete" method="POST">
                                <button type="submit" class="btn btn-danger">O'chirish</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Yulduzli tunlar</td>
                        <td>Pirimqul Qodirov</td>
                        <td><span class="badge">Tarixiy</span></td>
                        <td>35 000 so'm</td>
                        <td>
                            <a href="/books/4/edit">Tahrirlash</a>
                            <form action="/books/4/delete" method="POST">
                                <button type="submit" class="btn btn-danger">O'chirish</button>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>Kecha va kunduz</td>
                        <td>Abdulhamid Cho'lpon</td>
                        <td><span class="badge">Badiiy</span></td>
                        <td>30 000 so'm</td>
                        <td>
                            <a href="/books/5/edit">Tahrirlash</a>
                            <form action="/books/5/delete" method="POST">
                                <button type="submit" class="btn btn-danger">O'chirish</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6">Jami: 5 ta kitob</td>
                    </tr>
                </tfoot>
            </table>

            <!-- Pagination (sahifalash): ?page=2 - bu query string -->
            <p>
                <a href="/books?page=1">1</a>
                <a href="/books?page=2">2</a>
                <a href="/books?page=3">3</a>
                bu joyga ozgartirish kiritildi git hubdan endi pull qilamiz
            </p>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Kitob do'koni</p>
        <p>&copy Bekzod</p>
    </footer>

</body>

</html>
