<!-- Settings: two cards (profile and password) -->
<h1>Settings</h1>

<?php require APP . '/Views/partials/errors.php'; ?>

<div class="settings">
    <section class="card">
        <h2>Profile</h2>
        <form action="/settings/profile" method="post" class="form">
            <?= Csrf::field() ?>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username" value="<?= e($user['username']) ?>"
                   required pattern="[a-zA-Z0-9_]{3,20}" title="3-20 characters: letters, numbers or _">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" value="<?= e($user['email']) ?>" required maxlength="255">

            <!-- Checked when the preference is on -->
            <label class="checkbox">
                <input type="checkbox" name="notify" <?= $user['notify_comments'] ? 'checked' : '' ?>>
                Email me when someone comments on my pictures
            </label>

            <button type="submit" class="btn">Save profile</button>
        </form>
    </section>

    <section class="card">
        <h2>Password</h2>
        <form action="/settings/password" method="post" class="form">
            <?= Csrf::field() ?>

            <!-- Hidden username: tells password managers which account this is (no "name", so it is not sent) -->
            <input type="text" value="<?= e($user['username']) ?>" autocomplete="username" hidden>

            <label for="current">Current password</label>
            <input type="password" id="current" name="current" autocomplete="current-password" required>

            <label for="new-password">New password</label>
            <input type="password" id="new-password" name="password" autocomplete="new-password" required minlength="8"
                   title="8+ characters with a lowercase letter, an uppercase letter and a number">

            <label for="confirm">Confirm new password</label>
            <input type="password" id="confirm" name="confirm" autocomplete="new-password" required minlength="8">

            <button type="submit" class="btn">Change password</button>
        </form>
    </section>
</div>
