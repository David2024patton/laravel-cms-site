<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Admin Dashboard - Patriot Pest Control</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }
        .page-builder-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .page-card {
            transition: all 0.3s ease;
        }
        .page-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        /* Sticky sidebar styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 16rem; /* 256px */
            z-index: 50;
            overflow-y: auto;
        }
        
        .main-content {
            margin-left: 16rem; /* 256px - same as sidebar width */
            min-height: 100vh;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .main-content.sidebar-open {
                margin-left: 16rem;
            }
        }
        
        /* Responsive grid adjustments */
        @media (max-width: 1024px) {
            .grid-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 640px) {
            .grid-cols-4 {
                grid-template-columns: 1fr;
            }
            .grid-cols-1.md\\:grid-cols-3 {
                grid-template-columns: 1fr;
            }
            .lg\\:grid-cols-3 {
                grid-template-columns: 1fr;
            }
            .lg\\:col-span-2 {
                grid-column: span 1;
            }
        }
        
        /* Responsive cards */
        @media (max-width: 768px) {
            .page-overview-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .page-overview-card .actions {
                margin-top: 0.5rem;
                margin-left: 0;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="sidebar bg-gray-900" id="sidebar">
        <div class="flex items-center justify-center h-16 bg-gray-800">
            <h1 class="text-xl font-bold text-white">Patriot Pest Control</h1>
        </div>
        
        <nav class="mt-8">
            <div class="px-4 space-y-2">
                <a href="/admin/dashboard" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="/admin/pages" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                    <i class="fas fa-file-alt mr-3"></i>
                    Pages
                </a>
                <a href="/admin/page-builder" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                    <i class="fas fa-puzzle-piece mr-3"></i>
                    Page Builder
                </a>
                <a href="/admin/settings" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                    <i class="fas fa-cog mr-3"></i>
                    Settings
                </a>
                <a href="/admin/logout" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-lg">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    Logout
                </a>
            </div>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center justify-between px-6 py-4">
                <div class="flex items-center">
                    <button id="sidebar-toggle" class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="ml-4 text-2xl font-semibold text-gray-800">Dashboard</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute right-3 top-3 text-gray-400"></i>
                    </div>
                    <div class="flex items-center space-x-2">
                        <img src="https://via.placeholder.com/40x40" alt="Profile" class="w-8 h-8 rounded-full">
                        <span class="text-sm font-medium text-gray-700">Admin User</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <main class="p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-file-alt text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Total Pages</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $totalPages ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Active Pages</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $activePages ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-edit text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Draft Pages</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $draftPages ?? 0 }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                            <i class="fas fa-eye text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-600">Page Views</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ $pageViews ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <a href="/admin/pages" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                            <i class="fas fa-file-alt text-blue-600 mr-3"></i>
                            <span class="text-blue-800 font-medium">Manage Pages</span>
                        </a>
                        <a href="/admin/page-builder" class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                            <i class="fas fa-puzzle-piece text-green-600 mr-3"></i>
                            <span class="text-green-800 font-medium">Page Builder</span>
                        </a>
                        <a href="/admin/resource/page-resource/form-page" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                            <i class="fas fa-plus text-purple-600 mr-3"></i>
                            <span class="text-purple-800 font-medium">Create New Page</span>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Activity</h3>
                    <div class="space-y-3">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-green-500 mr-2 text-xs"></i>
                            <span>Home page updated</span>
                            <span class="ml-auto">2 hours ago</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-blue-500 mr-2 text-xs"></i>
                            <span>About page created</span>
                            <span class="ml-auto">1 day ago</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-circle text-yellow-500 mr-2 text-xs"></i>
                            <span>Services page modified</span>
                            <span class="ml-auto">2 days ago</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pages Overview -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Pages Overview</h3>
                        <a href="/admin/pages" class="text-blue-600 hover:text-blue-800 font-medium">View All</a>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($recentPages ?? [] as $page)
                            <div class="page-card bg-gray-50 rounded-lg p-4 border border-gray-200">
                                <div class="flex items-start justify-between mb-3">
                                    <h4 class="font-semibold text-gray-900">{{ $page->title }}</h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $page->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $page->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">{{ $page->slug }}</p>
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.page-builder', $page->id) }}" class="flex-1 bg-blue-600 text-white text-center px-3 py-2 rounded text-sm hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-puzzle-piece mr-1"></i>
                                        Page Builder
                                    </a>
                                    <a href="/admin/resource/page-resource/detail-page/{{ $page->id }}" class="px-3 py-2 border border-gray-300 rounded text-sm hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="/admin/resource/page-resource/form-page/{{ $page->id }}" class="px-3 py-2 border border-gray-300 rounded text-sm hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-8">
                                <i class="fas fa-file-alt text-4xl text-gray-400 mb-4"></i>
                                <h4 class="text-lg font-medium text-gray-900 mb-2">No pages found</h4>
                                <p class="text-gray-500 mb-4">Create your first page to get started</p>
                                <a href="/admin/resource/page-resource/form-page" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    Create New Page
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Sidebar toggle functionality
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.querySelector('.main-content');
            
            if (window.innerWidth <= 768) {
                // Mobile behavior
                sidebar.classList.toggle('open');
                main.classList.toggle('sidebar-open');
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.querySelector('.main-content');
            
            if (window.innerWidth > 768) {
                // Desktop - always show sidebar
                sidebar.classList.remove('open');
                main.classList.remove('sidebar-open');
            } else {
                // Mobile - hide sidebar by default
                sidebar.classList.remove('open');
                main.classList.remove('sidebar-open');
            }
        });

        // Initialize mobile behavior on page load
        if (window.innerWidth <= 768) {
            const sidebar = document.getElementById('sidebar');
            const main = document.querySelector('.main-content');
            sidebar.classList.remove('open');
            main.classList.remove('sidebar-open');
        }
    </script>
</body>
</html>
