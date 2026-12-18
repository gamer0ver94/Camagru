<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($data['title'] ?? 'Camagru') ?> - Camagru</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

    <header class="header">
        <div class="bar">
            <a href="/" class="logo">Camagru</a>
            <nav class="nav">
                <a href="/gallery">Gallery</a>

                <?php if (Session::isLoggedIn()): ?>
                    <a href="/editor">Editor</a>
                    <a href="/settings">Settings</a>
                    <form action="/logout" method="post" class="logout">
                        <?= Csrf::field() ?>
                        <button type="submit" class="pill">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="/login">Login</a>
                    <a href="/register" class="pill">Sign up</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="main">
        <?php foreach (Session::getFlashes() as $flash): ?>
            <p class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endforeach; ?>

