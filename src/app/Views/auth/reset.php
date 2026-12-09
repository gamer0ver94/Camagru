<!-- New password form (opened from the reset email link) -->
<div class="card auth-card">
    <h1>New password</h1>
    <p class="muted">Choose a new password for your account.</p>

    <?php require APP . '/Views/partials/errors.php'; ?>

    <form action="/reset" method="post" class="form">
        <?= Csrf::field() ?>
        <!-- The code from the email link, sent back with the form -->
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <!-- Hidden username: tells password managers which account this is (no "name", so it is not sent) -->
        <input type="text" value="<?= e($username) ?>" autocomplete="username" hidden>

        <label for="password">New password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required minlength="8"
               title="8+ characters with a lowercase letter, an uppercase letter and a number">

        <label for="confirm">Confirm new password</label>
        <input type="password" id="confirm" name="confirm" autocomplete="new-password" required minlength="8">

        <button type="submit" class="btn">Save password</button>
    </form>
</div>
