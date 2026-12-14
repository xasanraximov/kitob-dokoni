<?php

declare(strict_types=1);

namespace App;

class JsonBookRepository implements BookRepository
{
    public function __construct(
        private string $filePath,
    ) {
    }

    public function all(): array
    {
        if (!file_exists($this->filePath)) {
            return [];
        }

        $text = file_get_contents($this->filePath);
        $rows = json_decode($text, true);

        if (!is_array($rows)) {
            return [];
        }

        $books = [];
        foreach ($rows as $row) {
            $books[] = new Book(
                title: $row['title'],
                author: $row['author'],
                genre: Genre::from($row['genre']),
                price: $row['price'],
            );
        }

        return $books;
    }

    public function save(Book $book): void
    {
        $books = $this->all();
        $books[] = $book;

        $rows = [];
        foreach ($books as $item) {
            $rows[] = [
                'title' => $item->title,
                'author' => $item->author,
                'genre' => $item->genre->value,
                'price' => $item->price,
            ];
        }

        $text = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents($this->filePath, $text);
    }
}
