<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /index.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        bookRepository()->delete($id);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            echo '<p>Bu kitob buyurtmalarga bog‘langanligi sababli uni o‘chirib bo‘lmaydi.</p>';
            echo '<a href="/index.php">Orqaga</a>';
            exit;
        }
        throw $e;
    }
}

header('Location: /index.php');
exit;