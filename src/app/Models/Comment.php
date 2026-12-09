<?php
// Comment model: comments written under pictures.

class Comment
{
    // Longest comment allowed (same limit as the database)
    const MAX_LENGTH = 1000;

    // Save a new comment, returns its id
    public static function create($imageId, $userId, $body)
    {
        // PREPARE(): PDO, PREPARES AN SQL QUERY WITH "?" PLACEHOLDERS (BLOCKS SQL INJECTION)
        $query = Database::get()->prepare(
            'INSERT INTO comments (image_id, user_id, body) VALUES (?, ?, ?) RETURNING id'
        );
        // EXECUTE(): PDO, RUNS THE QUERY, REPLACING EACH "?" WITH A VALUE
        $query->execute([$imageId, $userId, $body]);
        // FETCHCOLUMN(): PDO, RETURNS THE FIRST COLUMN OF THE RESULT (HERE THE NEW ID)
        return $query->fetchColumn();
    }

    // All comments of a picture, oldest first, with the name of who wrote them
    public static function findByImage($imageId)
    {
        // JOIN: SQL, ADDS THE MATCHING USER ROW TO EACH COMMENT (TO GET THE USERNAME)
        $query = Database::get()->prepare(
            'SELECT comments.*, users.username
             FROM comments JOIN users ON users.id = comments.user_id
             WHERE comments.image_id = ?
             ORDER BY comments.created_at, comments.id'
        );
        $query->execute([$imageId]);
        // FETCHALL(): PDO, RETURNS ALL ROWS AS AN ARRAY
        return $query->fetchAll();
    }
}
