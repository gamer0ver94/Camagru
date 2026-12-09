<?php
// Like model: a user likes (or unlikes) a picture.

class Like
{
    // Does this user already like this picture?
    public static function exists($userId, $imageId)
    {
        // PREPARE(): PDO, PREPARES AN SQL QUERY WITH "?" PLACEHOLDERS (BLOCKS SQL INJECTION)
        $query = Database::get()->prepare('SELECT 1 FROM likes WHERE user_id = ? AND image_id = ?');
        // EXECUTE(): PDO, RUNS THE QUERY, REPLACING EACH "?" WITH A VALUE
        $query->execute([$userId, $imageId]);
        // FETCH(): PDO, RETURNS ONE ROW (OR FALSE IF THERE IS NONE)
        return $query->fetch() !== false;
    }

    // Like if not liked yet, unlike if already liked. Returns true if it is now liked.
    public static function toggle($userId, $imageId)
    {
        if (self::exists($userId, $imageId)) {
            $query = Database::get()->prepare('DELETE FROM likes WHERE user_id = ? AND image_id = ?');
            $query->execute([$userId, $imageId]);
            return false;
        }

        // ON CONFLICT DO NOTHING: SQL (POSTGRESQL), NO ERROR IF THE LIKE ALREADY EXISTS (DOUBLE CLICK)
        $query = Database::get()->prepare(
            'INSERT INTO likes (user_id, image_id) VALUES (?, ?) ON CONFLICT DO NOTHING'
        );
        $query->execute([$userId, $imageId]);
        return true;
    }

    // Number of likes of a picture
    public static function count($imageId)
    {
        // COUNT(*): SQL, NUMBER OF ROWS
        $query = Database::get()->prepare('SELECT COUNT(*) FROM likes WHERE image_id = ?');
        $query->execute([$imageId]);
        // FETCHCOLUMN(): PDO, RETURNS THE FIRST COLUMN OF THE RESULT
        return (int) $query->fetchColumn();
    }
}
