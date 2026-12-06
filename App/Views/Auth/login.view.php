<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

$view->setLayout('auth');
?>
<main class="auth-page">
    <section class="auth-card" aria-labelledby="login-title">
        <h2 id="login-title">Prihlásenie do štúdia</h2>

        <?php if (!empty($message)): ?>
            <p class="auth-error" role="alert"><?= e($message) ?></p>
        <?php endif; ?>

        <form class="auth-form" method="post" action="<?= e($link->url('auth.login')) ?>">
            <label for="username">Prihlasovacie meno</label>
            <input id="username" name="username" autocomplete="username" required autofocus>

            <label for="password">Heslo</label>
            <input id="password" name="password" type="password"
                   autocomplete="current-password" required>

            <button type="submit" class="auth-primary">Prihlásiť sa</button>
        </form>
    </section>
</main>