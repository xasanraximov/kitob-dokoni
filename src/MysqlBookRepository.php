<?php

declare(strict_types=1);

namespace App;

use PDO;

class MysqlBookRepository implements BookRepository
{
    public function __construct(
        private PDO $pdo,
    ) {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT title, author, genre, price FROM books ORDER BY id DESC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $books = [];
        foreach ($rows as $row) {
            $books[] = new Book(
                title: $row['title'],
                author: $row['author'],
                genre: Genre::from($row['genre']),
                price: (int) $row['price'],
            );
        }

        return $books;
    }

    public function save(Book $book): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (title, author, genre, price) VALUES (:title, :author, :genre, :price)'
        );

        $stmt->execute([
            ':title' => $book->title,
            ':author' => $book->author,
            ':genre' => $book->genre->value,
            ':price' => $book->price,
        ]);
    }
}
