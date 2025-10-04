<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Page Builder - {{ $page->title ?? 'New Page' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        .builder-container { min-height: 100vh; background: #f8fafc; }
        .component-palette { background: white; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .page-canvas { background: white; min-height: 100vh; border: 2px dashed #cbd5e0; transition: border-color 0.2s; }
        .component-item { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin: 8px 0; cursor: pointer; transition: all 0.2s; user-select: none; }
        .component-item:hover { border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); transform: translateY(-1px); }
        .dropped-component { background: white; border: 1px solid #e2e8f0; border-radius: 8px; margin: 8px 0; position: relative; transition: all 0.2s; }
        .dropped-component:hover { border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .component-controls { position: absolute; top: -8px; right: -8px; background: #ef4444; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; cursor: pointer; opacity: 0; transition: opacity 0.2s; }
        .dropped-component:hover .component-controls { opacity: 1; }
        .component-preview { padding: 16px; }
    </style>
</head>
<body class="builder-container">
    <div class="flex h-screen">
        <!-- Component Palette -->
        <div class="component-palette w-80 p-4 overflow-y-auto">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Page Builder</h2>
                <p class="text-sm text-gray-600">Click components to add them to your page</p>
            </div>
            
            <!-- Page Settings -->
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-3">Page Settings</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Page Title</label>
                        <input type="text" id="page-title" value="{{ $page->title ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Page Slug</label>
                        <input type="text" id="page-slug" value="{{ $page->slug ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <!-- Components -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">Components</h3>
                <div class="space-y-2">
                    <div class="component-item" onclick="addComponent('hero')">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Hero Section</div>
                                <div class="text-sm text-gray-500">Large banner with title and CTA</div>
                            </div>
                        </div>
                    </div>

                    <div class="component-item" onclick="addComponent('text')">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Text Block</div>
                                <div class="text-sm text-gray-500">Rich text content</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <button onclick="previewPage()" class="w-full bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">Preview Page</button>
                <button onclick="savePage()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">Save Page</button>
                <button onclick="clearCanvas()" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">Clear All</button>
            </div>
        </div>

        <!-- Page Canvas -->
        <div class="flex-1 p-4">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Page Canvas</h2>
                <div class="text-sm text-gray-500">
                    <span id="component-count">0</span> components
                </div>
            </div>
            
            <div id="page-canvas" class="page-canvas min-h-96 p-4">
                <div class="text-center text-gray-500 py-12">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <p class="text-lg font-medium">Click components to build your page</p>
                    <p class="text-sm">Start by clicking a Hero Section from the left panel</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        let components = [];
        let componentIdCounter = 0;

        function addComponent(type) {
            console.log('Adding component:', type);
            const component = createComponent(type);
            components.push(component);
            renderCanvas();
            updateComponentCount();
        }

        function createComponent(type) {
            const id = 'comp_' + (++componentIdCounter);
            if (type === 'hero') {
                return {
                    id,
                    type: 'hero',
                    data: {
                        title: 'Your Trusted Partner in Pest Control',
                        subtitle: 'Effective, eco-friendly, and reliable pest management solutions.',
                        buttonText: 'Call Us Today',
                        buttonLink: 'tel:509-471-5767'
                    }
                };
            } else if (type === 'text') {
                return {
                    id,
                    type: 'text',
                    data: {
                        content: '<p>Add your text content here.</p>'
                    }
                };
            }
            return null;
        }

        function renderCanvas() {
            const canvas = document.getElementById('page-canvas');
            
            if (components.length === 0) {
                canvas.innerHTML = '<div class="text-center text-gray-500 py-12"><svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg><p class="text-lg font-medium">Click components to build your page</p><p class="text-sm">Start by clicking a Hero Section from the left panel</p></div>';
                return;
            }

            canvas.innerHTML = components.map(component => renderComponent(component)).join('');
        }

        function renderComponent(component) {
            const controls = '<div class="component-controls" onclick="deleteComponent(\'' + component.id + '\')">×</div>';

            if (component.type === 'hero') {
                return '<div class="dropped-component" data-component-id="' + component.id + '">' + controls + '<div class="component-preview"><section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20"><div class="max-w-7xl mx-auto px-4 text-center"><h1 class="text-4xl md:text-6xl font-bold mb-6">' + component.data.title + '</h1><p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">' + component.data.subtitle + '</p><a href="' + component.data.buttonLink + '" class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition-colors">' + component.data.buttonText + '</a></div></section></div></div>';
            } else if (component.type === 'text') {
                return '<div class="dropped-component" data-component-id="' + component.id + '">' + controls + '<div class="component-preview"><div class="prose max-w-none p-8">' + component.data.content + '</div></div></div>';
            }
            return '';
        }

        function deleteComponent(componentId) {
            components = components.filter(comp => comp.id !== componentId);
            renderCanvas();
            updateComponentCount();
        }

        function clearCanvas() {
            if (confirm('Are you sure you want to clear all components?')) {
                components = [];
                renderCanvas();
                updateComponentCount();
            }
        }

        function updateComponentCount() {
            document.getElementById('component-count').textContent = components.length;
        }

        function generateHTML() {
            return components.map(component => renderComponent(component)).join('');
        }

        function savePage() {
            const pageData = {
                title: document.getElementById('page-title').value,
                slug: document.getElementById('page-slug').value,
                content: generateHTML(),
                components: components
            };

            fetch('{{ route("admin.pages.save", $page->id ?? "new") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(pageData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Page saved successfully!');
                } else {
                    alert('Error saving page: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error saving page');
            });
        }

        function previewPage() {
            const previewWindow = window.open('', '_blank');
            const html = generateHTML();
            const fullHTML = '<!DOCTYPE html><html><head><title>Page Preview</title><script src="https://cdn.tailwindcss.com"></script></head><body>' + html + '</body></html>';
            previewWindow.document.write(fullHTML);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateComponentCount();
        });
    </script>
</body>
</html>
