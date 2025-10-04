<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display the admin login page.
     *
     * @return \Illuminate\View\View
     */
    public function adminLogin()
    {
        return view('pages.admin-login');
    }

    /**
     * Display the admin dashboard page.
     *
     * @return \Illuminate\View\View
     */
    public function adminDashboard()
    {
        return view('pages.admin-dashboard');
    }

    /**
     * Display the privacy policy page.
     *
     * @return \Illuminate\View\View
     */
    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    /**
     * Display the terms of use page.
     *
     * @return \Illuminate\View\View
     */
    public function termsOfUse()
    {
        return view('pages.terms-of-use');
    }

    /**
     * Display the sitemap page.
     *
     * @return \Illuminate\View\View
     */
    public function sitemap()
    {
        return view('pages.sitemap');
    }
}





