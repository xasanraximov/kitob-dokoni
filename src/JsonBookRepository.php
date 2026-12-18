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
    public function search(string $query = '', ?Genre $genre = null): array
    {
        return array_values(array_filter(
            $this->all(),
            function (Book $book) use ($query, $genre): bool {
                $matchesQuery = $query === ''
                    || stripos($book->title, $query) !== false
                    || stripos($book->author, $query) !== false;

                $matchesGenre = $genre === null || $book->genre === $genre;

                return $matchesQuery && $matchesGenre;
            }
        ));
    }
    public function find(int $id): ?Book
    {
        $books = $this->all();
        return $books[$id] ?? null;
    }

    public function update(Book $book): void
    {
        if ($book->id === null) {
            return;
        }

        $books = $this->all();
        if (isset($books[$book->id])) {
            $books[$book->id] = $book;
            $this->writeAll($books);
        }
    }

    public function delete(int $id): void
    {
        $books = $this->all();
        unset($books[$id]);
        $this->writeAll(array_values($books));
    }

    /** @param Book[] $books */
    private function writeAll(array $books): void
    {
        $rows = [];
        foreach ($books as $item) {
            $rows[] = [
                'title'  => $item->title,
                'author' => $item->author,
                'genre'  => $item->genre->value,
                'price'  => $item->price,
            ];
        }

        file_put_contents(
            $this->filePath,
            json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
