<?php

class User
{
    public static function findById(int $id)
    {
        $query = Database::get()->prepare('SELECT * FROM users WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    public static function findByUsername(string $username)
    {
        $query = Database::get()->prepare('SELECT * FROM users WHERE LOWER(username) = LOWER(?)');
        $query->execute([$username]);
        return $query->fetch();
    }

    public static function findByEmail(string $email)
    {
        $query = Database::get()->prepare('SELECT * FROM users WHERE LOWER(email) = LOWER(?)');
        $query->execute([$email]);
        return $query->fetch();
    }

    public static function usernameTaken(string $username, int $exceptId = 0)
    {
        $user = self::findByUsername($username);
        return $user && $user['id'] != $exceptId;
    }

    public static function emailTaken(string $email, int $exceptId = 0)
    {
        $user = self::findByEmail($email);
        return $user && $user['id'] != $exceptId;
    }

    public static function create(string $username, string $email, string $password)
    {
        $query = Database::get()->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?) RETURNING id'
        );
        $query->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return $query->fetchColumn();
    }

    public static function verify(int $id)
    {
        $query = Database::get()->prepare('UPDATE users SET is_verified = TRUE WHERE id = ?');
        $query->execute([$id]);
    }

    public static function updateProfile(int $id, string $username, string $email, bool $notify)
    {
        $query = Database::get()->prepare(
            'UPDATE users SET username = ?, email = ?, notify_comments = ? WHERE id = ?'
        );
        $query->execute([$username, $email, $notify ? 'true' : 'false', $id]);
    }

    public static function updatePassword(int $id, string $password)
    {
        $query = Database::get()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $query->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }
}
