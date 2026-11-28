<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('layouts/site_header')
            . view('layouts/site_sider')
            . view('home')
            . view('layouts/site_footer');
    }
}
