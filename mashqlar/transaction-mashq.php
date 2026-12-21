<?php
declare(strict_types=1);

$pdo = new pdo('mysql:host=127.0.0.1;dbname=kitob_dokoni;charset=utf8mb4',
'root',
'',
[
    pdo::ATTR_ERRMODE => pdo::ERRMODE_EXCEPTION,
]
);

$beforecount = (int) $pdo->query('select count(*) from orders')->fetchColumn();
echo "tranzaksiyadan oldin orders soni: {$beforecount}\n";

try {
    $pdo->begintransaction();

    $stmt = $pdo->prepare(
        'insert into orders (customer_id, book_id, quantity) values (:customer_id, :book_id, :quantity) '
    );

    $stmt->execute([
        ':customer_id' => 4,
        ':book_id' => 9999,
        ':quantity' =>1,
    ]);
        $pdo->commit();
        echo "buyurtmalar muvoffaqiyatli saqlandi!\n";
        }catch (throwable $e) {
$pdo->rollback();
echo "xato yuz berdi, rollback qilindi!\n";
echo "sababi: " . $e->getmessage() . "\n";
        }   
        $aftercount = (int) $pdo->query('select count(*) from orders')->fetchcolumn();
        echo "tranzaksiyadan keyin orders soni: {$aftercount}\n";
   
