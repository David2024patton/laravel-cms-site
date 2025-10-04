<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Page Builder - {{ $page->title ?? 'New Page' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/header@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/list@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/quote@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/image@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/@editorjs/paragraph@latest"></script>
    <style>
        .builder-container {
            min-height: 100vh;
            background: #f8fafc;
        }
        .component-palette {
            background: white;
            border-right: 1px solid #e2e8f0;
            min-height: 100vh;
        }
        .page-canvas {
            background: white;
            min-height: 100vh;
            border: 2px dashed #cbd5e0;
            transition: border-color 0.2s;
        }
        .page-canvas.drag-over {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        .component-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            margin: 8px 0;
            cursor: grab;
            transition: all 0.2s;
            user-select: none;
        }
        .component-item:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }
        .component-item:active {
            cursor: grabbing;
        }
        .dropped-component {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin: 8px 0;
            position: relative;
            transition: all 0.2s;
        }
        .dropped-component:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .dropped-component.selected {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .component-controls {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #3b82f6;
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
        }
        .dropped-component:hover .component-controls {
            opacity: 1;
        }
        .component-preview {
            padding: 16px;
            pointer-events: none;
        }
        .sortable-ghost {
            opacity: 0.4;
        }
        .sortable-chosen {
            transform: rotate(5deg);
        }
    </style>
</head>
<body class="builder-container">
    <div class="flex h-screen">
        <!-- Component Palette -->
        <div class="component-palette w-80 p-4 overflow-y-auto">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Page Builder</h2>
                <p class="text-sm text-gray-600">Drag components to build your page</p>
            </div>
            
            <!-- Page Settings -->
            <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-3">Page Settings</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Page Title</label>
                        <input type="text" id="page-title" value="{{ $page->title ?? '' }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Page Slug</label>
                        <input type="text" id="page-slug" value="{{ $page->slug ?? '' }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Title</label>
                        <input type="text" id="meta-title" value="{{ $page->meta_title ?? '' }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                        <textarea id="meta-description" rows="3" 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $page->meta_description ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Components -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">Components</h3>
                <div id="component-palette">
                    <!-- Hero Section -->
                    <div class="component-item" data-component="hero">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-9 0a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2M9 12h6m-6 4h6"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Hero Section</div>
                                <div class="text-sm text-gray-500">Large banner with title and CTA</div>
                            </div>
                        </div>
                    </div>

                    <!-- Text Block -->
                    <div class="component-item" data-component="text">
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

                    <!-- Image -->
                    <div class="component-item" data-component="image">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Image</div>
                                <div class="text-sm text-gray-500">Single image with caption</div>
                            </div>
                        </div>
                    </div>

                    <!-- Features Grid -->
                    <div class="component-item" data-component="features">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-yellow-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Features Grid</div>
                                <div class="text-sm text-gray-500">3-column feature showcase</div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Section -->
                    <div class="component-item" data-component="cta">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-red-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Call to Action</div>
                                <div class="text-sm text-gray-500">Button with background</div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="component-item" data-component="form">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-indigo-100 rounded flex items-center justify-center">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="font-medium text-gray-900">Contact Form</div>
                                <div class="text-sm text-gray-500">Lead capture form</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="space-y-3">
                <button id="preview-btn" class="w-full bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                    Preview Page
                </button>
                <button id="save-btn" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                    Save Page
                </button>
                <button id="publish-btn" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                    Publish
                </button>
            </div>
        </div>

        <!-- Page Canvas -->
        <div class="flex-1 p-4">
            <div class="mb-4 flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-900">Page Canvas</h2>
                <div class="flex space-x-2">
                    <button id="clear-canvas" class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded hover:bg-red-200">
                        Clear All
                    </button>
                </div>
            </div>
            
            <div id="page-canvas" class="page-canvas min-h-96 p-4">
                <div class="text-center text-gray-500 py-12">
                    <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <p class="text-lg font-medium">Drag components here to build your page</p>
                    <p class="text-sm">Start by dragging a Hero Section from the left panel</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        class PageBuilder {
            constructor() {
                this.components = [];
                this.selectedComponent = null;
                this.init();
            }

            init() {
                this.setupDragAndDrop();
                this.setupEventListeners();
                this.loadExistingContent();
            }

            setupDragAndDrop() {
                // Make component palette items draggable and clickable
                const paletteItems = document.querySelectorAll('.component-item');
                paletteItems.forEach(item => {
                    item.draggable = true;
                    item.addEventListener('dragstart', (e) => {
                        e.dataTransfer.setData('text/plain', item.dataset.component);
                        e.dataTransfer.effectAllowed = 'copy';
                        console.log('Drag started:', item.dataset.component);
                    });
                    
                    // Add click-to-add functionality
                    item.addEventListener('click', (e) => {
                        e.preventDefault();
                        const componentType = item.dataset.component;
                        console.log('Clicked component:', componentType);
                        this.addComponent(componentType);
                    });
                });

                // Setup canvas drop zone
                const canvas = document.getElementById('page-canvas');
                
                canvas.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    e.dataTransfer.dropEffect = 'copy';
                    canvas.classList.add('drag-over');
                });

                canvas.addEventListener('dragleave', (e) => {
                    if (!canvas.contains(e.relatedTarget)) {
                        canvas.classList.remove('drag-over');
                    }
                });

                canvas.addEventListener('drop', (e) => {
                    e.preventDefault();
                    canvas.classList.remove('drag-over');
                    
                    const componentType = e.dataTransfer.getData('text/plain');
                    console.log('Dropped component:', componentType);
                    this.addComponent(componentType);
                });

                // Setup sortable for reordering
                this.setupSortable();
            }

            setupSortable() {
                const canvas = document.getElementById('page-canvas');
                this.sortable = new Sortable(canvas, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    chosenClass: 'sortable-chosen',
                    onEnd: (evt) => {
                        this.updateComponentOrder();
                    }
                });
            }

            setupEventListeners() {
                // Save button
                document.getElementById('save-btn').addEventListener('click', () => {
                    this.savePage();
                });

                // Preview button
                document.getElementById('preview-btn').addEventListener('click', () => {
                    this.previewPage();
                });

                // Publish button
                document.getElementById('publish-btn').addEventListener('click', () => {
                    this.publishPage();
                });

                // Clear canvas
                document.getElementById('clear-canvas').addEventListener('click', () => {
                    this.clearCanvas();
                });

                // Component controls (delete)
                document.addEventListener('click', (e) => {
                    const componentControls = e.target.closest('.component-controls');
                    if (componentControls) {
                        const componentId = componentControls.closest('.dropped-component').dataset.componentId;
                        this.deleteComponent(componentId);
                    }
                });
            }

            addComponent(type) {
                const component = this.createComponent(type);
                this.components.push(component);
                this.renderCanvas();
                this.setupSortable(); // Re-initialize sortable after adding components
            }

            createComponent(type) {
                const id = 'comp_' + Date.now();
                const components = {
                    hero: {
                        id,
                        type: 'hero',
                        data: {
                            title: 'Your Trusted Partner in Pest Control',
                            subtitle: 'Effective, eco-friendly, and reliable pest management solutions for a healthier home and business.',
                            buttonText: 'Call Us Today',
                            buttonLink: 'tel:509-471-5767',
                            backgroundImage: ''
                        }
                    },
                    text: {
                        id,
                        type: 'text',
                        data: {
                            content: '<p>Add your text content here. You can use <strong>bold</strong>, <em>italic</em>, and other formatting options.</p>'
                        }
                    },
                    image: {
                        id,
                        type: 'image',
                        data: {
                            src: '/images/placeholder.jpg',
                            alt: 'Image description',
                            caption: 'Image caption'
                        }
                    },
                    features: {
                        id,
                        type: 'features',
                        data: {
                            title: 'Why Choose Us?',
                            subtitle: 'Experience the difference with our dedicated team and superior service.',
                            features: [
                                {
                                    icon: 'shield',
                                    title: 'Unmatched Expertise',
                                    description: 'Highly trained and certified pest control specialists.'
                                },
                                {
                                    icon: 'tools',
                                    title: 'Comprehensive Services',
                                    description: 'Full spectrum of pest control solutions.'
                                },
                                {
                                    icon: 'star',
                                    title: 'Guaranteed Satisfaction',
                                    description: 'We stand behind our work with satisfaction guarantee.'
                                }
                            ]
                        }
                    },
                    cta: {
                        id,
                        type: 'cta',
                        data: {
                            title: 'Ready for a Pest-Free Environment?',
                            subtitle: 'Contact us today for a free consultation and let our experts provide you with the best pest control solutions.',
                            buttonText: 'Get Free Quote',
                            buttonLink: '/contact',
                            backgroundColor: 'blue'
                        }
                    },
                    form: {
                        id,
                        type: 'form',
                        data: {
                            title: 'Contact Us',
                            subtitle: 'Get in touch for a free consultation and quote.',
                            fields: ['name', 'email', 'phone', 'message']
                        }
                    }
                };

                return components[type] || components.text;
            }

            renderCanvas() {
                const canvas = document.getElementById('page-canvas');
                
                if (this.components.length === 0) {
                    canvas.innerHTML = `
                        <div class="text-center text-gray-500 py-12">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <p class="text-lg font-medium">Drag components here to build your page</p>
                            <p class="text-sm">Start by dragging a Hero Section from the left panel</p>
                        </div>
                    `;
                    return;
                }

                canvas.innerHTML = this.components.map(component => this.renderComponent(component)).join('');
                this.setupComponentInteractions();
            }

            renderComponent(component) {
                const controls = `
                    <div class="component-controls">
                        ×
                    </div>
                `;

                switch (component.type) {
                    case 'hero':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
                                        <div class="max-w-7xl mx-auto px-4 text-center">
                                            <h1 class="text-4xl md:text-6xl font-bold mb-6">${component.data.title}</h1>
                                            <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">${component.data.subtitle}</p>
                                            <a href="${component.data.buttonLink}" class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition-colors">
                                                ${component.data.buttonText}
                                            </a>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        `;

                    case 'text':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <div class="prose max-w-none">
                                        ${component.data.content}
                                    </div>
                                </div>
                            </div>
                        `;

                    case 'image':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <div class="text-center">
                                        <img src="${component.data.src}" alt="${component.data.alt}" class="mx-auto max-w-full h-auto rounded-lg shadow-lg">
                                        ${component.data.caption ? `<p class="mt-2 text-sm text-gray-600">${component.data.caption}</p>` : ''}
                                    </div>
                                </div>
                            </div>
                        `;

                    case 'features':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <section class="py-16 bg-gray-50">
                                        <div class="max-w-7xl mx-auto px-4">
                                            <div class="text-center mb-12">
                                                <h2 class="text-3xl font-bold text-gray-900 mb-4">${component.data.title}</h2>
                                                <p class="text-xl text-gray-600">${component.data.subtitle}</p>
                                            </div>
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                                ${component.data.features.map(feature => `
                                                    <div class="text-center">
                                                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                        </div>
                                                        <h3 class="text-xl font-semibold text-gray-900 mb-3">${feature.title}</h3>
                                                        <p class="text-gray-600">${feature.description}</p>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        `;

                    case 'cta':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <section class="py-16 bg-${component.data.backgroundColor}-600 text-white">
                                        <div class="max-w-7xl mx-auto px-4 text-center">
                                            <h2 class="text-3xl font-bold mb-4">${component.data.title}</h2>
                                            <p class="text-xl mb-8 text-${component.data.backgroundColor}-100 max-w-3xl mx-auto">${component.data.subtitle}</p>
                                            <a href="${component.data.buttonLink}" class="inline-flex items-center justify-center px-6 py-3 bg-white text-${component.data.backgroundColor}-600 font-bold rounded-md hover:bg-gray-100 transition-colors">
                                                ${component.data.buttonText}
                                            </a>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        `;

                    case 'form':
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview">
                                    <section class="py-16 bg-gray-50">
                                        <div class="max-w-2xl mx-auto px-4">
                                            <div class="text-center mb-8">
                                                <h2 class="text-3xl font-bold text-gray-900 mb-4">${component.data.title}</h2>
                                                <p class="text-xl text-gray-600">${component.data.subtitle}</p>
                                            </div>
                                            <form class="bg-white p-8 rounded-lg shadow-lg">
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                                                        <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    </div>
                                                </div>
                                                <div class="mb-6">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                                                    <textarea rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                                                </div>
                                                <button type="submit" class="w-full bg-blue-600 text-white py-3 px-6 rounded-md hover:bg-blue-700 transition-colors">
                                                    Send Message
                                                </button>
                                            </form>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        `;

                    default:
                        return `
                            <div class="dropped-component" data-component-id="${component.id}">
                                ${controls}
                                <div class="component-preview p-4 border-2 border-dashed border-gray-300 rounded">
                                    <p class="text-gray-500">Unknown component: ${component.type}</p>
                                </div>
                            </div>
                        `;
                }
            }

            setupComponentInteractions() {
                // Add click handlers for component selection
                document.querySelectorAll('.dropped-component').forEach(component => {
                    component.addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.selectComponent(component.dataset.componentId);
                    });
                });

                // Deselect when clicking canvas
                document.getElementById('page-canvas').addEventListener('click', (e) => {
                    if (e.target.id === 'page-canvas') {
                        this.deselectComponent();
                    }
                });
            }

            selectComponent(componentId) {
                this.deselectComponent();
                this.selectedComponent = componentId;
                const component = document.querySelector(`[data-component-id="${componentId}"]`);
                if (component) {
                    component.classList.add('selected');
                }
            }

            deselectComponent() {
                document.querySelectorAll('.dropped-component').forEach(comp => {
                    comp.classList.remove('selected');
                });
                this.selectedComponent = null;
            }

            deleteComponent(componentId) {
                this.components = this.components.filter(comp => comp.id !== componentId);
                this.renderCanvas();
                this.setupSortable(); // Re-initialize sortable after deleting components
            }

            updateComponentOrder() {
                const canvas = document.getElementById('page-canvas');
                const componentElements = canvas.querySelectorAll('.dropped-component');
                const newOrder = Array.from(componentElements).map(el => el.dataset.componentId);
                
                this.components.sort((a, b) => {
                    const aIndex = newOrder.indexOf(a.id);
                    const bIndex = newOrder.indexOf(b.id);
                    return aIndex - bIndex;
                });
            }

            clearCanvas() {
                if (confirm('Are you sure you want to clear all components?')) {
                    this.components = [];
                    this.renderCanvas();
                    this.setupSortable(); // Re-initialize sortable after clearing
                }
            }

            loadExistingContent() {
                // Load existing page content if available
                const existingContent = @json($page->content ?? '');
                if (existingContent) {
                    // Parse existing content and convert to components
                    // This would need to be implemented based on your content structure
                    console.log('Loading existing content:', existingContent);
                }
            }

            generateHTML() {
                return this.components.map(component => this.renderComponent(component)).join('');
            }

            savePage() {
                const pageData = {
                    title: document.getElementById('page-title').value,
                    slug: document.getElementById('page-slug').value,
                    meta_title: document.getElementById('meta-title').value,
                    meta_description: document.getElementById('meta-description').value,
                    content: this.generateHTML(),
                    components: this.components
                };

                // Send to server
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

            previewPage() {
                const previewWindow = window.open('', '_blank');
                const html = this.generateHTML();
                previewWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Page Preview</title>
                        <script src="https://cdn.tailwindcss.com"></script>
                    </head>
                    <body>
                        ${html}
                    </body>
                    </html>
                `);
            }

            publishPage() {
                if (confirm('Are you sure you want to publish this page?')) {
                    this.savePage();
                    // Additional publish logic here
                }
            }
        }

        // Initialize page builder
        const pageBuilder = new PageBuilder();
    </script>
</body>
</html>
