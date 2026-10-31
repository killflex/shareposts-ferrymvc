<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Controller;

class PagesController extends Controller
{

    public function __construct() {}

    public function index()
    {

        echo $this->view('pages/index', [
            'title' => 'SharePosts',
            'description' => 'Simple social network built on the FerryMVC PHP framework',
        ]);
    }

    public function about()
    {
        echo $this->view('pages/about', [
            'title' => 'About Us',
            'description' => 'App to share posts with other users',
        ]);
    }
}
