<?php

declare(strict_types=1);

namespace App;

interface BookRepository
{
    public function all(): array;

    public function save(Book $book): void;
}
