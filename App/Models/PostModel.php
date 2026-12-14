<?php

declare(strict_types=1);

namespace App\Models;

use App\Libraries\Database;

class PostModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getPosts()
    {
        $this->db->query('SELECT Users.name, Posts.id, Posts.title, Posts.body, Posts.created_at FROM posts LEFT JOIN users ON Posts.user_id = Users.id ORDER BY Posts.created_at DESC');
        return $this->db->resultSet();
    }

    public function addPost(int $userId, string $title, string $body): bool
    {
        $this->db->query(
            'INSERT INTO posts (user_id, title, body)
             VALUES (:user_id, :title, :body)'
        );
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':title', $title);
        $this->db->bind(':body', $body);

        return $this->db->execute();
    }
}
