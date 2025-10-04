<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get page statistics
        $totalPages = Page::count();
        $activePages = Page::where('is_active', true)->count();
        $draftPages = Page::where('is_active', false)->count();
        
        // Get recent pages (last 6)
        $recentPages = Page::orderBy('updated_at', 'desc')
            ->limit(6)
            ->get(['id', 'title', 'slug', 'is_active', 'updated_at']);

        // Mock page views (you can implement real analytics later)
        $pageViews = rand(1000, 5000);

        return view('admin.dashboard', compact(
            'totalPages',
            'activePages', 
            'draftPages',
            'recentPages',
            'pageViews'
        ));
    }
}
