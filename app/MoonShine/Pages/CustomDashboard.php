<?php

namespace App\MoonShine\Pages;

use MoonShine\Laravel\Pages\Page;

class CustomDashboard extends Page
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        return redirect()->route('admin.dashboard');
    }
}
