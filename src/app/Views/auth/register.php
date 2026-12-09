<!-- Sign-up form, in a centered card -->
<div class="card auth-card">
    <h1>Create your account</h1>
    <p class="muted">Join Camagru and start making pictures.</p>

    <?php require APP . '/Views/partials/errors.php'; ?>

    <form action="/register" method="post" class="form">
        <?= Csrf::field() ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" value="<?= e($old['username'] ?? '') ?>"
               required pattern="[a-zA-Z0-9_]{3,20}" title="3-20 characters: letters, numbers or _">

        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="email" value="<?= e($old['email'] ?? '') ?>" required maxlength="255">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required minlength="8"
               title="8+ characters with a lowercase letter, an uppercase letter and a number">

        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" autocomplete="new-password" required minlength="8">

        <button type="submit" class="btn">Create account</button>
    </form>

    <p class="auth-links">Already have an account? <a href="/login">Log in</a></p>
</div>
