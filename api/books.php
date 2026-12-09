<?php
require_once __DIR__ . '/../config/auth.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); $sql='SELECT b.*,a.total_copies,a.available_copies,a.borrowed_copies,a.reserved_copies,a.unavailable_copies FROM books b JOIN book_availability a ON a.book_id=b.id';
if($id){$statement=db()->prepare($sql.' WHERE b.id=:id');$statement->execute(['id'=>$id]);$book=$statement->fetch();if(!$book)jsonResponse(['error'=>'Book not found.'],404);jsonResponse(['data'=>$book]);}
$query=trim((string)($_GET['q']??''));$statement=db()->prepare($sql.' WHERE (:query="" OR b.title LIKE :like_title OR b.author LIKE :like_author) ORDER BY b.title');$statement->execute(['query'=>$query,'like_title'=>'%'.$query.'%','like_author'=>'%'.$query.'%']);jsonResponse(['data'=>$statement->fetchAll()]);
