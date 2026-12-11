<?php require 'includes/db.php'; $title='تواصل معنا'; $page='contact';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=trim($_POST['name']??''); $m=trim($_POST['email']??''); $t=trim($_POST['message']??'');
  if(!$n || mb_strlen($n)>100 || !filter_var($m,FILTER_VALIDATE_EMAIL) || strlen($m)>150 || mb_strlen($t)<10 || mb_strlen($t)>500){
    $error='اكتب اسمك وبريدًا صحيحًا ورسالة من 10 إلى 500 حرف.';
  }else{
    $pdo->prepare('INSERT INTO messages(name,email,message) VALUES(?,?,?)')->execute([$n,$m,$t]);
    header('Location: contact.php?done=1'); exit;
  }
}
include 'includes/nav.php'; ?>
<h1>تواصل معنا</h1>
<?php if(isset($_GET['done'])): ?><div class="msg">وصلتنا رسالتك، شكرًا لك.</div><?php endif ?>
<?php if($error): ?><div class="msg error"><?= $error ?></div><?php endif ?>
<div class="contact">
<form method="post" class="card">
  <label>الاسم<input name="name" required maxlength="100"></label>
  <label>البريد الإلكتروني<input type="email" name="email" required maxlength="150"></label>
  <label>الرسالة<textarea name="message" id="message" rows="5" required minlength="10" maxlength="500"></textarea></label>
  <p id="chars">0 / 500</p>
  <button>إرسال الرسالة</button>
</form>
<div>
  <img src="img/mail.svg" alt="رسالة">
  <h2>أوقات الدوام</h2>
  <table><tr><th>اليوم</th><th>الوقت</th></tr><tr><td>الأحد - الخميس</td><td>8:00 - 16:00</td></tr><tr><td>الجمعة والسبت</td><td>مغلق</td></tr></table>
</div>
</div>
<?php include 'includes/footer.php'; ?>
