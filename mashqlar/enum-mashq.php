<?php

declare(strict_types=1);


enum Genre: string
{
    case Fiction = 'fiction';
    case Science = 'science';
    case History = 'history';

    public function label(): string
    {
        return match ($this) {
            self::Fiction => 'Badiiy adabiyot',
            self::Science => 'Ilmiy-ommabop',
            self::History => 'Tarixiy',
        };
    }
}


class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        public readonly int $price,
        public readonly Genre $genre,
    ) {
    }
}

enum OrderStatus: string
{
    case New = 'new';
    case Paid = 'paid';
    case Delivered = 'delivered';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Yangi',
            self::Paid => "To'langan",
            self::Delivered => 'Yetkazildi',
        };
    }
}


foreach (Genre::cases() as $g) {
    echo $g->name . ' (' . $g->value . ') → ' . $g->label() . "\n";
}

echo "---\n";


$book = new Book("O'tkan kunlar", 'Abdulla Qodiriy', 45000, Genre::Fiction);
echo $book->title . ' — Janri: ' . $book->genre->label() . "\n";

echo "---\n";


var_dump(Genre::tryFrom('xyz'));

echo "---\n";


$status = OrderStatus::Paid;
echo 'Buyurtma holati: ' . $status->label() . "\n";