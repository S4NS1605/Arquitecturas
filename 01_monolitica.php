<?php
class BlogApp {
    private PDO $db;

    public function __construct() {
        $this->db = new PDO("mysql:host=localhost;dbname=blog", "root", "");
    }

    public function createPost($title, $body) {
        if(empty($title)) {
            echo "El título es obligatorio";
            return;
        }

        if(strlen($title) > 100) {
            echo "El título es muy largo";
            return;
        }

        $sql = "INSERT INTO posts(title, body) VALUES(?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$title, $body]);
    }

    public function deletePost($id) {
        $sql = "DELETE FROM posts WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>