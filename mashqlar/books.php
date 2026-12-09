<?php
declare(strict_types=1);
// 1. $books: 3 ta kitob (title, price)
// 2. formatPrice(int $price): string
// 3. isExpensive(int $price): bool
// 4. foreach bilan chiqarish
$books = [
    ['title'=> "O'tkan kunlar", 'price' => 45000],
    ['title'=> "Mehrobdan chayon", 'price' => 38000],
    ['title'=> "Ikki eshik orasi", 'price' => 60000],

];
// print_r($books);
// echo $books[1]['title'];
// echo $books[2]['price'];
function formatPrice(int $price): string
{
    return number_format($price, 0, '', ' ') . " so'm";
}
// echo formatPrice(60000) . "\n";
// echo formatPrice($books[0]['price']) ."\n";
function isExpensive(int $price ): bool
{
    return $price > 50000;
}
// var_dump(isExpensive(50000));
// foreach ($books as $book ) {
//     echo $book ['title'];
// }
foreach ($books as $book) {
    echo $book['title'] . " - " . formatPrice($book['price']);

    if (isExpensive($book['price'])) {
        echo " (qimmat)";
    }
    echo "\n";
}

