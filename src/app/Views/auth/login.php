<!-- Login form, in a centered card -->
<div class="card auth-card">
    <h1>Welcome back</h1>
    <p class="muted">Log in to your account.</p>

    <?php require APP . '/Views/partials/errors.php'; ?>

    <form action="/login" method="post" class="form">
        <?= Csrf::field() ?>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" autocomplete="username" value="<?= e($old['username'] ?? '') ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit" class="btn">Log in</button>
    </form>

    <p class="auth-links"><a href="/forgot">Forgot your password?</a></p>
    <p class="auth-links">No account yet? <a href="/register">Sign up</a></p>
</div>
