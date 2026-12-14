<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\BookRepository;
use App\MysqlBookRepository;

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function bookRepository(): BookRepository
{
    $pdo = new PDO(
        'mysql:host=127.0.0.1;dbname=kitob_dokoni;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    return new MysqlBookRepository($pdo);
}
