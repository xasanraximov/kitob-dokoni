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
        $stmt = $this->pdo->query('SELECT id, title, author, genre, price FROM books ORDER BY id DESC');
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $books = [];
        foreach ($rows as $row) {
            $books[] = new Book(
                title: $row['title'],
                author: $row['author'],
                genre: Genre::from($row['genre']),
                price: (int) $row['price'],
                id: (int) $row['id'],
            );
        }

        return $books;
    }
    public function search(string $query = '', ?Genre $genre = null): array
    {
        $sql = 'SELECT title, id, author, genre, price FROM books';
        $conditions = [];
        $params = [];

        if ($query !== '') {
            $conditions[] = '(title LIKE :query OR author LIKE :query)';
            $params[':query'] = '%' . $query . '%';
        }

        if ($genre !== null) {
            $conditions[] = 'genre = :genre';
            $params[':genre'] = $genre->value;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY id DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $books = [];
        foreach ($rows as $row) {
            $books[] = new Book(
                title: $row['title'],
                author: $row['author'],
                genre: Genre::from($row['genre']),
                price: (int) $row['price'],
                id: (int) $row['id'],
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
    public function find(int $id): ?Book
    {
        $stmt = $this->pdo->prepare('SELECT id, title, author, genre, price FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return new Book(
            title: $row['title'],
            author: $row['author'],
            genre: Genre::from($row['genre']),
            price: (int) $row['price'],
            id: (int) $row['id'],
        );
    }

    public function update(Book $book): void
    {
        if ($book->id === null) {
            throw new \InvalidArgumentException('Yangilash uchun kitob ID si kerak');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE books SET title = :title, author = :author, genre = :genre, price = :price WHERE id = :id'
        );
        $stmt->execute([
            ':id'     => $book->id,
            ':title'  => $book->title,
            ':author' => $book->author,
            ':genre'  => $book->genre->value,
            ':price'  => $book->price,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM books WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
