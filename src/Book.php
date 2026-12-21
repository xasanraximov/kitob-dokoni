<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class Book
{
    public function __construct(
        public readonly string $title,
        public readonly string $author,
        public readonly Genre $genre,
        public readonly int $price,
        public readonly ?int $id = null,
    ) {
        if (trim($title) === '') {
            throw new InvalidArgumentException('Kitob nomini kiriting');
        }
        if ($price <= 0) {
            throw new InvalidArgumentException("Narx 0 dan katta bo'lishi kerak");
        }
    }

    public function formatPrice(): string
    {
        return number_format($this->price, 0, '', ' ') . " so'm";
    }
}
