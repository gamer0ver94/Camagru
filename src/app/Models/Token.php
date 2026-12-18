<?php

class Token
{
    public static function create(int $userId, string $type, int $hours)
    {
        $code = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + $hours * 3600);

        $query = Database::get()->prepare(
            'INSERT INTO tokens (user_id, type, token_hash, expires_at) VALUES (?, ?, ?, ?)'
        );
        $query->execute([$userId, $type, hash('sha256', $code), $expires]);

        return $code;
    }

    public static function find(string $code, string $type)
    {
        $query = Database::get()->prepare(
            'SELECT * FROM tokens WHERE token_hash = ? AND type = ? AND expires_at > NOW()'
        );
        $query->execute([hash('sha256', $code), $type]);
        return $query->fetch();
    }

    public static function deleteForUser(int $userId, string $type)
    {
        $query = Database::get()->prepare('DELETE FROM tokens WHERE user_id = ? AND type = ?');
        $query->execute([$userId, $type]);
    }
}
