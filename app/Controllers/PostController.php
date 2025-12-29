<?php
namespace App\Controllers;

use App\Models\Post;
use App\Core\Session;

class PostController {
public function createPost() {
    if (!isset($_SESSION['user']['id'])) {
        header('Location: /login');
        exit;
}
    $user_id = $_SESSION['user']['id'];
    $content = $_POST['content'] ?? '';
    $image = $_FILES['image'] ?? null;
    $imagePath = null;
    if ($image && $image['error'] === 0) {
        if (!is_dir('uploads')) {mkdir('uploads', 0777, true);
        }
            $imagePath = 'uploads/' . time() . '-' . basename($image['name']);
            move_uploaded_file($image['tmp_name'], $imagePath);
        }
        Post::create($user_id, $content, $imagePath);
        Session::set('success', 'Your post has been created successfully!');
        
        header('Location: /dashboard');
        exit;
    }

    public function dashboard() {
        $posts = Post::getAllPosts();
        $this->view('dashboard.php', ['posts' => $posts]);
    }

    private function view($view, $data = []) {
        extract($data);
        $viewPath = __DIR__ . '/../Views/' . $view;
        
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            die("View file not found: " . $view);
        }
    }
}