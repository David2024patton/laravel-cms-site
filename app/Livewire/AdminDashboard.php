<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Page;
use Illuminate\Support\Facades\DB;

class AdminDashboard extends Component
{
    public $totalPages = 0;
    public $publishedPages = 0;
    public $draftPages = 0;
    public $recentPages = [];
    public $stats = [];

    public function mount()
    {
        $this->loadStats();
        $this->loadRecentPages();
    }

    public function render()
    {
        return view('livewire.admin-dashboard')
            ->layout('layouts.admin');
    }

    private function loadStats()
    {
        $this->totalPages = Page::count();
        $this->publishedPages = Page::where('status', 'published')->count();
        $this->draftPages = Page::where('status', 'draft')->count();
        
        $this->stats = [
            'total_pages' => $this->totalPages,
            'published_pages' => $this->publishedPages,
            'draft_pages' => $this->draftPages,
            'total_views' => Page::sum('views') ?? 0,
        ];
    }

    private function loadRecentPages()
    {
        $this->recentPages = Page::latest()
            ->limit(5)
            ->get()
            ->map(function ($page) {
                return [
                    'id' => $page->id,
                    'title' => $page->title,
                    'slug' => $page->slug,
                    'status' => $page->status ?? 'draft',
                    'updated_at' => $page->updated_at,
                    'views' => $page->views ?? 0,
                ];
            });
    }

    public function refreshStats()
    {
        $this->loadStats();
        $this->loadRecentPages();
    }
}