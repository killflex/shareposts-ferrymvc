<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Controller;

class PagesController extends Controller
{

    public function __construct() {}

    public function index()
    {
        $data = [
            'title' => 'SharePosts',
            'description' => 'Simple social network built on the FerryMVC PHP framework',
        ];

        echo $this->view('pages/index', $data);
    }

    public function about()
    {
        $data = [
            'title' => 'About Us',
            'description' => 'App to share posts with other users',
        ];

        echo $this->view('pages/about', $data);
    }
}
