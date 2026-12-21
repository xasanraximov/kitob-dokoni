# Kitob do'koni (PHP 8 + OOP + MySQL)

Zamonaviy PHP 8, OOP tamoyillari va PDO (MySQL) asosida qurilgan kitoblar boshqaruvi veb-ilovasi.

## Texnologiyalar va arxitektura
- **PHP 8** (`declare(strict_types=1)`, `readonly` properties, `enum`, `match`)
- **Composer (PSR-4)** — `App\` namespace ostida avtomatik yuklash (`src/`)
- **Repository Pattern** — `BookRepository` interfeysi (`JsonBookRepository` va `MysqlBookRepository`)
- **Ma'lumotlar bazasi** — MySQL 8 + PDO (`Prepared Statements` orqali SQL injection himoyasi)
- **Xavfsizlik va Validation** — `InvalidArgumentException` (`try/catch`) hamda `htmlspecialchars()` orqali XSS himoyasi

## O'rnatish
1. Repository'ni klon qiling va bog'liqliklarni o'rnating:
   ```bash
   composer dump-autoload
