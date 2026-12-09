<?php
// Session: remembers who is logged in, and short messages between pages.
// $_SESSION: PHP ARRAY KEPT ON THE SERVER BETWEEN PAGES, LINKED TO THE USER BY A COOKIE

class Session
{
    // Start the session (once per request)
    public static function start()
    {
        // SESSION_START(): READS THE SESSION COOKIE AND FILLS $_SESSION
        session_start();
    }

    // Log a user in
    public static function login($userId)
    {
        // SESSION_REGENERATE_ID(TRUE): GIVES A NEW SESSION ID (PREVENTS SESSION FIXATION)
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    // Log out: empty and destroy the session
    public static function logout()
    {
        $_SESSION = [];
        // SESSION_DESTROY(): DELETES THE SESSION DATA ON THE SERVER
        session_destroy();
    }

    // Id of the logged-in user, or null
    public static function userId()
    {
        // ?? : "IF THE LEFT SIDE DOESN'T EXIST, USE THE RIGHT SIDE"
        return $_SESSION['user_id'] ?? null;
    }

    // Is someone logged in?
    public static function isLoggedIn()
    {
        return self::userId() !== null;
    }

    // Save a message to show on the next page ("Account created!")
    public static function flash($type, $message)
    {
        // [] = ... : ADDS AN ITEM AT THE END OF THE ARRAY
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    // Get the saved messages and remove them (shown only once)
    public static function getFlashes()
    {
        $flashes = $_SESSION['flash'] ?? [];
        // UNSET(): DELETES A VARIABLE OR AN ARRAY KEY
        unset($_SESSION['flash']);
        return $flashes;
    }
}
