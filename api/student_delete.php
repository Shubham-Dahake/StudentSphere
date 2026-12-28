<?php
declare(strict_types=1);require_once __DIR__.'/db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Allow: POST');sendJson(['success'=>false,'message'=>'Method not allowed.'],405);}
try{$in=json_decode(file_get_contents('php://input'),true);$id=filter_var($in['id']??null,FILTER_VALIDATE_INT);
 if(!$id||$id<1)sendJson(['success'=>false,'message'=>'A valid student ID is required.'],422);
 $pdo=getDatabaseConnection();$st=$pdo->prepare("DELETE FROM students WHERE id=:id");$st->execute(['id'=>$id]);
 if(!$st->rowCount())sendJson(['success'=>false,'message'=>'Student record not found.'],404);
 sendJson(['success'=>true,'message'=>'Student record deleted.']);
}catch(Throwable $e){error_log('Delete API: '.$e->getMessage());sendJson(['success'=>false,'message'=>'Server or database error. Check PHP server logs.'],500);}
