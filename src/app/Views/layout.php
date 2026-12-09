<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Makes the page fit phone screens -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- JS reads the CSRF token from here for fetch() requests -->
    <meta name="csrf-token" content="<?= Csrf::token() ?>">
    <title><?= e($title ?? 'Camagru') ?> - Camagru</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <header class="header">
        <!-- header-inner keeps the content centered with a max width -->
        <div class="header-inner">
            <a href="/" class="logo">Camagru</a>
            <nav class="nav">
                <a href="/gallery">Gallery</a>

                <?php if (Session::isLoggedIn()): ?>
                    <!-- Links for logged-in users -->
                    <a href="/editor">Editor</a>
                    <a href="/settings">Settings</a>
                    <!-- Logout is a POST form (with CSRF) so other sites can't log you out -->
                    <form action="/logout" method="post" class="nav-form">
                        <?= Csrf::field() ?>
                        <button type="submit" class="nav-button">Logout</button>
                    </form>
                <?php else: ?>
                    <!-- Links for visitors -->
                    <a href="/login">Login</a>
                    <a href="/register" class="nav-button">Sign up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="main">
        <!-- One-time messages (success / error) -->
        <?php foreach (Session::getFlashes() as $flash): ?>
            <p class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endforeach; ?>

        <!-- The page itself -->
        <?= $content ?>
    </main>

    <footer class="footer">
        <!-- DATE('Y'): PHP, THE CURRENT YEAR -->
        <p>Camagru &copy; <?= date('Y') ?></p>
    </footer>

</body>
</html>
