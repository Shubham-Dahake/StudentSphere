<?php
declare(strict_types=1); require_once __DIR__.'/db.php';
try {
 $pdo=getDatabaseConnection();
 if($_SERVER['REQUEST_METHOD']==='GET'){
  $q=trim((string)($_GET['search']??''));$sql="SELECT id,full_name,email,phone,course,DATE(created_at) created_date FROM students";$params=[];
  if($q!==''){$sql.=" WHERE full_name LIKE :q OR email LIKE :q OR phone LIKE :q OR course LIKE :q";$params['q']='%'.$q.'%';}
  $sql.=" ORDER BY created_at DESC,id DESC";$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
  sendJson(['success'=>true,'data'=>$rows,'total'=>(int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn()]);
 }
 if($_SERVER['REQUEST_METHOD']==='POST'){
  $in=json_decode(file_get_contents('php://input'),true);if(!is_array($in))sendJson(['success'=>false,'message'=>'Invalid JSON request.'],400);
  $v=[];foreach(['full_name','email','phone','dob','gender','course','address'] as $k)$v[$k]=trim((string)($in[$k]??''));
  foreach(['full_name','email','phone','dob','gender','course'] as $k)if($v[$k]==='')sendJson(['success'=>false,'message'=>'Please complete all required fields.'],422);
  if(!filter_var($v['email'],FILTER_VALIDATE_EMAIL))sendJson(['success'=>false,'message'=>'Enter a valid email address.'],422);
  if(!in_array($v['gender'],['Male','Female','Other','Prefer not to say'],true))sendJson(['success'=>false,'message'=>'Select a valid gender option.'],422);
  $date=DateTime::createFromFormat('Y-m-d',$v['dob']);if(!$date||$date->format('Y-m-d')!==$v['dob']||$v['dob']>date('Y-m-d'))sendJson(['success'=>false,'message'=>'Enter a valid date of birth.'],422);
  $st=$pdo->prepare("INSERT INTO students(full_name,email,phone,dob,gender,course,address) VALUES(:full_name,:email,:phone,:dob,:gender,:course,:address)");
  $st->execute(['full_name'=>$v['full_name'],'email'=>$v['email'],'phone'=>$v['phone'],'dob'=>$v['dob'],'gender'=>$v['gender'],'course'=>$v['course'],'address'=>$v['address']?:null]);
  sendJson(['success'=>true,'message'=>'Student registered successfully.','id'=>(int)$pdo->lastInsertId()],201);
 }
 header('Allow: GET, POST');sendJson(['success'=>false,'message'=>'Method not allowed.'],405);
} catch(Throwable $e){error_log('Students API: '.$e->getMessage());sendJson(['success'=>false,'message'=>'Server or database error. Check PHP server logs.'],500);}
