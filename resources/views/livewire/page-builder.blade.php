<div class="min-h-screen bg-gray-100">
    <!-- Top Toolbar -->
    <div class="bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <!-- Undo/Redo -->
                <button wire:click="undo" class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded">
                    <i class="fas fa-undo"></i>
                </button>
                <button wire:click="redo" class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded">
                    <i class="fas fa-redo"></i>
                </button>
                
                <!-- Device Views -->
                <div class="flex items-center space-x-2">
                    <button wire:click="setDeviceView('desktop')" 
                            class="p-2 {{ $deviceView === 'desktop' ? 'bg-blue-100 text-blue-600' : 'text-gray-600 hover:text-gray-900' }} rounded">
                        <i class="fas fa-desktop"></i>
                    </button>
                    <button wire:click="setDeviceView('tablet')" 
                            class="p-2 {{ $deviceView === 'tablet' ? 'bg-blue-100 text-blue-600' : 'text-gray-600 hover:text-gray-900' }} rounded">
                        <i class="fas fa-tablet-alt"></i>
                    </button>
                    <button wire:click="setDeviceView('mobile')" 
                            class="p-2 {{ $deviceView === 'mobile' ? 'bg-blue-100 text-blue-600' : 'text-gray-600 hover:text-gray-900' }} rounded">
                        <i class="fas fa-mobile-alt"></i>
                    </button>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <!-- Preview Button -->
                <button wire:click="toggleLivePreview" 
                        class="px-4 py-2 {{ $livePreview ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600' }} rounded hover:bg-green-200">
                    <i class="fas fa-eye mr-2"></i>Preview
                </button>
                
                <!-- Code Editor -->
                <button wire:click="toggleCodeEditor" 
                        class="px-4 py-2 {{ $codeEditor ? 'bg-blue-100 text-blue-600' : 'bg-gray-100 text-gray-600' }} rounded hover:bg-blue-200">
                    <i class="fas fa-code mr-2"></i>Code
                </button>
                
                <!-- Save/Publish -->
                <button wire:click="save" 
                        class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    <i class="fas fa-save mr-2"></i>Save
                </button>
                <button wire:click="publish" 
                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    <i class="fas fa-rocket mr-2"></i>Publish
                </button>
            </div>
        </div>
    </div>

    <div class="flex h-screen">
        <!-- Left Sidebar -->
        <div class="w-80 bg-white border-r border-gray-200 overflow-y-auto">
            <!-- Tab Navigation -->
            <div class="flex border-b border-gray-200">
                <button wire:click="switchTab('elements')" 
                        class="flex-1 px-4 py-3 text-sm font-medium {{ $activeTab === 'elements' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-cube mr-2"></i>Elements
                </button>
                <button wire:click="switchTab('components')" 
                        class="flex-1 px-4 py-3 text-sm font-medium {{ $activeTab === 'components' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-puzzle-piece mr-2"></i>Components
                </button>
                <button wire:click="switchTab('templates')" 
                        class="flex-1 px-4 py-3 text-sm font-medium {{ $activeTab === 'templates' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-file-alt mr-2"></i>Templates
                </button>
                <button wire:click="switchTab('media')" 
                        class="flex-1 px-4 py-3 text-sm font-medium {{ $activeTab === 'media' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    <i class="fas fa-images mr-2"></i>Media
                </button>
            </div>

            <!-- Tab Content -->
            <div class="p-4">
                @if($activeTab === 'elements')
                    <!-- Elements Tab -->
                    <div class="space-y-4">
                        <!-- Layout Elements -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">Layout</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="addElement('container')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-square text-blue-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Container</div>
                                </button>
                                <button wire:click="addElement('row')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-grip-lines text-blue-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Row</div>
                                </button>
                                <button wire:click="addElement('column')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-columns text-blue-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Column</div>
                                </button>
                                <button wire:click="addElement('section')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-layer-group text-blue-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Section</div>
                                </button>
                            </div>
                        </div>

                        <!-- Content Elements -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">Content</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="addElement('heading')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-heading text-green-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Heading</div>
                                </button>
                                <button wire:click="addElement('text')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-paragraph text-green-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Text</div>
                                </button>
                                <button wire:click="addElement('image')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-image text-green-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Image</div>
                                </button>
                                <button wire:click="addElement('button')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-mouse-pointer text-green-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Button</div>
                                </button>
                            </div>
                        </div>

                        <!-- Forms Elements -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">Forms</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="addElement('form')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-wpforms text-purple-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Form</div>
                                </button>
                                <button wire:click="addElement('input')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-keyboard text-purple-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Input</div>
                                </button>
                                <button wire:click="addElement('textarea')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-align-left text-purple-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Textarea</div>
                                </button>
                                <button wire:click="addElement('select')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-list text-purple-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Select</div>
                                </button>
                            </div>
                        </div>

                        <!-- Advanced Elements -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">Advanced</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="addElement('slider')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-sliders-h text-orange-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Slider</div>
                                </button>
                                <button wire:click="addElement('accordion')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-list-alt text-orange-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Accordion</div>
                                </button>
                                <button wire:click="addElement('tabs')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-folder text-orange-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Tabs</div>
                                </button>
                                <button wire:click="addElement('map')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-map text-orange-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Map</div>
                                </button>
                            </div>
                        </div>

                        <!-- AI Features -->
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">AI Features</h3>
                            <div class="grid grid-cols-2 gap-2">
                                <button wire:click="generateAISection('Create a hero section')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-robot text-red-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">AI Section</div>
                                </button>
                                <button wire:click="optimizeContent('selected')" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-lightbulb text-red-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Optimize</div>
                                </button>
                                <button wire:click="suggestLayout" 
                                        class="p-3 border border-gray-200 rounded hover:bg-gray-50 text-center">
                                    <i class="fas fa-th text-red-600 mb-1"></i>
                                    <div class="text-xs text-gray-600">Suggest Layout</div>
                                </button>
                            </div>
                        </div>
                    </div>

                @elseif($activeTab === 'components')
                    <!-- Components Tab -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 mb-2">Pre-built Components</h3>
                        <div class="space-y-2">
                            <button wire:click="addComponent('hero-banner')" 
                                    class="w-full p-3 border border-gray-200 rounded hover:bg-gray-50 text-left">
                                <div class="font-medium text-gray-900">Hero Banner</div>
                                <div class="text-xs text-gray-600">Large banner with title and CTA</div>
                            </button>
                            <button wire:click="addComponent('feature-grid')" 
                                    class="w-full p-3 border border-gray-200 rounded hover:bg-gray-50 text-left">
                                <div class="font-medium text-gray-900">Feature Grid</div>
                                <div class="text-xs text-gray-600">Grid of feature cards</div>
                            </button>
                            <button wire:click="addComponent('testimonial')" 
                                    class="w-full p-3 border border-gray-200 rounded hover:bg-gray-50 text-left">
                                <div class="font-medium text-gray-900">Testimonial</div>
                                <div class="text-xs text-gray-600">Customer testimonial section</div>
                            </button>
                            <button wire:click="addComponent('pricing-table')" 
                                    class="w-full p-3 border border-gray-200 rounded hover:bg-gray-50 text-left">
                                <div class="font-medium text-gray-900">Pricing Table</div>
                                <div class="text-xs text-gray-600">Pricing comparison table</div>
                            </button>
                            <button wire:click="addComponent('newsletter-signup')" 
                                    class="w-full p-3 border border-gray-200 rounded hover:bg-gray-50 text-left">
                                <div class="font-medium text-gray-900">Newsletter Signup</div>
                                <div class="text-xs text-gray-600">Email signup form</div>
                            </button>
                        </div>
                    </div>

                @elseif($activeTab === 'templates')
                    <!-- Templates Tab -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 mb-2">Page Templates</h3>
                        <div class="space-y-2">
                            <div class="p-3 border border-gray-200 rounded hover:bg-gray-50 cursor-pointer">
                                <div class="font-medium text-gray-900">Landing Page</div>
                                <div class="text-xs text-gray-600">Complete landing page template</div>
                            </div>
                            <div class="p-3 border border-gray-200 rounded hover:bg-gray-50 cursor-pointer">
                                <div class="font-medium text-gray-900">Blog Post</div>
                                <div class="text-xs text-gray-600">Blog post layout template</div>
                            </div>
                            <div class="p-3 border border-gray-200 rounded hover:bg-gray-50 cursor-pointer">
                                <div class="font-medium text-gray-900">Contact Page</div>
                                <div class="text-xs text-gray-600">Contact form and info template</div>
                            </div>
                            <div class="p-3 border border-gray-200 rounded hover:bg-gray-50 cursor-pointer">
                                <div class="font-medium text-gray-900">About Page</div>
                                <div class="text-xs text-gray-600">About us page template</div>
                            </div>
                        </div>
                    </div>

                @elseif($activeTab === 'media')
                    <!-- Media Tab -->
                    <div class="space-y-4">
                        <h3 class="text-sm font-semibold text-gray-900 mb-2">Media Library</h3>
                        
                        <!-- Upload Area -->
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center">
                            <input type="file" wire:model="uploadedFiles" multiple accept="image/*" class="hidden" id="media-upload">
                            <label for="media-upload" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                <div class="text-sm text-gray-600">Click to upload images</div>
                                <div class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</div>
                            </label>
                        </div>
                        
                        <button wire:click="uploadMedia" 
                                class="w-full px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Upload Files
                        </button>
                        
                        <!-- Media Grid -->
                        <div class="grid grid-cols-2 gap-2">
                            @foreach($mediaFiles as $media)
                                <div class="relative group">
                                    <img src="{{ $media['url'] }}" alt="{{ $media['name'] }}" 
                                         class="w-full h-20 object-cover rounded">
                                    <button wire:click="addMedia('{{ $media['url'] }}')" 
                                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all">
                                        <i class="fas fa-plus text-white"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Main Canvas Area -->
        <div class="flex-1 flex flex-col">
            <!-- Canvas Viewport -->
            <div class="flex-1 p-4 overflow-auto">
                @if($livePreview)
                    <!-- Live Preview -->
                    <div class="bg-white rounded-lg shadow-lg h-full">
                        <iframe 
                            src="{{ ($page->slug === 'home' || $page->slug === '/' || empty($page->slug)) ? url('/') : url('/' . ltrim($page->slug, '/')) }}?builder=1" 
                            class="w-full h-full border-0 rounded-lg"
                            style="min-height: 600px;">
                        </iframe>
                    </div>
                @elseif($codeEditor)
                    <!-- Code Editor -->
                    <div class="bg-gray-900 rounded-lg h-full">
                        <textarea 
                            wire:model.live="pageContent" 
                            class="w-full h-full p-4 bg-gray-900 text-green-400 font-mono text-sm resize-none border-0 focus:ring-0"
                            placeholder="Enter your HTML content here..."></textarea>
                    </div>
                @else
                    <!-- Builder Canvas -->
                    <div class="bg-white rounded-lg shadow-lg h-full p-8">
                        <div class="prose max-w-none">
                            {!! $pageContent ?: '<div class="text-center text-gray-500 py-20"><i class="fas fa-mouse-pointer text-4xl mb-4"></i><h3>Start building your page</h3><p>Drag elements from the sidebar to get started</p></div>' !!}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Properties Panel -->
        <div class="w-80 bg-white border-l border-gray-200 overflow-y-auto">
            <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Properties</h3>
                
                @if($selectedElementId)
                    <!-- Element Properties -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Element Type</label>
                            <div class="text-sm text-gray-600">{{ $selectedElementType }}</div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                            <textarea 
                                wire:model.live="selectedElementData.content" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                rows="3"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Background Color</label>
                            <input 
                                type="color" 
                                wire:model.live="selectedElementData.style.background" 
                                class="w-full h-10 border border-gray-300 rounded-md">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Text Color</label>
                            <input 
                                type="color" 
                                wire:model.live="selectedElementData.style.color" 
                                class="w-full h-10 border border-gray-300 rounded-md">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Font Size</label>
                            <input 
                                type="range" 
                                min="12" 
                                max="48" 
                                wire:model.live="selectedElementData.style.fontSize" 
                                class="w-full">
                            <div class="text-sm text-gray-600">{{ $selectedElementData['style']['fontSize'] ?? '16' }}px</div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Padding</label>
                            <input 
                                type="range" 
                                min="0" 
                                max="50" 
                                wire:model.live="selectedElementData.style.padding" 
                                class="w-full">
                            <div class="text-sm text-gray-600">{{ $selectedElementData['style']['padding'] ?? '16' }}px</div>
                        </div>
                    </div>
                @else
                    <!-- Page Properties -->
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Page Title</label>
                            <input 
                                type="text" 
                                wire:model.live="pageTitle" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Page Slug</label>
                            <input 
                                type="text" 
                                wire:model.live="pageSlug" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">SEO Description</label>
                            <textarea 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                rows="3"
                                placeholder="Enter SEO description..."></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Keywords</label>
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter keywords...">
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Status Bar -->
    <div class="bg-gray-800 text-white px-4 py-2 text-sm">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span>Page: {{ $pageTitle }}</span>
                <span>Device: {{ ucfirst($deviceView) }}</span>
                @if($hasUnsavedChanges)
                    <span class="text-yellow-400">• Unsaved changes</span>
                @endif
            </div>
            <div>
                @if($lastSaved)
                    Last saved: {{ $lastSaved->format('H:i:s') }}
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Livewire Scripts -->
@livewireScripts