<?php

/** @var string $contentHTML */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

$identity = $user->getIdentity();
$homeRoute = $identity instanceof \App\Auth\StudioIdentity && $identity->isAdmin()
        ? 'admin.index'
        : 'home.index';

$stylesheetVersion = filemtime(__DIR__ . '/../../../public/css/style.css');
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JeToJASne Studio</title>

    <link rel="stylesheet"
          href="<?= e($link->asset('css/style.css') . '?v=' . $stylesheetVersion) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e($link->url($homeRoute)) ?>">
        <span class="logo">LOGO</span>
        <h1>JeToJASne Studio</h1>
    </a>

    <?php if ($user->isLoggedIn()): ?>
        <details class="profile-menu">
            <summary class="profile-trigger" aria-label="Menu profilu">
                <?= e(strtoupper(substr($user->getName(), 0, 1))) ?>
            </summary>

            <div class="profile-dropdown">
                <strong class="profile-name"><?= e($user->getName()) ?></strong>
                <a href="<?= e($link->url('auth.logout')) ?>">Odhlásiť sa</a>
            </div>
        </details>
    <?php endif; ?>
</header>

<?= $contentHTML ?>
</body>
</html>