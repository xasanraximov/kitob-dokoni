<?php

declare(strict_types=1);

// 1. Interface (shartnoma)
interface Notifier
{
    public function send(string $recipient, string $message): void;
}

// 2. Email va SMS class'lari
class EmailNotifier implements Notifier
{
    public function send(string $recipient, string $message): void
    {
        echo "[EMAIL -> {$recipient}]: {$message}\n";
    }
}

class SmsNotifier implements Notifier
{
    public function send(string $recipient, string $message): void
    {
        echo "[SMS -> {$recipient}]: {$message}\n";
    }
}

// 3. TelegramNotifier (2-band)
class TelegramNotifier implements Notifier
{
    public function send(string $recipient, string $message): void
    {
        echo "[TELEGRAM -> {$recipient}]: {$message}\n";
    }
}

// 4. OrderService — faqat Notifier interface'iga bog'langan
class OrderService
{
    public function __construct(
        private Notifier $notifier
    ) {}

    public function placeOrder(string $user, string $bookTitle): void
    {
        echo "Buyurtma qabul qilindi: {$bookTitle}\n";
        $this->notifier->send($user, "Sizning '{$bookTitle}' buyurtmangiz tasdiqlandi!");
    }
}

// 1-band: Email va SMS orqali buyurtma berish
$emailOrder = new OrderService(new EmailNotifier());
$emailOrder->placeOrder('bekzod@mail.uz', "O'tkan kunlar");

echo "---\n";

$smsOrder = new OrderService(new SmsNotifier());
$smsOrder->placeOrder('+998901234567', 'Mehrobdan chayon');

echo "---\n";

// 2-band: OrderService o'zgarmasdan TelegramNotifier bilan ishlashi
$tgOrder = new OrderService(new TelegramNotifier());
$tgOrder->placeOrder('@bekzod_dev', 'Ikki eshik orasi');