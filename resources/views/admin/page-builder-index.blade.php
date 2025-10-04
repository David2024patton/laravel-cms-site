<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Builder - Select Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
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
        
        .page-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .page-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                <a href="{{ route('admin.pages.index') }}" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                    <i class="fas fa-file-alt mr-3"></i>
                    Pages
                </a>
                <a href="{{ route('admin.page-builder.index') }}" class="flex items-center px-4 py-2 bg-gray-700 text-white rounded-md">
                    <i class="fas fa-paint-brush mr-3"></i>
                    Page Builder
                </a>
                <a href="/admin/settings" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
                    <i class="fas fa-cog mr-3"></i>
                    Settings
                </a>
            </div>
            
            <div class="absolute bottom-0 w-full p-4">
                <a href="/admin/logout" class="flex items-center px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white rounded-md">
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
                    <button id="sidebar-toggle" class="text-gray-500 hover:text-gray-700 focus:outline-none mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-2xl font-semibold text-gray-800">Page Builder</h2>
                </div>
                <div class="flex items-center">
                    <div class="relative mr-4">
                        <input type="text" placeholder="Search pages..." class="pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                    <div class="flex items-center">
                        <img src="https://via.placeholder.com/40" alt="Profile" class="w-10 h-10 rounded-full mr-2">
                        <span class="text-gray-800 font-medium">Admin User</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Page Builder</h1>
                    <p class="text-xl text-gray-600">Select a page to start building with our drag-and-drop editor</p>
                </div>

                <!-- Pages Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($pages as $page)
                        <div class="page-card bg-white rounded-lg shadow-md p-6 border border-gray-200">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-xl font-semibold text-gray-900">{{ $page->title }}</h3>
                                <span class="px-2 py-1 text-xs font-medium rounded-full {{ $page->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $page->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            
                            <div class="mb-4">
                                <p class="text-sm text-gray-500 mb-2">
                                    <strong>Slug:</strong> {{ $page->slug }}
                                </p>
                                <p class="text-sm text-gray-500">
                                    <strong>Template:</strong> {{ ucfirst($page->template) }}
                                </p>
                            </div>
                            
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.page-builder', $page->id) }}" 
                                   class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors text-center">
                                    <i class="fas fa-paint-brush mr-2"></i>
                                    Build Page
                                </a>
                                <a href="{{ url('/' . $page->slug) }}" 
                                   target="_blank"
                                   class="px-3 py-2 text-blue-600 hover:text-blue-900 border border-blue-300 rounded-md" title="View Live Page">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <a href="{{ route('admin.page-builder', $page->id) }}" 
                                   class="px-3 py-2 text-gray-600 hover:text-gray-900 border border-gray-300 rounded-md" title="Edit Page">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12">
                            <i class="fas fa-file-alt text-6xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No pages found</h3>
                            <p class="text-gray-500 mb-4">Create your first page to get started with the page builder.</p>
                            <a href="{{ route('admin.pages.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                                Create New Page
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- Quick Actions -->
                <div class="mt-12 text-center">
                    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="flex justify-center space-x-4">
                            <a href="{{ route('admin.pages.index') }}" class="bg-green-600 text-white px-6 py-2 rounded-md hover:bg-green-700 transition-colors">
                                <i class="fas fa-plus mr-2"></i>
                                Create New Page
                            </a>
                            <a href="{{ route('admin.pages.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition-colors">
                                <i class="fas fa-list mr-2"></i>
                                Manage Pages
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition-colors">
                                <i class="fas fa-tachometer-alt mr-2"></i>
                                Dashboard
                            </a>
                        </div>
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