<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PricesController extends Controller
{
    /**
     * Display the prices page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('pages.prices');
    }
}





