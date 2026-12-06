<main class="auth-page">
    <section class="auth-card" aria-labelledby="accounts-title">
        <h2 id="accounts-title">Autorské účty</h2>

        <?php if ($accounts === []): ?>
            <p>Zatiaľ nie sú vytvorené žiadne autorské účty.</p>
        <?php else: ?>
            <table>
                <thead>
                <tr>
                    <th scope="col">Prihlasovacie meno</th>
                    <th scope="col">Stav</th>
                    <th scope="col">Akcia</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($accounts as $account): ?>
                    <tr>
                        <td><?= e($account['username']) ?></td>
                        <td><?= (bool) $account['is_blocked'] ? 'Zablokovaný' : 'Aktívny' ?></td>
                        <td>
                            <?php $isBlocked = (bool) $account['is_blocked']; ?>

                            <form method="post" action="<?= e($link->url('admin.set_blocked')) ?>">
                                <input type="hidden" name="token" value="<?= e($token) ?>">
                                <input type="hidden" name="id" value="<?= (int) $account['id'] ?>">
                                <input type="hidden" name="is_blocked" value="<?= $isBlocked ? '0' : '1' ?>">

                                <button type="submit" class="auth-secondary">
                                    <?= $isBlocked ? 'Odblokovať' : 'Zablokovať' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
</main>