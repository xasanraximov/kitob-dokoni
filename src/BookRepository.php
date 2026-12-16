<?php

declare(strict_types=1);

namespace App;

interface BookRepository
{
    public function all(): array;
    public function search(string $query = '', ?Genre $genre = null): array;
    public function save(Book $book): void;
}
