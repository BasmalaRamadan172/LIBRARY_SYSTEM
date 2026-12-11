<?php require 'includes/db.php'; $title='الأقسام'; $page='categories'; include 'includes/nav.php';
$cats=$pdo->query('SELECT c.id,c.slug,c.name,c.about,COUNT(b.id) total FROM categories c LEFT JOIN books b ON b.category_id=c.id GROUP BY c.id,c.slug,c.name,c.about ORDER BY c.id')->fetchAll();
$st=$pdo->prepare('SELECT * FROM books WHERE category_id=?'); ?>
<h1>أقسام المكتبة</h1>
<div class="table-wrap"><table>
  <tr><th>القسم</th><th>عدد الكتب</th></tr>
<?php foreach($cats as $c): ?>
  <tr><td><a href="#<?= h($c['slug']) ?>"><?= h($c['name']) ?></a></td><td><?= $c['total'] ?></td></tr>
<?php endforeach ?>
</table></div>
<?php foreach($cats as $c): $st->execute([$c['id']]); ?>
<section id="<?= h($c['slug']) ?>">
  <h2><?= h($c['name']) ?></h2><p><?= h($c['about']) ?></p>
  <div class="grid">
  <?php foreach($st as $b): ?>
    <div class="card"><img src="img/<?= h($b['image']) ?>" alt="<?= h($b['title']) ?>"><h3><?= h($b['title']) ?></h3></div>
  <?php endforeach ?>
  </div>
</section>
<?php endforeach ?>
<button id="up" type="button">للأعلى</button>
<?php include 'includes/footer.php'; ?>
