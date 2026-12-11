<?php
// على الاستضافة: غيّر هذه القيم الأربع
$host='localhost'; $name='library'; $user='root'; $pass='';
try{
  $pdo=new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4",$user,$pass,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}catch(PDOException $e){ exit('تعذر الاتصال بقاعدة البيانات. راجع includes/db.php'); }
function h($s){ return htmlspecialchars($s,ENT_QUOTES,'UTF-8'); }
