<?php

class Like
{
    public static function exists(int $userId, int $imageId)
    {
        $query = Database::get()->prepare('SELECT 1 FROM likes WHERE user_id = ? AND image_id = ?');
        $query->execute([$userId, $imageId]);
        return $query->fetch() !== false;
    }

    public static function toggle(int $userId, int $imageId)
    {
        if (self::exists($userId, $imageId)) {
            $query = Database::get()->prepare('DELETE FROM likes WHERE user_id = ? AND image_id = ?');
            $query->execute([$userId, $imageId]);
            return;
        }

        $query = Database::get()->prepare(
            'INSERT INTO likes (user_id, image_id) VALUES (?, ?) ON CONFLICT DO NOTHING'
        );
        $query->execute([$userId, $imageId]);
    }
}
