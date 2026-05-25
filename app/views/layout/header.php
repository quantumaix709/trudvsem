<?php $user = current_user(); ?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(url('/assets/css/styles.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="На главную">
        <span class="brand__mark">СЗ</span>
        <span><?= e(SITE_NAME) ?></span>
    </a>
    <button class="nav-toggle" type="button" aria-label="Открыть меню" data-nav-toggle>☰</button>
    <nav class="main-nav" data-nav>
        <?php foreach (site_sections() as $section): ?>
            <a<?= active_class($section['path']) ?> href="<?= e(url($section['path'])) ?>"><?= e($section['title']) ?></a>
        <?php endforeach; ?>
        <a href="<?= e(url('/search')) ?>">Поиск</a>
        <a href="<?= e(url($user ? '/dashboard' : '/login')) ?>"><?= $user ? 'Кабинет' : 'Вход' ?></a>
    </nav>
    <button class="accessibility-toggle" type="button" data-accessibility>Версия для слабовидящих</button>
</header>
