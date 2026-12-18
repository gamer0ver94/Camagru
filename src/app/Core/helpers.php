<?php

function e(string|int $text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function input(array $from, string $name)
{
    $value = $from[$name] ?? '';
    return is_string($value) ? $value : '';
}

function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

function requireLogin()
{
    if (!Session::isLoggedIn()) {
        Session::flash('error', 'Please log in to see this page.');
        redirect('/login');
    }
}

function requireGuest()
{
    if (Session::isLoggedIn()) {
        redirect('/');
    }
}
