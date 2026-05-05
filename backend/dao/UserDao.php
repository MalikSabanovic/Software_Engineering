<?php
require_once 'BaseDao.php';

class UserDao extends BaseDao {
    public function __construct() {
        parent::__construct("users"); 
    }

    // Register normal user (reuses insert)
    public function registerUser($name, $surname, $username, $password, $role = 'user') {
        return $this->insert([
            'name' => $name,
            'surname' => $surname,
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }


    // Get all instructors
    public function getAllInstructors() {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE role = 'instructor'");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get users by role
    public function getUsersByRole($role) {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE role = :role");
        $stmt->bindParam(':role', $role);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
