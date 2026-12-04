<?php
$page = '404';
$pageTitle = 'Page not found';
require __DIR__ . '/../includes/header.php';
?>
<section class="panel center">
  <h1>Oops, page not found</h1>
  <p>That page wandered off. Let's get you back on the quest.</p>
  <p><a class="btn" href="<?= e(page_url('home')) ?>">Back to home</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
