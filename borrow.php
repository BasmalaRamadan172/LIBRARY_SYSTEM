<?php require 'includes/db.php'; $title='استعارة كتاب'; $page='borrow';
$books=$pdo->query('SELECT id,title,image FROM books ORDER BY title')->fetchAll();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name=trim($_POST['name']??''); $num=trim($_POST['student_no']??'');
  $book=(int)($_POST['book_id']??0); $from=$_POST['borrow_date']??''; $to=$_POST['return_date']??'';
  $a=strtotime($from); $z=strtotime($to);
  if(mb_strlen($name)<3 || mb_strlen($name)>100 || !preg_match('/^\d{5,12}$/',$num) || !in_array($book,array_map('intval',array_column($books,'id')),true) || !$a || !$z || $z<=$a || $z-$a>14*86400+3600){
    $error='تأكد من البيانات: الاسم، الرقم الجامعي (5-12 رقم)، الكتاب، ومدة لا تزيد عن 14 يومًا.';
  }else{
    $pdo->prepare('INSERT INTO borrowings(student_name,student_no,book_id,borrow_date,return_date) VALUES(?,?,?,?,?)')->execute([$name,$num,$book,$from,$to]);
    header('Location: borrow.php?done=1'); exit;
  }
}
$last=$pdo->query('SELECT br.*,b.title FROM borrowings br JOIN books b ON b.id=br.book_id ORDER BY br.id DESC LIMIT 5')->fetchAll();
include 'includes/nav.php'; ?>
<h1>استعارة كتاب</h1>
<?php if(isset($_GET['done'])): ?><div class="msg">تم تسجيل الاستعارة.</div><?php endif ?>
<?php if($error): ?><div class="msg error"><?= $error ?></div><?php endif ?>
<div class="borrow">
<form id="borrowForm" method="post" class="card" novalidate>
  <label>الاسم<input name="name" id="name"></label>
  <label>الرقم الجامعي<input name="student_no" id="num" inputmode="numeric"></label>
  <label>الكتاب<select name="book_id" id="book"><option value="">اختر كتابًا</option>
  <?php foreach($books as $b): ?><option value="<?= $b['id'] ?>" data-img="img/<?= h($b['image']) ?>" <?= ($_GET['book']??'')==$b['id']?'selected':'' ?>><?= h($b['title']) ?></option><?php endforeach ?>
  </select></label>
  <label>تاريخ الاستعارة<input type="date" name="borrow_date" id="from"></label>
  <label>تاريخ الإرجاع<input type="date" name="return_date" id="to"></label>
  <p class="error" id="err" role="alert"></p>
  <button>تأكيد الاستعارة</button>
</form>
<div><img id="cover" src="img/shelf.svg" alt="غلاف الكتاب المختار"></div>
</div>
<h2>آخر الاستعارات</h2>
<div class="table-wrap"><table>
  <tr><th>الطالب</th><th>الكتاب</th><th>من</th><th>إلى</th></tr>
<?php foreach($last as $r): ?>
  <tr><td><?= h($r['student_name']) ?></td><td><?= h($r['title']) ?></td><td><?= h($r['borrow_date']) ?></td><td><?= h($r['return_date']) ?></td></tr>
<?php endforeach; if(!$last): ?><tr><td colspan="4">لا توجد استعارات بعد، كن أول من يستعير.</td></tr><?php endif ?>
</table></div>
<?php include 'includes/footer.php'; ?>
