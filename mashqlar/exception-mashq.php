<?php

declare(strict_types=1);

enum Genre: string
{
    case Fiction = 'fiction';
    case Programming = 'programming';
    case History = 'history';
}

class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        public readonly Genre $genre,
        public readonly int $price,
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Kitob nomini kiriting');
        }
        if ($price <= 0) {
            throw new InvalidArgumentException("Narx 0 dan katta bo'lishi kerak");
        }
    }
}

// 1-band: Manfiy narxli kitob yaratishni try/catch ichiga olish
try {
    $kitob1 = new Book("O'tkan kunlar", 'Abdulla Qodiriy', Genre::Fiction, -5000);
    echo 'Kitob yaratildi: ' . $kitob1->title . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo 'Xato (manfiy narx): ' . $e->getMessage() . PHP_EOL;
}

// 2-band: Bo'sh nomli kitob uchun throw va catch tekshiruvi
try {
    $kitob2 = new Book('   ', 'Abdulla Qodiriy', Genre::Fiction, 45000);
    echo 'Kitob yaratildi: ' . $kitob2->title . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Xato (bo'sh nom): " . $e->getMessage() . PHP_EOL;
}

echo "---\n";

// 3-band: try/catch siz xatoni ushlamasdan ishga tushirish
$xatoKitob = new Book("O'tkan kunlar", 'Abdulla Qodiriy', Genre::Fiction, -1000);