<?php require 'includes/db.php'; $title='الرئيسية'; $page='home'; include 'includes/nav.php';
$latest=$pdo->query('SELECT * FROM books ORDER BY id DESC LIMIT 3')->fetchAll(); ?>
<div class="hero">
  <div>
    <p id="today"></p>
    <h1>رفٌّ ينتظر قارئه</h1>
    <p>مكتبة الورّاق مكتبة طلابية صغيرة: تصفّح الكتب، اختر قسمك، واستعر كتابك لمدة تصل إلى 14 يومًا.</p>
    <a class="btn" href="books.php">تصفّح الكتب</a> <a href="#how">كيف أستعير؟</a>
  </div>
  <img src="img/shelf.svg" alt="رف كتب">
</div>
<h2>أحدث الإضافات</h2>
<div class="grid">
<?php foreach($latest as $b): ?>
  <div class="card"><img src="img/<?= h($b['image']) ?>" alt="<?= h($b['title']) ?>"><h3><?= h($b['title']) ?></h3><p><?= h($b['author']) ?></p></div>
<?php endforeach ?>
</div>
<h2 id="how">كيف أستعير؟</h2>
<div class="table-wrap"><table>
  <tr><th>الخطوة</th><th>ماذا تفعل</th></tr>
  <tr><td>1</td><td>اختر كتابًا من صفحة الكتب</td></tr>
  <tr><td>2</td><td>عبّئ نموذج الاستعارة</td></tr>
  <tr><td>3</td><td>استلم الكتاب وأرجعه في الموعد</td></tr>
</table></div>
<?php include 'includes/footer.php'; ?>
