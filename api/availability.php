<?php
require_once __DIR__ . '/../config/auth.php';
$id = filter_input(INPUT_GET, 'book_id', FILTER_VALIDATE_INT);
if ($id) { $statement=db()->prepare('SELECT * FROM book_availability WHERE book_id=:id'); $statement->execute(['id'=>$id]); $result=$statement->fetch(); if(!$result) jsonResponse(['error'=>'Book not found.'],404); jsonResponse(['data'=>$result]); }
jsonResponse(['data'=>db()->query('SELECT * FROM book_availability ORDER BY title')->fetchAll()]);
