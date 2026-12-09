<?php

declare(strict_types=1);
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
$title  = trim($_POST['title'] ?? '');
$author = trim($_POST['author'] ?? '');
$price  = (int) ($_POST['price'] ?? 0);
// echo '<pre>';
// var_dump($title, $author, $price);
$errors = [];

if ($title === '') {
    $errors[] = 'Kitob nomini kiriting';
}

if ($author === '') {
    // muallif uchun xabarni o'zingiz yozing
    $errors[] = 'Muallifni kiriting';
}

if ($price <= 0) {
    $errors[] = "Narx 0 dan katta bo'lishi kerak";
}

if ($errors !== []) {
    foreach ($errors as $error) {
        echo '<p>' . $error . '</p>';
    }
    exit;
}

// echo 'Kitob saqlandi!';
// echo "Kitob saqlandi: $title";
echo 'Kitob saqlandi: ' . e($title);