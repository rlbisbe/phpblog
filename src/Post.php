<?php

namespace PhpBlog;

class Post
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAllPosts()
    {
        $stmt = $this->db->query("SELECT * FROM posts ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public function addPost($title, $text)
    {
        if (empty($title) || empty($text)) {
            throw new \InvalidArgumentException("Title and text cannot be empty.");
        }

        $title = $this->sanitize($title);
        $text = $this->sanitize($text);

        $this->db->query(
            "INSERT INTO posts (title, text) VALUES (:title, :text)",
            [
                ':title' => $title,
                ':text' => $text
            ]
        );

        return true;
    }

    private function sanitize($input)
    {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }

    public function getPostById($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException("Invalid post ID.");
        }

        $stmt = $this->db->query(
            "SELECT * FROM posts WHERE id = :id",
            [':id' => $id]
        );
        return $stmt->fetch();
    }
}
