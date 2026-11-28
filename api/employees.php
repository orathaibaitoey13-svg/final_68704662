<?php
require __DIR__.'/db.php';
require_login();
$method=$_SERVER['REQUEST_METHOD'];
if($method==='GET'){
 $st=$pdo->query('SELECT emp_id,first_name,last_name,address,phone,image FROM employees ORDER BY emp_id ASC');
 respond(['success'=>true,'data'=>$st->fetchAll()]);
}
if($method!=='POST') respond(['success'=>false,'message'=>'Method not allowed'],405);
$isJson=str_contains($_SERVER['CONTENT_TYPE']??'','application/json');
$in=$isJson?json_input():$_POST;
$action=$in['action']??'';
if($action==='delete'){
 $id=(int)($in['emp_id']??0);if(!$id)respond(['success'=>false,'message'=>'ไม่พบรหัสพนักงาน'],422);
 $st=$pdo->prepare('DELETE FROM employees WHERE emp_id=?');$st->execute([$id]);respond(['success'=>true,'message'=>'ลบข้อมูลแล้ว']);
}
$first=trim($in['first_name']??'');$last=trim($in['last_name']??'');$address=trim($in['address']??'');$phone=trim($in['phone']??'');
if($first===''||$last==='')respond(['success'=>false,'message'=>'กรุณากรอกชื่อและนามสกุล'],422);
$image=trim($in['image']??'');
if(isset($_FILES['image'])&&$_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
 $f=$_FILES['image'];if($f['error']!==UPLOAD_ERR_OK)respond(['success'=>false,'message'=>'อัปโหลดรูปภาพไม่สำเร็จ'],422);
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
 if(!isset($allowed[$mime]))respond(['success'=>false,'message'=>'รองรับเฉพาะ JPG, PNG, WEBP และ GIF'],422);
 if($f['size']>3*1024*1024)respond(['success'=>false,'message'=>'รูปภาพต้องมีขนาดไม่เกิน 3 MB'],422);
 $image='emp_'.bin2hex(random_bytes(8)).'.'.$allowed[$mime];
 if(!move_uploaded_file($f['tmp_name'],__DIR__.'/../uploads/'.$image))respond(['success'=>false,'message'=>'บันทึกไฟล์รูปภาพไม่ได้'],500);
}
if($action==='create'){
 $st=$pdo->prepare('INSERT INTO employees(first_name,last_name,address,phone,image,username,password) VALUES(?,?,?,?,?,?,?)');
 $st->execute([$first,$last,$address,$phone,$image,'emp_'.bin2hex(random_bytes(4)),'1234']);
 respond(['success'=>true,'message'=>'เพิ่มพนักงานสำเร็จ']);
}
if($action==='update'){
 $id=(int)($in['emp_id']??0);if(!$id)respond(['success'=>false,'message'=>'ไม่พบรหัสพนักงาน'],422);
 $st=$pdo->prepare('UPDATE employees SET first_name=?,last_name=?,address=?,phone=?,image=? WHERE emp_id=?');
 $st->execute([$first,$last,$address,$phone,$image,$id]);respond(['success'=>true,'message'=>'แก้ไขข้อมูลสำเร็จ']);
}
respond(['success'=>false,'message'=>'ไม่พบคำสั่ง'],400);
