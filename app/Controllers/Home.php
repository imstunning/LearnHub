<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        helper('url');
        return view('frontend/landing', ['title' => 'LearnHub — Little explorers, endless possibilities.']);
    }
}
