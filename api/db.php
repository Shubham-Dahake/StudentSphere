<?php
declare(strict_types=1);
function getDatabaseConnection(): PDO {
    $host=getenv('DB_HOST')?:''; $port=getenv('DB_PORT')?:'3306';
    $name=getenv('DB_NAME')?:'student_db'; $user=getenv('DB_USER')?:''; $pass=getenv('DB_PASS')?:'';
    if($host===''||$user===''||$pass==='') throw new RuntimeException('Database environment variables are not configured.');
    return new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",$user,$pass,[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false
    ]);
}
function sendJson(array $payload,int $status=200): never {
    http_response_code($status);header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
    echo json_encode($payload,JSON_UNESCAPED_UNICODE);exit;
}
