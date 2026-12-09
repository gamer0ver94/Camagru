<?php
// User model: all database queries about users.
// Every query uses prepared statements (the "?") so SQL injection is impossible.

class User
{
    // Find a user by id (returns an array, or false if not found)
    public static function findById($id)
    {
        // PREPARE(): PDO, PREPARES AN SQL QUERY WITH "?" PLACEHOLDERS
        $query = Database::get()->prepare('SELECT * FROM users WHERE id = ?');
        // EXECUTE(): PDO, RUNS THE QUERY, REPLACING EACH "?" WITH A VALUE (SAFELY)
        $query->execute([$id]);
        // FETCH(): PDO, RETURNS ONE ROW (OR FALSE IF THERE IS NONE)
        return $query->fetch();
    }

    // Find a user by username, ignoring upper/lower case
    public static function findByUsername($username)
    {
        // LOWER(): SQL, PUTS THE TEXT IN LOWERCASE ("Bob" -> "bob")
        $query = Database::get()->prepare('SELECT * FROM users WHERE LOWER(username) = LOWER(?)');
        $query->execute([$username]);
        return $query->fetch();
    }

    // Find a user by email, ignoring upper/lower case
    public static function findByEmail($email)
    {
        $query = Database::get()->prepare('SELECT * FROM users WHERE LOWER(email) = LOWER(?)');
        $query->execute([$email]);
        return $query->fetch();
    }

    // Is this username used by another user? ($exceptId = me, when I edit my profile)
    public static function usernameTaken($username, $exceptId = 0)
    {
        $user = self::findByUsername($username);
        return $user && $user['id'] != $exceptId;
    }

    // Is this email used by another user?
    public static function emailTaken($email, $exceptId = 0)
    {
        $user = self::findByEmail($email);
        return $user && $user['id'] != $exceptId;
    }

    // Create a user (password is hashed, never stored as plain text), returns the new id
    public static function create($username, $email, $password)
    {
        // RETURNING ID: SQL (POSTGRESQL), GIVES BACK THE ID OF THE NEW ROW
        $query = Database::get()->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?) RETURNING id'
        );
        // PASSWORD_HASH(): MAKES A SECURE ONE-WAY HASH OF THE PASSWORD (BCRYPT, WITH SALT)
        $query->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
        // FETCHCOLUMN(): PDO, RETURNS THE FIRST COLUMN OF THE RESULT (HERE THE NEW ID)
        return $query->fetchColumn();
    }

    // Mark the account as confirmed (after clicking the email link)
    public static function verify($id)
    {
        $query = Database::get()->prepare('UPDATE users SET is_verified = TRUE WHERE id = ?');
        $query->execute([$id]);
    }

    // Change username, email and the "email me on comments" preference
    public static function updateProfile($id, $username, $email, $notify)
    {
        $query = Database::get()->prepare(
            'UPDATE users SET username = ?, email = ?, notify_comments = ? WHERE id = ?'
        );
        // PostgreSQL wants the text 'true' / 'false' for a boolean
        $query->execute([$username, $email, $notify ? 'true' : 'false', $id]);
    }

    // Change the password (hashed)
    public static function updatePassword($id, $password)
    {
        $query = Database::get()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $query->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }
}
