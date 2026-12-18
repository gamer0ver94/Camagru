<?php

class Comment
{
    const MAX_LENGTH = 1000;

    public static function create(int $imageId, int $userId, string $body)
    {
        $query = Database::get()->prepare(
            'INSERT INTO comments (image_id, user_id, body) VALUES (?, ?, ?) RETURNING id'
        );
        $query->execute([$imageId, $userId, $body]);
        return $query->fetchColumn();
    }

    public static function findByImage(int $imageId)
    {
        $query = Database::get()->prepare(
            'SELECT comments.*, users.username
             FROM comments JOIN users ON users.id = comments.user_id
             WHERE comments.image_id = ?
             ORDER BY comments.created_at, comments.id'
        );
        $query->execute([$imageId]);
        return $query->fetchAll();
    }
}
