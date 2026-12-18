<?php

class Session
{
    public static function start()
    {
        session_start();
    }

    public static function login(int $userId)
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    public static function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function userId()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function isLoggedIn()
    {
        return self::userId() !== null;
    }

    public static function flash(string $type, string $message)
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function getFlashes()
    {
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }
}
