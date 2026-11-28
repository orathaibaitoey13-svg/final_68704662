<?php
require __DIR__.'/db.php';
$action=$_GET['action']??'';
if($action==='check') respond(['success'=>true,'loggedIn'=>!empty($_SESSION['emp_id']),'user'=>$_SESSION['username']??null]);
if($action==='login' && $_SERVER['REQUEST_METHOD']==='POST'){
  $in=json_input(); $username=trim($in['username']??''); $password=(string)($in['password']??'');
  if($username===''||$password==='') respond(['success'=>false,'message'=>'กรุณากรอก Username และ Password'],422);
  $st=$pdo->prepare('SELECT emp_id,username,password,first_name,last_name FROM employees WHERE username=? LIMIT 1');$st->execute([$username]);$u=$st->fetch();
  // ฐานข้อมูลตัวอย่างเก็บรหัสผ่านแบบข้อความธรรมดา จึงตรวจเทียบตามข้อมูลที่อาจารย์ให้
  if(!$u || !hash_equals((string)$u['password'],$password)) respond(['success'=>false,'message'=>'Username หรือ Password ไม่ถูกต้อง'],401);
  session_regenerate_id(true);$_SESSION['emp_id']=$u['emp_id'];$_SESSION['username']=$u['username'];
  respond(['success'=>true,'message'=>'เข้าสู่ระบบสำเร็จ']);
}
if($action==='logout'){$_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$p['path'],$p['domain'],$p['secure'],$p['httponly']);}session_destroy();respond(['success'=>true]);}
respond(['success'=>false,'message'=>'ไม่พบคำสั่ง'],404);
