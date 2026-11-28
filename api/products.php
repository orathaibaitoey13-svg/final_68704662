<?php
require __DIR__.'/db.php';
$st=$pdo->query('SELECT product_id,product_name,description,price,image,stock,created_at FROM products ORDER BY product_id ASC');
respond(['success'=>true,'data'=>$st->fetchAll()]);
