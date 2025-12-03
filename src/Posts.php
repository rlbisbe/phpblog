<?php

namespace PhpBlog;

class Posts
{
    private $db;

    public function __construct(Database $db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        return $this->db->fetchAll('SELECT * FROM posts');
    }

    public function add($title, $text)
    {
        $this->db->execute(
            'INSERT INTO posts (title, text) VALUES (:title, :text)',
            [
                ':title' => $title,
                ':text' => $text
            ]
        );
    }
}
