<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\BookRepository;
use App\JsonBookRepository;

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function bookRepository(): BookRepository
{
    return new JsonBookRepository(__DIR__ . '/../data/books.json');
}
