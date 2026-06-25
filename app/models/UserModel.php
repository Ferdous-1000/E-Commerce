<?php
/*
 * User Model Layer
 * Manages database operations relating to customer accounts & administration
 */
class UserModel {
    private $db;

    public function __construct() {
        // Instantiate our secure core PDO wrapper class
        $this->db = new Database();
    }

    // Register a brand new client account
    public function register($name, $email, $username, $password) {
        $this->db->query("INSERT INTO users (name, email, username, password, role) VALUES (:name, :email, :username, :password, 'Customer')");
        
        // Bind parameters safely to block SQL injection attempts
        $this->db->bind(':name', $name);
        $this->db->bind(':email', $email);
        $this->db->bind(':username', $username);
        $this->db->bind(':password', $password); // This must be pre-hashed in your controller
        
        return $this->db->execute();
    }

    // Look up user data by username to execute secure authorization checks
    public function findUserByUsername($username) {
        $this->db->query("SELECT * FROM users WHERE username = :username");
        $this->db->bind(':username', $username);
        
        return $this->db->single();
    }

    // Check if an email address is already bound to an active profile record
    public function checkEmailExists($email) {
        $this->db->query("SELECT id FROM users WHERE email = :email");
        $this->db->bind(':email', $email);
        $this->db->single();
        
        return $this->db->rowCount() > 0;
    }

    // Check if a username is already occupied
    public function checkUsernameExists($username) {
        $this->db->query("SELECT id FROM users WHERE username = :username");
        $this->db->bind(':username', $username);
        $this->db->single();
        
        return $this->db->rowCount() > 0;
    }

    // Retrieve unique single profile properties using a specific primary key index
    public function getUserById($id) {
        $this->db->query("SELECT id, name, email, username, role, avatar, created_at FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }

    // Update avatar file reference path inside profile properties
    public function updateAvatar($id, $avatarPath) {
        $this->db->query("UPDATE users SET avatar = :avatar WHERE id = :id");
        $this->db->bind(':avatar', $avatarPath);
        $this->db->bind(':id', $id);
        
        return $this->db->execute();
    }
}