<?php

class Image
{
    const WIDTH  = 640;
    const HEIGHT = 480;

    public static function overlays()
    {
        $files = glob(PUBLIC_DIR . '/overlays/*.png');

        $names = [];
        foreach ($files as $file) {
            $names[] = basename($file);
        }
        return $names;
    }

    public static function create(int $userId, string $filename)
    {
        $query = Database::get()->prepare(
            'INSERT INTO images (user_id, filename) VALUES (?, ?) RETURNING id'
        );
        $query->execute([$userId, $filename]);
        return $query->fetchColumn();
    }

    public static function findById(int $id)
    {
        $query = Database::get()->prepare('SELECT * FROM images WHERE id = ?');
        $query->execute([$id]);
        return $query->fetch();
    }

    public static function findByUser(int $userId)
    {
        $query = Database::get()->prepare(
            'SELECT * FROM images WHERE user_id = ? ORDER BY created_at DESC'
        );
        $query->execute([$userId]);
        return $query->fetchAll();
    }

    public static function countAll()
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM images')->fetchColumn();
    }

    public static function page(int $limit, int $offset, int $userId)
    {
        $query = Database::get()->prepare(
            'SELECT images.*, users.username,
                    TO_CHAR(images.created_at, \'Mon FMDD, YYYY\') AS created_date,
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

    public static function delete(int $id)
    {
        $query = Database::get()->prepare('DELETE FROM images WHERE id = ?');
        $query->execute([$id]);
    }
}
