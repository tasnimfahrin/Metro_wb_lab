<?php
namespace App\Models;

use App\Core\Database;
use PDO;
use Exception;

class User {
public static function findByEmail($email) {
    $db = Database::getInstance();
    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->execute(['email' => $email]);
return $stmt->fetch(PDO::FETCH_ASSOC);
}
public static function create($name, $email, $password) {
    $db = Database::getInstance();
        if (self::findByEmail($email)) {throw new Exception("Email is already registered. Please use a different email address.");}
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $query = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        $stmt = $db->prepare($query);
        return $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);
    }
}