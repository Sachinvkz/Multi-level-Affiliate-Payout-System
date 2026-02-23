<?php
require_once 'database.php';

class User {
    private $db;
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function create($name, $email, $parent_id = null) {

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        $query = $this->db->prepare("
            INSERT INTO users (name, email, parent_id)
            VALUES (:name, :email, :parent_id)
        ");

        $query->execute([
            ':name' => htmlspecialchars($name),
            ':email' => $email,
            ':parent_id' => $parent_id
        ]);

        return $this->db->lastInsertId();
    }
}