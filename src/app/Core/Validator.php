<?php
// Validator: checks form values. Each function returns an error message, or '' if the value is OK.

class Validator
{
    // 3 to 20 characters: letters, numbers, underscore
    public static function username($username)
    {
        // PREG_MATCH(): TRUE IF THE TEXT MATCHES THE PATTERN (REGULAR EXPRESSION)
        // ^...$ = THE WHOLE TEXT ; [a-zA-Z0-9_] = ALLOWED CHARACTERS ; {3,20} = 3 TO 20 OF THEM
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            return 'Username must be 3-20 characters: letters, numbers or _.';
        }
        return '';
    }

    // A real email format, max 255 characters (size of the database column)
    public static function email($email)
    {
        // FILTER_VAR(..., FILTER_VALIDATE_EMAIL): RETURNS FALSE IF IT'S NOT A VALID EMAIL
        // STRLEN(): NUMBER OF CHARACTERS (BYTES) IN THE TEXT
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            return 'Please enter a valid email address.';
        }
        return '';
    }

    // At least 8 characters, with a lowercase letter, an uppercase letter and a number
    public static function password($password)
    {
        if (strlen($password) < 8
            || !preg_match('/[a-z]/', $password)   // A LOWERCASE LETTER SOMEWHERE
            || !preg_match('/[A-Z]/', $password)   // AN UPPERCASE LETTER SOMEWHERE
            || !preg_match('/[0-9]/', $password)) { // A DIGIT SOMEWHERE
            return 'Password needs 8+ characters with a lowercase letter, an uppercase letter and a number.';
        }
        return '';
    }
}
