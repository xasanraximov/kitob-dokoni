<?php

declare(strict_types=1);

$pdo = new PDO(
    'mysql:host=127.0.0.1;dbname=kitob_dokoni;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]
);

$count = $pdo->query('SELECT COUNT(*) FROM books')->fetchColumn();

echo "Bazada jami kitoblar soni: {$count}\n";