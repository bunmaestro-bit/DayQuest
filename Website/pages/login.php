<?php
$page = 'login';
$pageTitle = 'Log in';
if (current_user()) redirect(page_url('dashboard'));

$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        flash('error', 'Please enter both email and password.');
    } elseif (($wait = login_lockout_seconds()) > 0) {
        flash('error', "Too many failed attempts. Please wait $wait seconds and try again.");
    } elseif (!login_user($email, $password)) {
        login_failed();
        flash('error', "Account not found or incorrect password. Please sign up if you don't have an account.");
    } else {
        login_succeeded();
        flash('success', 'Login successful!');
        redirect(page_url('dashboard'));
    }
}
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-card">
  <img src="<?= e(asset('img/logo.png')) ?>" alt="DayQuest" width="96" height="96">
  <h1>Welcome back</h1>
  <form method="post" novalidate data-validate>
    <?= csrf_field() ?>
    <label>Email address
      <input type="email" id="email" name="email" value="<?= e($email) ?>" autocomplete="email" maxlength="190" required data-label="Your email" data-type="email">
    </label>
    <label>Password
      <input type="password" id="password" name="password" autocomplete="current-password" required data-label="Your password" data-toggle>
    </label>
    <button class="btn" type="submit">LOGIN</button>
  </form>
  <p class="muted">No account yet? <a href="<?= e(page_url('register')) ?>">Sign up</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
