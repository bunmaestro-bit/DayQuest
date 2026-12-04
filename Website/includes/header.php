<?php
/** Expects: $page (string), $pageTitle (string, optional). */
$user = current_user();
$isHome = ($page ?? 'home') === 'home';
// lesson / play pages belong to the Lessons / Activities menu entries
$pg_group = ['lesson' => 'lessons', 'play' => 'activities'][$page ?? ''] ?? '';
?>
<!doctype html>
<html lang="en" data-base="<?= e(BASE_URL) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(($pageTitle ?? 'Learning adventures for kindergarten') . ' – ' . APP_NAME) ?></title>
<meta name="description" content="DayQuest is an Android app that helps kindergarten teachers teach colors, shapes, letters and numbers, run fun mini-games and track every learner's progress.">
<meta name="theme-color" content="#2255DD">
<link rel="icon" href="<?= e(asset('img/logo.png')) ?>">
<link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
<link rel="manifest" href="<?= e(url('manifest.webmanifest')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('css/styles.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/play.css')) ?>">
</head>
<body class="<?= $isHome ? 'site' : 'app' ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<div class="offline-bar" id="offline-bar" role="status" hidden>You are offline. Lessons, games and saving need an internet connection.</div>

<?php $hasMenu = !$isHome && $user; ?>
<header class="nav">
  <div class="wrap nav-inner">
    <a class="brand" href="<?= e(page_url('home')) ?>"><img src="<?= e(asset('img/logo.png')) ?>" alt="" width="40" height="40"><span>DayQuest</span></a>
    <?php if ($hasMenu): ?>
    <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="main-nav">
      <span></span><span></span><span></span>
    </button>
    <?php endif; ?>
    <nav aria-label="Main" id="main-nav"<?= $hasMenu ? ' class="menu-panel"' : '' ?>>
      <?php if ($isHome): ?>
        <a href="#features">Features</a>
        <a href="#lessons">Lessons</a>
        <a href="#games">Games</a>
        <a href="#teachers">For teachers</a>
      <?php elseif ($user): ?>
        <a href="<?= e(page_url('lessons')) ?>"<?= $page === 'lessons' || ($pg_group ?? '') === 'lessons' ? ' aria-current="page"' : '' ?>>Lessons</a>
        <a href="<?= e(page_url('activities')) ?>"<?= $page === 'activities' || ($pg_group ?? '') === 'activities' ? ' aria-current="page"' : '' ?>>Activities</a>
        <a href="<?= e(page_url('learners')) ?>"<?= $page === 'learners' || ($pg_group ?? '') === 'learners' ? ' aria-current="page"' : '' ?>>Learners</a>
        <a href="<?= e(page_url('progress')) ?>"<?= $page === 'progress' || ($pg_group ?? '') === 'progress' ? ' aria-current="page"' : '' ?>>Progress</a>
      <?php endif; ?>

      <?php if ($user): ?>
        <button type="button" class="btn btn-small btn-install" id="install-btn" hidden>Install app</button>
        <a href="<?= e(page_url('dashboard')) ?>" class="btn btn-small">Dashboard</a>
        <a href="<?= e(page_url('logout')) ?>">Sign Out</a>
      <?php else: ?>
        <a href="<?= e(page_url('login')) ?>">Log in</a>
        <a href="<?= e(page_url('register')) ?>" class="btn btn-small">Sign up</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main id="main" tabindex="-1">
<?php if (!$isHome): ?><div class="wrap page"><?php render_flash(); ?><?php endif; ?>
