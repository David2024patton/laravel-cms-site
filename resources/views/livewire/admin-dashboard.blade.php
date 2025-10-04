<div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="mt-1 text-sm text-gray-600">Welcome to your page builder dashboard</p>
                </div>
                <div class="flex space-x-3">
                    <button wire:click="refreshStats" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <a href="{{ route('admin.pages.index') }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>New Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Pages -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-file-alt text-2xl text-blue-600"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Pages</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $totalPages }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Published Pages -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-2xl text-green-600"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Published</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $publishedPages }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Draft Pages -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-edit text-2xl text-yellow-600"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Drafts</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $draftPages }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Views -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-eye text-2xl text-purple-600"></i>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Views</dt>
                                <dd class="text-lg font-medium text-gray-900">{{ $stats['total_views'] ?? 0 }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Quick Actions -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.page-builder', 'sandbox/new') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-magic text-blue-600 text-xl mr-3"></i>
                            <div>
                                <div class="font-medium text-gray-900">Page Builder</div>
                                <div class="text-sm text-gray-600">Build pages visually</div>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.pages.index') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-list text-green-600 text-xl mr-3"></i>
                            <div>
                                <div class="font-medium text-gray-900">Manage Pages</div>
                                <div class="text-sm text-gray-600">View all pages</div>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.pages.create') }}" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-plus text-purple-600 text-xl mr-3"></i>
                            <div>
                                <div class="font-medium text-gray-900">New Page</div>
                                <div class="text-sm text-gray-600">Create new page</div>
                            </div>
                        </a>
                        
                        <a href="{{ url('/') }}" target="_blank" 
                           class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <i class="fas fa-external-link-alt text-orange-600 text-xl mr-3"></i>
                            <div>
                                <div class="font-medium text-gray-900">View Site</div>
                                <div class="text-sm text-gray-600">Open website</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Pages -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Pages</h3>
                    <div class="space-y-3">
                        @forelse($recentPages as $page)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">{{ $page['title'] }}</div>
                                    <div class="text-sm text-gray-600">{{ $page['slug'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $page['updated_at']->diffForHumans() }}</div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $page['status'] === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ ucfirst($page['status']) }}
                                    </span>
                                    <a href="{{ route('admin.page-builder', $page['id']) }}" 
                                       class="text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-file-alt text-4xl mb-2"></i>
                                <div>No pages yet</div>
                                <a href="{{ route('admin.pages.create') }}" class="text-blue-600 hover:text-blue-800">
                                    Create your first page
                                </a>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Builder Features -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Page Builder Features</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 mb-3">
                            <i class="fas fa-mouse-pointer text-blue-600 text-xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Drag & Drop</h4>
                        <p class="text-sm text-gray-600">Intuitive drag-and-drop interface for building pages visually</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-green-100 mb-3">
                            <i class="fas fa-eye text-green-600 text-xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Live Preview</h4>
                        <p class="text-sm text-gray-600">See your changes in real-time as you build</p>
                    </div>
                    
                    <div class="text-center">
                        <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-md bg-purple-100 mb-3">
                            <i class="fas fa-robot text-purple-600 text-xl"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-900 mb-2">AI Features</h4>
                        <p class="text-sm text-gray-600">AI-powered content generation and optimization</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@livewireScripts