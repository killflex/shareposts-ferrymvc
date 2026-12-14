<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Controller;
use App\Models\PostModel;

class PostsController extends Controller
{
    private PostModel $postModel;

    public function __construct()
    {
        if (!isLoggedIn()) {
            redirect('users/login');
        }

        $this->postModel = $this->model('PostModel');
    }

    public function index(): void
    {
        $posts = $this->postModel->getPosts();

        $data = [
            'posts' => $posts
        ];

        echo $this->view('posts/index', $data);
    }

    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $data = [
                'title' => '',
                'body' => '',
                'title_err' => '',
                'body_err' => '',
                'csrf_token' => generateCsrfToken()
            ];
            echo $this->view('posts/add', $data);
            return;
        }

        if (!validateCsrf($_POST['csrf_token'] ?? '')) {
            http_response_code(403);
            echo 'Invalid request';
            return;
        }

        $data = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'body' => trim((string) ($_POST['body'] ?? '')),
            'title_err' => '',
            'body_err' => '',
        ];

        $valid = true;

        if (empty($data['title'])) {
            $data['title_err'] = 'Title is required';
            $valid = false;
        }

        if (empty($data['body'])) {
            $data['body_err'] = 'Body is required';
            $valid = false;
        }

        if (!$valid) {
            $data['csrf_token'] = generateCsrfToken();
            echo $this->view('posts/add', $data);
            return;
        }

        if (!$this->postModel->addPost(
            (int) $_SESSION['user_id'],
            $data['title'],
            $data['body']
        )) {
            $data['body_err'] = 'Could not add a post. Please try again';
            $data['csrf_token'] = generateCsrfToken();
            echo $this->view('posts/add', $data);
            return;
        }
        flash('addpost_success', 'Post published successfully');
        redirect('posts');
    }
}
