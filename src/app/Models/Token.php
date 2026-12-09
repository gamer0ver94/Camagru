<?php
// Token model: one-time codes sent by email (type 'verify' or 'reset').
// The email contains the real code; the database only keeps its SHA-256 hash,
// so someone reading the database can't use the codes.

class Token
{
    // Create a code for a user, valid for $hours hours. Returns the real code (for the email link).
    public static function create($userId, $type, $hours)
    {
        // RANDOM_BYTES(32): 32 SECURE RANDOM BYTES ; BIN2HEX(): TURNS THEM INTO 64 HEX CHARACTERS
        $code = bin2hex(random_bytes(32));
        // TIME(): NOW, IN SECONDS ; DATE(): FORMATS A TIME AS TEXT ("2026-12-09 14:00:00")
        $expires = date('Y-m-d H:i:s', time() + $hours * 3600);

        // PREPARE() / EXECUTE(): PDO, SAFE SQL QUERY WITH "?" PLACEHOLDERS
        $query = Database::get()->prepare(
            'INSERT INTO tokens (user_id, type, token_hash, expires_at) VALUES (?, ?, ?, ?)'
        );
        // HASH('SHA256', ...): ONE-WAY FINGERPRINT OF THE CODE (64 HEX CHARACTERS)
        $query->execute([$userId, $type, hash('sha256', $code), $expires]);

        return $code;
    }

    // Find a valid (not expired) code of this type. Returns the token row, or false.
    public static function find($code, $type)
    {
        // NOW(): SQL, THE CURRENT DATE AND TIME
        $query = Database::get()->prepare(
            'SELECT * FROM tokens WHERE token_hash = ? AND type = ? AND expires_at > NOW()'
        );
        $query->execute([hash('sha256', (string) $code), $type]);
        // FETCH(): PDO, ONE ROW OR FALSE
        return $query->fetch();
    }

    // Delete all codes of this type for a user (they can be used only once)
    public static function deleteForUser($userId, $type)
    {
        $query = Database::get()->prepare('DELETE FROM tokens WHERE user_id = ? AND type = ?');
        $query->execute([$userId, $type]);
    }
}
