<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>

<main class="auth-page">
    <section class="auth-card" aria-labelledby="logout-title">
        <h2 id="logout-title">Odhlásiť sa zo štúdia?</h2>

        <form class="auth-actions" method="post" action="<?= e($link->url('auth.logout')) ?>">
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <a class="auth-secondary"
                href="<?= e($link->url($user->isAdmin() ? 'admin.index' : 'home.index')) ?>">
                Zrušiť
            </a>
            <button type="submit" class="auth-primary">Odhlásiť sa</button>
        </form>
    </section>
</main>