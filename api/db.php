<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$host='127.0.0.1'; $dbname='final_db'; $user='root'; $pass='';
try {
  $pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$user,$pass,[
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false
  ]);
} catch(PDOException $e) {
  http_response_code(500); echo json_encode(['success'=>false,'message'=>'เชื่อมต่อฐานข้อมูลไม่ได้ กรุณาตรวจสอบ api/db.php']); exit;
}
function json_input(): array { $v=json_decode(file_get_contents('php://input'),true); return is_array($v)?$v:[]; }
function respond(array $data,int $status=200): never { http_response_code($status); echo json_encode($data,JSON_UNESCAPED_UNICODE); exit; }
function require_login(): void { if(empty($_SESSION['emp_id'])) respond(['success'=>false,'message'=>'กรุณาเข้าสู่ระบบก่อน'],401); }
