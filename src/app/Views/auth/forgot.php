<!-- "Forgot password" form: we email a reset link -->
<div class="card auth-card">
    <h1>Forgot password</h1>
    <p class="muted">Enter your email and we'll send you a reset link.</p>

    <form action="/forgot" method="post" class="form">
        <?= Csrf::field() ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autocomplete="email">

        <button type="submit" class="btn">Send reset link</button>
    </form>

    <p class="auth-links"><a href="/login">Back to login</a></p>
</div>
