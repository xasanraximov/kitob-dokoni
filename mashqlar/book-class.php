<?php
declare(strict_types=1);

class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        private int $price,
    ) {
        $this->setPrice($price);
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function setPrice(int $price): void
    {
        if ($price <= 0) {
            throw new InvalidArgumentException("Narx 0 dan katta bo'lishi kerak");
        }
        $this->price = $price;
    }

    public function formatPrice(): string
    {
        return number_format($this->price, 0, '', ' ') . " so'm";
    }

    public function isExpensive(): bool
    {
        return $this->price > 50000;
    }
}

// ---- Sinov kodi ----
$book1 = new Book("O'tkan kunlar", 'Abdulla Qodiriy', 45000);
$book2 = new Book('Mehrobdan chayon', 'Abdulla Qodiriy', 38000);
$book3 = new Book('Ikki eshik orasi', "O'tkir Hoshimov", 60000);

$books = [$book1, $book2, $book3];

foreach ($books as $book) {
    echo $book->title . ' - ' . $book->formatPrice();

    if ($book->isExpensive()) {
        echo ' (qimmat)';
    }

    echo "\n";
}
// 1. Manfiy narx bilan yaratish
try {
    $bad = new Book('Test', 'Muallif', -5000);
} catch (InvalidArgumentException $e) {
    echo 'Xato: ' . $e->getMessage() . "\n";
}

// 2. readonly ni o'zgartirish (bu xato try/catch siz chiqadi)
// $book1->title = 'Boshqa nom';
class BankAccount
{
    private int $balance = 0;
    public function deposit(int $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Kiritilayotgan summa musbat bo'lishi kerak!") ;  
        }
        $this->balance += $amount;
    }
    public function withdraw(int $amount): void
    {
        if ($amount <=0) {
            throw new InvalidArgumentException("Yechilayotgan summa musbat bo'lishi kerak");
        }
        if ($amount > $this ->balance) {
            throw new RuntimeException("Balansda mablag' yetarli emas!;");
        }
        $this->balance -= $amount;
    }
    public function getBalance(): int
    {
        return $this->balance;
    }
}

$account = new BankAccount();
$account->deposit(100000);
$account->withdraw(40000);
echo "Joriy balans: " . $account->getBalance() . " so'm\n";