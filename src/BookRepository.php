<?php

declare(strict_types=1);

namespace App;

interface BookRepository
{
    public function all(): array;
    public function search(string $query = '', ?Genre $genre = null): array;
    public function save(Book $book): void;
    public function find(int $id): ?Book;
    public function update(Book $book): void;
    public function delete(int $id): void;
}
