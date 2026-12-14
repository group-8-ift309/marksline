<?php
require_once __DIR__ . '/db.php';
$page = $page ?? 'home';
$title = ($title ?? 'Home') . ' | ' . SITE_NAME;
$nav = ['home'=>['index.php','Home'],'about'=>['about.php','About'],'listings'=>['listings.php','Properties'],'enquiry'=>['enquiry.php','Request a viewing'],'contact'=>['contact.php','Contact']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?= e($desc ?? 'Homes, land and shops for sale and rent in Abeokuta, Ogun State.') ?>">
<title><?= e($title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-<?= e($page) ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="index.php" aria-label="<?= e(SITE_NAME) ?> home">
      <svg width="30" height="30" viewBox="0 0 30 30" aria-hidden="true"><path d="M2 28 L11 8 L16 18 L20 11 L28 28Z" fill="currentColor"/></svg>
      <span><?= e(SITE_NAME) ?></span>
    </a>
    <button class="menu-btn" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" class="nav" aria-label="Main">
      <?php foreach ($nav as $key => [$href, $label]): ?>
        <a href="<?= $href ?>"<?= $key === $page ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="main">
