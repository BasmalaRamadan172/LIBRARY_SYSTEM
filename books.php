<?php require 'includes/db.php'; $title='الكتب'; $page='books'; include 'includes/nav.php';
$books=$pdo->query('SELECT b.*,c.name cat FROM books b JOIN categories c ON c.id=b.category_id ORDER BY b.title')->fetchAll(); ?>
<h1>كل الكتب</h1>
<input id="search" type="search" placeholder="ابحث باسم الكتاب..." aria-label="بحث">
<p id="count"></p>
<div class="grid">
<?php foreach($books as $b): ?>
  <div class="card book" data-title="<?= h($b['title']) ?>">
    <img src="img/<?= h($b['image']) ?>" alt="<?= h($b['title']) ?>">
    <h3><?= h($b['title']) ?></h3>
    <p><?= h($b['author']) ?> (<?= h($b['cat']) ?>)</p>
    <p><?= h($b['description']) ?></p>
    <a class="btn" href="borrow.php?book=<?= $b['id'] ?>">استعر</a>
  </div>
<?php endforeach ?>
</div>
<?php include 'includes/footer.php'; ?>
