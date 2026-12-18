<?php

class Validator
{
    public static function username(string $username)
    {
        if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
            return 'Username must be 3-20 characters: letters, numbers or _.';
        }
        return '';
    }

    public static function email(string $email)
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
            return 'Please enter a valid email address.';
        }
        return '';
    }

    public static function password(string $password)
    {
        if (strlen($password) > 72 || str_contains($password, "\0")) {
            return 'Password must be at most 72 bytes and cannot contain null bytes.';
        }

        if (strlen($password) < 8
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[0-9]/', $password)) {
            return 'Password needs 8+ characters with a lowercase letter, an uppercase letter and a number.';
        }
        return '';
    }
}
