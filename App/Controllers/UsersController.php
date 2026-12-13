<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Controller;
use App\Models\UserModel;

class UsersController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = $this->model('UserModel');
    }

    public function index()
    {
        echo $this->view('users/index');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo 'Invalid request';
            return;
        }

        logoutUser();
        redirect('users/login');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $data = [
                'name' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => '',
                'csrf_token' => $this->generateCsrfToken()
            ];

            echo $this->view('users/register', $data);
            return;
        }

        if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo 'Invalid request';
            return;
        }

        // Sanitize only string fields - NOT password
        $data = [
            'name' => $this->sanitizeString($_POST['name'] ?? ''),
            'email' => $this->sanitizeEmail($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '', // Don't sanitize - will be hashed
            'confirm_password' => $_POST['confirm_password'] ?? '',
            'name_err' => '',
            'email_err' => '',
            'password_err' => '',
            'confirm_password_err' => ''
        ];

        // Validation
        $valid = true;

        if (empty($data['name'])) {
            $data['name_err'] = 'Name is required';
            $valid = false;
        }

        if (empty($data['email'])) {
            $data['email_err'] = 'Email is required';
            $valid = false;
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $data['email_err'] = 'Valid email is required';
            $valid = false;
        } elseif ($this->userModel->findUserByEmail($data['email'])) {
            $data['email_err'] = 'Email is already used';
            $valid = false;
        }

        if (strlen($data['password']) < 8) {
            $data['password_err'] = 'Password must be at least 8 characters';
            $valid = false;
        }

        if ($data['password'] !== $data['confirm_password']) {
            $data['confirm_password_err'] = 'Passwords do not match';
            $valid = false;
        }

        if (!$valid) {
            $data['csrf_token'] = $this->generateCsrfToken();
            echo $this->view('users/register', $data);
            return;
        }

        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

        if (!$this->userModel->register($data['name'], $data['email'], $hashedPassword)) {
            $data['email_err'] = 'Could not create account. Try again.';
            $data['csrf_token'] = $this->generateCsrfToken();
            echo $this->view('users/register', $data);
            return;
        }

        flash('register_success', 'You are now registered. Please log in');
        redirect('users/login');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => '',
                'csrf_token' => $this->generateCsrfToken()
            ];

            echo $this->view('users/login', $data);
            return;
        }

        if (!$this->validateCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo 'Invalid request';
            return;
        }

        $data = [
            'email' => $this->sanitizeEmail($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'email_err' => '',
            'password_err' => ''
        ];

        $valid = true;

        if (empty($data['email'])) {
            $data['email_err'] = 'Email is required';
            $valid = false;
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $data['email_err'] = 'Valid email is required';
            $valid = false;
        }

        if (empty($data['password'])) {
            $data['password_err'] = 'Password is required';
            $valid = false;
        }

        if (!$valid) {
            $data['csrf_token'] = $this->generateCsrfToken();
            echo $this->view('users/login', $data);
            return;
        }

        $user = $this->userModel->login($data['email'], $data['password']);

        if ($user === null) {
            $data['login_err'] = 'Invalid email or password';
            $data['csrf_token'] = $this->generateCsrfToken();

            echo $this->view('users/login', $data);
            return;
        }

        session_regenerate_id(true);

        loginUser((int) $user->id, $user->name, $user->email);

        flash('login_success', 'Welcome Back');
        redirect();
    }

    private function sanitizeString(string $value): string
    {
        return trim($value);
    }

    private function sanitizeEmail(string $value): string
    {
        return trim($value);
    }

    private function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    private function validateCsrf(string $token): bool
    {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
