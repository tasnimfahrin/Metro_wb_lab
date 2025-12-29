<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class AuthController extends Controller {

    public function showLogin() {
        $this->view('auth/login.php');
    }

    public function showRegister() {
        $this->view('auth/register.php');
    }

    public function register() {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Invalid email.';
            header('Location: /register');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Password must be 6 characters.';
            header('Location: /register');
            exit;
        }

        if (User::findByEmail($email)) {
            $_SESSION['error'] = 'Email already registered.';
            header('Location: /register');
            exit;
        }

        $hashed = password_hash($password, PASSWORD_BCRYPT);
        User::create($name, $email, $hashed);

        header('Location: /login');
        exit;
    }

    public function login() {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = User::findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email']
            ];
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['error'] = 'Invalid credentials';
        header('Location: /login');
        exit;
    }

    public function logout() {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
