<?php
namespace App\Models;

use App\Core\Database;

class Post {

public static function create($user_id, $content, $imagePath) {
    $db = Database::getInstance();
    $query = "INSERT INTO posts (user_id, content, image) VALUES (:user_id, :content, :image)";
    $stmt = $db->prepare($query);
    $stmt->execute([':user_id' => $user_id,':content' => $content,':image' => $imagePath]);
}
public static function getAllPosts() {
    $db = Database::getInstance();
    $query = "SELECT * FROM posts ORDER BY created_at DESC";
    $stmt = $db->query($query);
return $stmt->fetchAll();
}
}

