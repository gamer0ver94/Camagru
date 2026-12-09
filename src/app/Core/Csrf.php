<?php
// CSRF protection: every form gets a secret token that other sites can't know.

class Csrf
{
    // Get the token of this session (create it the first time)
    public static function token()
    {
        // EMPTY(): TRUE IF THE VALUE IS MISSING OR EMPTY
        if (empty($_SESSION['csrf'])) {
            // RANDOM_BYTES(32): 32 SECURE RANDOM BYTES ; BIN2HEX(): TURNS THEM INTO 64 HEX CHARACTERS
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    // Hidden input to put inside every <form>
    public static function field()
    {
        return '<input type="hidden" name="csrf" value="' . self::token() . '">';
    }

    // Is the token sent with the form (or in the X-CSRF-Token header for JS) correct?
    public static function check()
    {
        // $_POST: PHP ARRAY WITH THE FIELDS OF THE SENT FORM
        $sent = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        // HASH_EQUALS(): COMPARES TWO STRINGS SAFELY (SAME TIME WHATEVER THE DIFFERENCE)
        return hash_equals(self::token(), $sent);
    }
}
