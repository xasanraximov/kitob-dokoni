<?php
declare(strict_types=1);

abstract class User
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
    ) {
    }

    public function greet(): string
    {
        return "Salom, {$this->name}!";
    }

    abstract public function getRole(): string;
}

class Admin extends User
{
    public function getRole(): string
    {
        return 'admin';
    }

    public function deleteBook(int $bookId): void
    {
        echo "Kitob #$bookId o'chirildi\n";
    }
}

class Customer extends User
{
    public function greet(): string
    {
        return "Salom, {$this->name}! Bugun yangi kitoblar bor.";
    }
    public function getRole(): string
    {
        return 'customer';
    }
}

// ---- Sinov kodi ----
$admin = new Admin('Xasan', 'xasan@kitob.uz');
$customer = new Customer('Bekzod', 'bekzod@mail.uz');

echo $admin->greet() . ' (' . $admin->getRole() . ")\n";
echo $customer->greet() . ' (' . $customer->getRole() . ")\n";
$admin->deleteBook(5);  