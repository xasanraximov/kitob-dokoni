# Kitob do'koni (PHP 8 + OOP)

Zamonaviy PHP 8 va OOP tamoyillari asosida qurilgan kitoblar boshqaruvi veb-ilovasi.

## Texnologiyalar va arxitektura
- **PHP 8** (`declare(strict_types=1)`, `readonly` properties, `enum`, `match`)
- **Composer (PSR-4)** — `App\` namespace ostida avtomatik yuklash (`src/`)
- **Repository Pattern** — `BookRepository` interfeysi va `JsonBookRepository` (`data/books.json`)
- **Xavfsizlik va Validation** — `InvalidArgumentException` (`try/catch`) hamda `htmlspecialchars()` orqali XSS himoyasi

## Ishga tushirish
```bash
composer dump-autoload
php -S localhost:8000 -t public
