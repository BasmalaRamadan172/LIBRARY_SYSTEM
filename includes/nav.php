<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $title ?> | مكتبة الورّاق</title>
<link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/common.css">
<link rel="stylesheet" href="css/<?= $page ?>.css">
</head>
<body>
<nav>
  <a class="logo" href="index.php">مكتبة الورّاق</a>
  <ul>
    <li><a href="index.php">الرئيسية</a></li>
    <li><a href="books.php">الكتب</a></li>
    <li class="drop"><a href="categories.php">الأقسام ▾</a>
      <ul>
        <li><a href="categories.php#lit">أدب</a></li>
        <li><a href="categories.php#sci">علوم</a></li>
        <li><a href="categories.php#hist">تاريخ</a></li>
        <li><a href="categories.php#tech">تكنولوجيا</a></li>
      </ul>
    </li>
    <li><a href="borrow.php">استعارة</a></li>
    <li><a href="contact.php">تواصل معنا</a></li>
  </ul>
</nav>
<main>
