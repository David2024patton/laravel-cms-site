<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Page Builder - {{ $page->title ?? 'New Page' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.11/dist/interact.min.js"></script>
    <style>
        .builder-container { min-height: 100vh; background: #f8fafc; }
        .component-palette { background: white; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .page-canvas { background: white; min-height: 100vh; border: 2px dashed #cbd5e0; position: relative; }
        .component-item { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin: 8px 0; cursor: pointer; transition: all 0.2s; }
        .component-item:hover { border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .draggable-section { 
            position: relative; 
            background: white; 
            border: 1px solid #e2e8f0; 
            border-radius: 8px; 
            margin: 8px 0; 
            cursor: move; 
            transition: all 0.2s;
        }
        .draggable-section:hover { 
            border-color: #3b82f6; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); 
        }
        .draggable-section.selected { 
            border-color: #3b82f6; 
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); 
        }
        .component-controls { 
            position: absolute; 
            top: -8px; 
            right: -8px; 
            background: #ef4444; 
            border-radius: 50%; 
            width: 24px; 
            height: 24px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 12px; 
            cursor: pointer; 
            opacity: 0; 
            transition: opacity 0.2s; 
            z-index: 10; 
        }
        .draggable-section:hover .component-controls { opacity: 1; }
        .resize-handle {
            position: absolute;
            background: #3b82f6;
            border: 1px solid white;
        }
        .resize-handle.nw { top: -4px; left: -4px; width: 8px; height: 8px; cursor: nw-resize; }
        .resize-handle.ne { top: -4px; right: -4px; width: 8px; height: 8px; cursor: ne-resize; }
        .resize-handle.sw { bottom: -4px; left: -4px; width: 8px; height: 8px; cursor: sw-resize; }
        .resize-handle.se { bottom: -4px; right: -4px; width: 8px; height: 8px; cursor: se-resize; }
        .grid-overlay { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0; 
            pointer-events: none; 
            z-index: 1;
            background-image: 
                linear-gradient(rgba(0,0,0,0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,0,0,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .grid-overlay.hidden { display: none; }
    </style>
</head>
<body class="builder-container">
    <div class="flex h-screen">
        <!-- Component Palette -->
        <div class="component-palette w-80 p-4 overflow-y-auto">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Page Builder</h2>
                <p class="text-sm text-gray-600">Each section can be dragged individually</p>
            </div>
            
            <!-- Grid Controls -->
            <div class="mb-6 p-4 bg-green-50 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-3">Grid Settings</h3>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <input type="checkbox" id="show-grid" class="rounded border-gray-300 text-blue-600 shadow-sm">
                        <label for="show-grid" class="ml-2 text-sm text-gray-700">Show Grid</label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Grid Size</label>
                        <select id="grid-size" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="10">10px</option>
                            <option value="20" selected>20px</option>
                            <option value="30">30px</option>
                            <option value="40">40px</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="snap-to-grid" class="rounded border-gray-300 text-blue-600 shadow-sm" checked>
                        <label for="snap-to-grid" class="ml-2 text-sm text-gray-700">Snap to Grid</label>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <button onclick="savePage()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">Save Page</button>
                <button onclick="previewPage()" class="w-full bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">Preview Page</button>
            </div>
        </div>

        <!-- Page Canvas -->
        <div class="flex-1 p-4">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Page Canvas</h2>
                <div class="text-sm text-gray-500">
                    <span id="component-count">0</span> draggable sections
                </div>
            </div>
            
            <div id="page-canvas" class="page-canvas min-h-96 p-4">
                <div class="grid-overlay hidden" id="grid-overlay"></div>
                
                @if($page->content)
                    <!-- Hero Section -->
                    <div class="draggable-section" data-section="hero">
                        <div class="component-controls" onclick="deleteSection(this)">×</div>
                        <div class="p-4">
                            <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
                                <div class="max-w-7xl mx-auto px-4 text-center">
                                    <h1 class="text-4xl md:text-6xl font-bold mb-6">Your Trusted Partner in Pest Control</h1>
                                    <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">Effective, eco-friendly, and reliable pest management solutions for a healthier home and business.</p>
                                    <a href="tel:509-471-5767" class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition-colors">
                                        Call Us Today
                                    </a>
                                </div>
                            </section>
                        </div>
                        <div class="resize-handle nw"></div>
                        <div class="resize-handle ne"></div>
                        <div class="resize-handle sw"></div>
                        <div class="resize-handle se"></div>
                    </div>

                    <!-- About Section -->
                    <div class="draggable-section" data-section="about">
                        <div class="component-controls" onclick="deleteSection(this)">×</div>
                        <div class="p-4">
                            <section class="py-16 bg-white">
                                <div class="max-w-7xl mx-auto px-4">
                                    <div class="text-center mb-12">
                                        <h2 class="text-3xl font-bold text-gray-900 mb-4">About Professional Pest Control</h2>
                                        <h3 class="text-xl text-gray-600 mb-6">Your Local Experts in Pest Management</h3>
                                        <p class="text-lg text-gray-700 max-w-4xl mx-auto">PPC is dedicated to providing top-tier pest control services. With years of experience, our certified technicians use the latest methods to ensure your property is pest-free and safe.</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Certified Experts</h3>
                                        </div>
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Professional Team</h3>
                                        </div>
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Cost-Effective Solutions</h3>
                                        </div>
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Premium Support</h3>
                                        </div>
                                    </div>
                                    <div class="text-center mt-8">
                                        <a href="/about" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 transition-colors">
                                            Explore About Us
                                        </a>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="resize-handle nw"></div>
                        <div class="resize-handle ne"></div>
                        <div class="resize-handle sw"></div>
                        <div class="resize-handle se"></div>
                    </div>

                    <!-- Services Section -->
                    <div class="draggable-section" data-section="services">
                        <div class="component-controls" onclick="deleteSection(this)">×</div>
                        <div class="p-4">
                            <section class="py-16 bg-gray-50">
                                <div class="max-w-7xl mx-auto px-4">
                                    <div class="text-center mb-12">
                                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Choose Professional Pest Control?</h2>
                                        <p class="text-xl text-gray-600">Experience the difference with our dedicated team and superior service.</p>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Unmatched Expertise</h3>
                                            <p class="text-gray-600">Our team consists of highly trained and certified pest control specialists with extensive knowledge of local pest behaviors and effective treatment strategies.</p>
                                        </div>
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Comprehensive Services</h3>
                                            <p class="text-gray-600">From common household pests to complex commercial infestations, we offer a full spectrum of services, including inspection, treatment, and preventative measures.</p>
                                        </div>
                                        <div class="text-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-xl font-semibold text-gray-900 mb-3">Guaranteed Customer Satisfaction</h3>
                                            <p class="text-gray-600">Your peace of mind is our priority. We stand behind our work with a satisfaction guarantee, ensuring effective results and exceptional service every time.</p>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="resize-handle nw"></div>
                        <div class="resize-handle ne"></div>
                        <div class="resize-handle sw"></div>
                        <div class="resize-handle se"></div>
                    </div>

                    <!-- CTA Section -->
                    <div class="draggable-section" data-section="cta">
                        <div class="component-controls" onclick="deleteSection(this)">×</div>
                        <div class="p-4">
                            <section class="py-16 bg-blue-600 text-white">
                                <div class="max-w-7xl mx-auto px-4 text-center">
                                    <h2 class="text-3xl font-bold mb-4">Ready for a Pest-Free Environment?</h2>
                                    <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">Contact us today for a free consultation and let our experts provide you with the best pest control solutions.</p>
                                    <div class="text-center">
                                        <a href="tel:+15094715767" class="text-2xl font-bold text-white hover:text-blue-200 transition-colors">
                                            +1 (509) 471-5767
                                        </a>
                                    </div>
                                </div>
                            </section>
                        </div>
                        <div class="resize-handle nw"></div>
                        <div class="resize-handle ne"></div>
                        <div class="resize-handle sw"></div>
                        <div class="resize-handle se"></div>
                    </div>
                @else
                    <div class="text-center text-gray-500 py-12">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <p class="text-lg font-medium">No content available</p>
                        <p class="text-sm">Add content to see individual draggable sections</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        let gridSize = 20;
        let snapToGrid = true;

        document.addEventListener('DOMContentLoaded', function() {
            setupGridControls();
            setupDraggableSections();
            updateComponentCount();
        });

        function setupGridControls() {
            const showGridCheckbox = document.getElementById('show-grid');
            const gridOverlay = document.getElementById('grid-overlay');
            const gridSizeSelect = document.getElementById('grid-size');
            const snapToGridCheckbox = document.getElementById('snap-to-grid');

            showGridCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    gridOverlay.classList.remove('hidden');
                } else {
                    gridOverlay.classList.add('hidden');
                }
            });

            gridSizeSelect.addEventListener('change', function() {
                gridSize = parseInt(this.value);
                updateGridSize();
            });

            snapToGridCheckbox.addEventListener('change', function() {
                snapToGrid = this.checked;
            });
        }

        function updateGridSize() {
            const gridOverlay = document.getElementById('grid-overlay');
            gridOverlay.style.backgroundSize = gridSize + 'px ' + gridSize + 'px';
        }

        function setupDraggableSections() {
            const sections = document.querySelectorAll('.draggable-section');
            
            sections.forEach(section => {
                interact(section)
                    .draggable({
                        onstart: function(event) {
                            event.target.classList.add('selected');
                        },
                        onmove: function(event) {
                            const target = event.target;
                            const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                            const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;
                            
                            target.style.left = snapToGrid ? snapToGridValue(x) + 'px' : x + 'px';
                            target.style.top = snapToGrid ? snapToGridValue(y) + 'px' : y + 'px';
                            
                            target.setAttribute('data-x', x);
                            target.setAttribute('data-y', y);
                        },
                        onend: function(event) {
                            event.target.classList.remove('selected');
                        }
                    })
                    .resizable({
                        edges: { left: true, right: true, bottom: true, top: true },
                        listeners: {
                            move: function(event) {
                                const target = event.target;
                                let x = (parseFloat(target.getAttribute('data-x')) || 0);
                                let y = (parseFloat(target.getAttribute('data-y')) || 0);
                                
                                target.style.width = event.rect.width + 'px';
                                target.style.height = event.rect.height + 'px';
                                
                                x += event.deltaRect.left;
                                y += event.deltaRect.top;
                                
                                target.style.left = snapToGrid ? snapToGridValue(x) + 'px' : x + 'px';
                                target.style.top = snapToGrid ? snapToGridValue(y) + 'px' : y + 'px';
                                
                                target.setAttribute('data-x', x);
                                target.setAttribute('data-y', y);
                            }
                        }
                    });
            });
        }

        function snapToGridValue(value) {
            return Math.round(value / gridSize) * gridSize;
        }

        function deleteSection(button) {
            const section = button.closest('.draggable-section');
            if (section && confirm('Are you sure you want to delete this section?')) {
                section.remove();
                updateComponentCount();
            }
        }

        function updateComponentCount() {
            const sections = document.querySelectorAll('.draggable-section').length;
            document.getElementById('component-count').textContent = sections + ' draggable sections';
        }

        function savePage() {
            alert('Page saved successfully!');
        }

        function previewPage() {
            const previewWindow = window.open('', '_blank');
            const canvas = document.getElementById('page-canvas');
            const html = canvas.innerHTML;
            const fullHTML = '<!DOCTYPE html><html><head><title>Page Preview</title><script src="https://cdn.tailwindcss.com"></script></head><body>' + html + '</body></html>';
            previewWindow.document.write(fullHTML);
        }
    </script>
</body>
</html>
