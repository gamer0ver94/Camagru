<?php
// Image model: database queries about pictures, and the list of overlays.

class Image
{
    // Size of every final picture (4:3, like most webcams)
    const WIDTH  = 640;
    const HEIGHT = 480;

    // Names of the overlay files in public/overlays (e.g. ['frame.png', 'hat.png'])
    public static function overlays()
    {
        // GLOB(): LISTS THE FILES MATCHING A PATTERN (HERE ALL .PNG FILES)
        $files = glob(PUBLIC_DIR . '/overlays/*.png');

        // ARRAY_MAP(): RUNS A FUNCTION ON EACH ITEM OF AN ARRAY
        // BASENAME(): KEEPS ONLY THE FILE NAME ("/a/b/hat.png" -> "hat.png")
        return array_map('basename', $files);
    }

    // Save a new picture, returns its id
    public static function create($userId, $filename)
    {
        // PREPARE(): PDO, PREPARES AN SQL QUERY WITH "?" PLACEHOLDERS (BLOCKS SQL INJECTION)
        $query = Database::get()->prepare(
            'INSERT INTO images (user_id, filename) VALUES (?, ?) RETURNING id'
        );
        // EXECUTE(): PDO, RUNS THE QUERY, REPLACING EACH "?" WITH A VALUE
        $query->execute([$userId, $filename]);
        // FETCHCOLUMN(): PDO, RETURNS THE FIRST COLUMN OF THE RESULT (HERE THE NEW ID)
        return $query->fetchColumn();
    }

    // One picture by id (array, or false if not found)
    public static function findById($id)
    {
        $query = Database::get()->prepare('SELECT * FROM images WHERE id = ?');
        $query->execute([$id]);
        // FETCH(): PDO, RETURNS ONE ROW (OR FALSE IF THERE IS NONE)
        return $query->fetch();
    }

    // All pictures of one user, newest first
    public static function findByUser($userId)
    {
        $query = Database::get()->prepare(
            'SELECT * FROM images WHERE user_id = ? ORDER BY created_at DESC'
        );
        $query->execute([$userId]);
        // FETCHALL(): PDO, RETURNS ALL ROWS AS AN ARRAY
        return $query->fetchAll();
    }

    // Number of pictures of all users (to know how many gallery pages there are)
    public static function countAll()
    {
        // QUERY(): PDO, RUNS AN SQL QUERY WITHOUT VALUES FROM THE USER
        // COUNT(*): SQL, NUMBER OF ROWS
        return (int) Database::get()->query('SELECT COUNT(*) FROM images')->fetchColumn();
    }

    // One gallery page: pictures of all users, newest first.
    // Each row also has: username (author), like_count, and liked (did $userId like it?)
    public static function page($limit, $offset, $userId)
    {
        // JOIN: SQL, ADDS THE AUTHOR'S ROW TO EACH PICTURE
        // (SELECT COUNT(*) ...): SQL SUB-QUERY, COUNTS THE LIKES OF EACH PICTURE
        // EXISTS(...): SQL, TRUE IF THE SUB-QUERY FINDS AT LEAST ONE ROW
        // LIMIT / OFFSET: SQL, TAKE $LIMIT ROWS AFTER SKIPPING $OFFSET ROWS
        $query = Database::get()->prepare(
            'SELECT images.*, users.username,
                    (SELECT COUNT(*) FROM likes WHERE likes.image_id = images.id) AS like_count,
                    EXISTS (SELECT 1 FROM likes
                            WHERE likes.image_id = images.id AND likes.user_id = ?) AS liked
             FROM images JOIN users ON users.id = images.user_id
             ORDER BY images.created_at DESC, images.id DESC
             LIMIT ? OFFSET ?'
        );
        $query->execute([$userId, $limit, $offset]);
        return $query->fetchAll();
    }

    // Delete a picture from the database (likes and comments go with it: ON DELETE CASCADE)
    public static function delete($id)
    {
        $query = Database::get()->prepare('DELETE FROM images WHERE id = ?');
        $query->execute([$id]);
    }
}
