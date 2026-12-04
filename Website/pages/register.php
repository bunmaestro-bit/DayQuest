<?php
$page = 'register';
$pageTitle = 'Create account';
if (current_user()) redirect(page_url('dashboard'));

$old = ['full_name' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $result = register_user($old['full_name'], $old['email'], $_POST['password'] ?? '', $_POST['confirm'] ?? '');
    if ($result['ok']) {
        flash('success', 'Account created! You can log in now.');
        redirect(page_url('login'));
    }
    flash('error', $result['error']);
}
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-card">
  <img src="<?= e(asset('img/logo.png')) ?>" alt="DayQuest" width="96" height="96">
  <h1>Create Account</h1>
  <form method="post" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Full Name (Optional)
      <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" autocomplete="name" maxlength="100" data-label="Full name">
    </label>
    <label>Email Address
      <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" maxlength="190" required data-label="Your email" data-type="email">
    </label>
    <label>Password
      <input type="password" id="password" name="password" autocomplete="new-password" minlength="6" maxlength="72" required data-label="A password" data-minlength="6" data-toggle aria-describedby="pw-hint">
      <small class="hint" id="pw-hint">At least 6 characters.</small>
    </label>
    <label>Confirm Password
      <input type="password" id="confirm" name="confirm" autocomplete="new-password" maxlength="72" required data-label="The password again" data-match="#password">
    </label>
    <button class="btn" type="submit">REGISTER</button>
  </form>
  <p class="muted">Already have an account? <a href="<?= e(page_url('login')) ?>">Login</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
