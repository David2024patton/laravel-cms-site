<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Display the bronze checkout page.
     *
     * @return \Illuminate\View\View
     */
    public function bronze()
    {
        return view('pages.bronze-checkout');
    }

    /**
     * Display the silver checkout page.
     *
     * @return \Illuminate\View\View
     */
    public function silver()
    {
        return view('pages.silver-checkout');
    }

    /**
     * Display the gold checkout page.
     *
     * @return \Illuminate\View\View
     */
    public function gold()
    {
        return view('pages.gold-checkout');
    }

    /**
     * Display the platinum checkout page.
     *
     * @return \Illuminate\View\View
     */
    public function platinum()
    {
        return view('pages.platinum-checkout');
    }
}





