<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Professional Page Builder - {{ $page->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.11/dist/interact.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ace/1.23.4/ace.min.js"></script>
    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .page-builder {
            display: flex;
            height: 100vh;
            background: #f1f5f9;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: white;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            background: var(--primary-color);
            color: white;
        }

        .sidebar-tabs {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
        }

        .sidebar-tab {
            flex: 1;
            padding: 0.75rem;
            text-align: center;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .sidebar-tab.active {
            border-bottom-color: var(--primary-color);
            background: #f8fafc;
        }

        .sidebar-content {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
        }

        .tab-content {
            display: none !important;
        }

        .tab-content.active {
            display: block !important;
        }

        /* Element Library */
        .element-category {
            margin-bottom: 1.5rem;
        }

        .element-category h3 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .element-item {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            cursor: grab;
            transition: all 0.2s;
        }

        .element-item:hover {
            border-color: var(--primary-color);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.15);
        }

        .element-item:active {
            cursor: grabbing;
        }

        .element-icon {
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            border-radius: 0.375rem;
            margin-right: 0.75rem;
            color: var(--primary-color);
        }

        .element-name {
            font-weight: 500;
            color: var(--dark-color);
        }

        /* Main Canvas Area */
        .canvas-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
        }

        .canvas-toolbar {
            padding: 1rem;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .canvas-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .device-toggle {
            display: flex;
            background: #f1f5f9;
            border-radius: 0.5rem;
            padding: 0.25rem;
        }

        .device-btn {
            padding: 0.5rem 1rem;
            border: none;
            background: transparent;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .device-btn.active {
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .canvas-viewport {
            flex: 1;
            display: flex;
            justify-content: flex-start;
            align-items: flex-start;
            padding: 1rem;
            overflow: auto;
            height: calc(100vh - 120px);
        }

        .canvas-frame {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            min-height: 100%;
            height: 100%;
            width: 100%;
            max-width: none;
            position: relative;
            overflow: hidden;
        }

        .canvas-frame.desktop {
            width: 100%;
        }

        .canvas-frame.tablet {
            width: 768px;
        }

        .canvas-frame.mobile {
            width: 375px;
        }

        /* Properties Panel */
        .properties-panel {
            width: 320px;
            background: white;
            border-left: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
        }

        .properties-header {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .properties-content {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
        }

        .property-group {
            margin-bottom: 1.5rem;
        }

        .property-group h4 {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .property-field {
            margin-bottom: 1rem;
        }

        .property-field label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }

        .property-field input,
        .property-field select,
        .property-field textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.875rem;
        }

        .property-field input:focus,
        .property-field select:focus,
        .property-field textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Draggable Elements */
        .draggable-element {
            position: relative;
            border: 2px dashed transparent;
            transition: all 0.2s;
            min-height: 50px;
        }

        .draggable-element:hover {
            border-color: var(--primary-color);
        }

        .draggable-element.selected {
            border-color: var(--primary-color);
            border-style: solid;
        }

        .element-controls {
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            background: var(--primary-color);
            color: white;
            padding: 0.25rem 0.5rem;
            display: none;
            align-items: center;
            justify-content: space-between;
            font-size: 0.75rem;
        }

        .draggable-element.selected .element-controls {
            display: flex;
        }

        .element-controls button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 0.25rem;
        }

        .element-controls button:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Drop Zones */
        .drop-zone {
            min-height: 100px;
            border: 2px dashed #cbd5e1;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .drop-zone.drag-over {
            border-color: var(--primary-color);
            background: rgba(59, 130, 246, 0.05);
            color: var(--primary-color);
        }

        /* Code Editor */
        .code-editor {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: #1e293b;
            z-index: 1000;
            display: none;
        }

        .code-editor.active {
            display: block;
        }

        .code-editor-header {
            padding: 1rem;
            background: #334155;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .code-editor-content {
            height: calc(100% - 60px);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .properties-panel {
                width: 280px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 240px;
            }
            .properties-panel {
                width: 240px;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slide-in {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        /* Loading States */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="page-builder">
        <!-- Left Sidebar - Element Library -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2 class="text-lg font-semibold">Page Builder</h2>
                <p class="text-sm opacity-90">{{ $page->title }}</p>
            </div>

            <div class="sidebar-tabs">
                <div class="sidebar-tab active" data-tab="elements">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="sidebar-tab" data-tab="components">
                    <i class="fas fa-puzzle-piece"></i>
                </div>
                <div class="sidebar-tab" data-tab="templates">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="sidebar-tab" data-tab="media">
                    <i class="fas fa-images"></i>
                </div>
            </div>

            <div class="sidebar-content">
                <!-- Elements Tab -->
                <div class="tab-content active" id="elements-tab">
                    <div class="element-category">
                        <h3>Layout</h3>
                        <div class="element-item" data-element="container">
                            <div class="element-icon">
                                <i class="fas fa-square"></i>
                            </div>
                            <div class="element-name">Container</div>
                        </div>
                        <div class="element-item" data-element="row">
                            <div class="element-icon">
                                <i class="fas fa-grip-lines"></i>
                            </div>
                            <div class="element-name">Row</div>
                        </div>
                        <div class="element-item" data-element="column">
                            <div class="element-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                            <div class="element-name">Column</div>
                        </div>
                        <div class="element-item" data-element="grid">
                            <div class="element-icon">
                                <i class="fas fa-th"></i>
                            </div>
                            <div class="element-name">Grid</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>Content</h3>
                        <div class="element-item" data-element="heading">
                            <div class="element-icon">
                                <i class="fas fa-heading"></i>
                            </div>
                            <div class="element-name">Heading</div>
                        </div>
                        <div class="element-item" data-element="text">
                            <div class="element-icon">
                                <i class="fas fa-paragraph"></i>
                            </div>
                            <div class="element-name">Text</div>
                        </div>
                        <div class="element-item" data-element="image">
                            <div class="element-icon">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="element-name">Image</div>
                        </div>
                        <div class="element-item" data-element="video">
                            <div class="element-icon">
                                <i class="fas fa-video"></i>
                            </div>
                            <div class="element-name">Video</div>
                        </div>
                        <div class="element-item" data-element="button">
                            <div class="element-icon">
                                <i class="fas fa-hand-pointer"></i>
                            </div>
                            <div class="element-name">Button</div>
                        </div>
                        <div class="element-item" data-element="link">
                            <div class="element-icon">
                                <i class="fas fa-link"></i>
                            </div>
                            <div class="element-name">Link</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>Forms</h3>
                        <div class="element-item" data-element="form">
                            <div class="element-icon">
                                <i class="fas fa-wpforms"></i>
                            </div>
                            <div class="element-name">Form</div>
                        </div>
                        <div class="element-item" data-element="input">
                            <div class="element-icon">
                                <i class="fas fa-keyboard"></i>
                            </div>
                            <div class="element-name">Input</div>
                        </div>
                        <div class="element-item" data-element="textarea">
                            <div class="element-icon">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <div class="element-name">Textarea</div>
                        </div>
                        <div class="element-item" data-element="select">
                            <div class="element-icon">
                                <i class="fas fa-list"></i>
                            </div>
                            <div class="element-name">Select</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>Advanced</h3>
                        <div class="element-item" data-element="slider">
                            <div class="element-icon">
                                <i class="fas fa-images"></i>
                            </div>
                            <div class="element-name">Slider</div>
                        </div>
                        <div class="element-item" data-element="accordion">
                            <div class="element-icon">
                                <i class="fas fa-list-ul"></i>
                            </div>
                            <div class="element-name">Accordion</div>
                        </div>
                        <div class="element-item" data-element="tabs">
                            <div class="element-icon">
                                <i class="fas fa-folder"></i>
                            </div>
                            <div class="element-name">Tabs</div>
                        </div>
                        <div class="element-item" data-element="map">
                            <div class="element-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="element-name">Map</div>
                        </div>
                        <div class="element-item" data-element="animation">
                            <div class="element-icon">
                                <i class="fas fa-magic"></i>
                            </div>
                            <div class="element-name">Animation</div>
                        </div>
                        <div class="element-item" data-element="counter">
                            <div class="element-icon">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <div class="element-name">Counter</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>AI Features</h3>
                        <div class="element-item" data-ai="generate-section">
                            <div class="element-icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div class="element-name">AI Section</div>
                        </div>
                        <div class="element-item" data-ai="optimize-content">
                            <div class="element-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <div class="element-name">Optimize Content</div>
                        </div>
                        <div class="element-item" data-ai="suggest-layout">
                            <div class="element-icon">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="element-name">Suggest Layout</div>
                        </div>
                    </div>
                </div>

                <!-- Components Tab -->
                <div class="tab-content" id="components-tab">
                    <div class="element-category">
                        <h3>Saved Components</h3>
                        <div class="element-item" data-component="hero-banner">
                            <div class="element-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="element-name">Hero Banner</div>
                        </div>
                        <div class="element-item" data-component="feature-grid">
                            <div class="element-icon">
                                <i class="fas fa-th"></i>
                            </div>
                            <div class="element-name">Feature Grid</div>
                        </div>
                        <div class="element-item" data-component="testimonial">
                            <div class="element-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <div class="element-name">Testimonial</div>
                        </div>
                        <div class="element-item" data-component="pricing-table">
                            <div class="element-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="element-name">Pricing Table</div>
                        </div>
                        <div class="element-item" data-component="newsletter-signup">
                            <div class="element-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="element-name">Newsletter Signup</div>
                        </div>
                    </div>
                    
                    <div class="element-category">
                        <h3>Create Component</h3>
                        <button onclick="pageBuilder.createComponent()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>
                            Save Current Selection
                        </button>
                    </div>
                </div>

                <!-- Templates Tab -->
                <div class="tab-content" id="templates-tab">
                    <div class="element-category">
                        <h3>Page Templates</h3>
                        <div class="element-item" data-template="hero">
                            <div class="element-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="element-name">Hero Section</div>
                        </div>
                        <div class="element-item" data-template="about">
                            <div class="element-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="element-name">About Section</div>
                        </div>
                        <div class="element-item" data-template="services">
                            <div class="element-icon">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div class="element-name">Services Section</div>
                        </div>
                        <div class="element-item" data-template="contact">
                            <div class="element-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="element-name">Contact Section</div>
                        </div>
                    </div>
                </div>

                <!-- Media Tab -->
                <div class="tab-content" id="media-tab">
                    <div class="element-category">
                        <h3>Media Library</h3>
                        <div class="space-y-2">
                            <div class="element-item" data-media="image">
                                <div class="element-icon">
                                    <i class="fas fa-image"></i>
                                </div>
                                <div class="element-name">Sample Image 1</div>
                            </div>
                            <div class="element-item" data-media="image">
                                <div class="element-icon">
                                    <i class="fas fa-image"></i>
                                </div>
                                <div class="element-name">Sample Image 2</div>
                            </div>
                            <div class="element-item" data-media="video">
                                <div class="element-icon">
                                    <i class="fas fa-video"></i>
                                </div>
                                <div class="element-name">Sample Video</div>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button onclick="pageBuilder.uploadMedia()" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                                <i class="fas fa-upload mr-2"></i>
                                Upload New Media
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Canvas Area -->
        <div class="canvas-area">
            <div class="canvas-toolbar">
                <div class="canvas-controls">
                    <button id="undo-btn" class="p-2 text-gray-600 hover:text-gray-900" title="Undo">
                        <i class="fas fa-undo"></i>
                    </button>
                    <button id="redo-btn" class="p-2 text-gray-600 hover:text-gray-900" title="Redo">
                        <i class="fas fa-redo"></i>
                    </button>
                    <div class="w-px h-6 bg-gray-300"></div>
                    <button id="live-preview-btn" class="p-2 text-gray-600 hover:text-gray-900" title="Live Preview">
                        <i class="fas fa-external-link-alt"></i>
                    </button>
                    <button id="preview-btn" class="p-2 text-gray-600 hover:text-gray-900" title="Preview in New Tab">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button id="code-btn" class="p-2 text-gray-600 hover:text-gray-900" title="Code Editor">
                        <i class="fas fa-code"></i>
                    </button>
                </div>

                <div class="device-toggle">
                    <button class="device-btn active" data-device="desktop">
                        <i class="fas fa-desktop"></i>
                    </button>
                    <button class="device-btn" data-device="tablet">
                        <i class="fas fa-tablet-alt"></i>
                    </button>
                    <button class="device-btn" data-device="mobile">
                        <i class="fas fa-mobile-alt"></i>
                    </button>
                </div>

                <div class="canvas-controls">
                    <button id="save-btn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>
                        Save
                    </button>
                    <button id="publish-btn" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                        <i class="fas fa-rocket mr-2"></i>
                        Publish
                    </button>
                </div>
            </div>

            <div class="canvas-viewport">
                <!-- Builder Canvas -->
                <div class="canvas-frame desktop" id="canvas-frame" style="display: none;">
                    <div class="drop-zone" id="main-drop-zone">
                        <div class="text-center">
                            <i class="fas fa-plus-circle text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500">Drag elements here to start building</p>
                        </div>
                    </div>
                </div>
                
                <!-- Live Preview -->
                <div class="canvas-frame desktop" id="live-preview-frame" style="display: block;">
                    <iframe id="live-preview-iframe" src="{{ ($page->slug === 'home' || $page->slug === '/' || empty($page->slug)) ? url('/') : url('/' . ltrim($page->slug, '/')) }}?builder=1" style="width: 100%; height: 100%; min-height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>

        <!-- Properties Panel -->
        <div class="properties-panel">
            <div class="properties-header">
                <h3 class="text-lg font-semibold">Properties</h3>
                <p class="text-sm text-gray-600" id="selected-element">No element selected</p>
            </div>

            <div class="properties-content" id="properties-content">
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-mouse-pointer text-4xl mb-4"></i>
                    <p>Select an element to edit its properties</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Code Editor Modal -->
    <div class="code-editor" id="code-editor">
        <div class="code-editor-header">
            <h3 class="text-lg font-semibold">Code Editor</h3>
            <div class="flex items-center gap-2">
                <button id="sync-code-btn" class="bg-blue-600 text-white px-3 py-1 rounded text-sm">
                    Sync with Visual
                </button>
                <button id="close-code-btn" class="bg-gray-600 text-white px-3 py-1 rounded text-sm">
                    Close
                </button>
            </div>
        </div>
        <div class="code-editor-content">
            <div id="ace-editor"></div>
        </div>
    </div>

    <script>
        class PageBuilder {
            constructor() {
                this.selectedElement = null;
                this.history = [];
                this.historyIndex = -1;
                this.isCodeMode = false;
                this.currentDevice = 'desktop';
                this.elements = new Map();
                this.elementCounter = 0;
                this.liveSelectedPath = null;
                
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.setupDragSources();
                console.log('Page builder initialized');
            }

            setupEventListeners() {
                // Sidebar tabs
                document.querySelectorAll('.sidebar-tab').forEach(tab => {
                    tab.addEventListener('click', (e) => {
                        const tabName = e.currentTarget?.dataset?.tab;
                        console.log('Tab clicked:', tabName);
                        this.switchTab(tabName);
                    });
                });

                // Device toggle
                document.querySelectorAll('.device-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        this.switchDevice(e.target.dataset.device);
                    });
                });

                // Toolbar buttons
                const undoBtn = document.getElementById('undo-btn');
                const redoBtn = document.getElementById('redo-btn');
                const livePreviewBtn = document.getElementById('live-preview-btn');
                const previewBtn = document.getElementById('preview-btn');
                const codeBtn = document.getElementById('code-btn');
                const saveBtn = document.getElementById('save-btn');
                const publishBtn = document.getElementById('publish-btn');
                const closeCodeBtn = document.getElementById('close-code-btn');
                const syncCodeBtn = document.getElementById('sync-code-btn');

                if (undoBtn) undoBtn.addEventListener('click', () => this.undo());
                if (redoBtn) redoBtn.addEventListener('click', () => this.redo());
                if (livePreviewBtn) livePreviewBtn.addEventListener('click', () => this.toggleLivePreview());
                if (previewBtn) previewBtn.addEventListener('click', () => this.preview());
                if (codeBtn) codeBtn.addEventListener('click', () => this.toggleCodeEditor());
                if (saveBtn) saveBtn.addEventListener('click', () => this.save());
                if (publishBtn) publishBtn.addEventListener('click', () => this.publish());
                if (closeCodeBtn) closeCodeBtn.addEventListener('click', () => this.toggleCodeEditor());
                if (syncCodeBtn) syncCodeBtn.addEventListener('click', () => this.syncCodeWithVisual());

                // Receive selection from live iframe
                window.addEventListener('message', (event) => {
                    const data = event.data || {};
                    if (data.type === 'builder.select' && typeof data.path === 'string') {
                        this.highlightLiveSelection(data.path);
                        this.selectLiveElement(data.path);
                    }
                    if (data.type === 'builder.mutated') {
                        this.attachIframeAutoHeight();
                    }
                });
            }

            setupDragSources() {
                // Make library items draggable and store payload on the parent builder
                document.querySelectorAll('.element-item').forEach(item => {
                    item.setAttribute('draggable', 'true');
                    item.addEventListener('dragstart', (e) => {
                        const payload = {
                            element: item.dataset.element,
                            media: item.dataset.media,
                            component: item.dataset.component,
                            ai: item.dataset.ai
                        };
                        // Keep a copy on the builder instance (usable by iframe)
                        this.dragPayload = payload;
                        try { e.dataTransfer.setData('text/plain', JSON.stringify(payload)); } catch(_) {}
                    });
                });
            }

            switchTab(tabName) {
                console.log('Switching to tab:', tabName);
                
                // Update tab buttons
                document.querySelectorAll('.sidebar-tab').forEach(tab => {
                    tab.classList.remove('active');
                });
                const activeTab = document.querySelector(`[data-tab="${tabName}"]`);
                if (activeTab) {
                    activeTab.classList.add('active');
                }

                // Update tab content
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });
                
                const targetTab = document.getElementById(`${tabName}-tab`);
                if (targetTab) {
                    targetTab.classList.add('active');
                    console.log('Tab content activated:', targetTab.id);
                } else {
                    console.log('Tab content not found:', `${tabName}-tab`);
                }
            }

            switchDevice(device) {
                this.currentDevice = device;
                console.log('Device switched to:', device);
                document.querySelectorAll('.device-btn').forEach(btn => btn.classList.remove('active'));
                const activeBtn = document.querySelector(`.device-btn[data-device="${device}"]`);
                if (activeBtn) activeBtn.classList.add('active');
                const frame = document.getElementById('live-preview-frame');
                if (frame) {
                    frame.classList.remove('desktop','tablet','mobile');
                    frame.classList.add(device);
                    this.attachIframeAutoHeight();
                }
            }

            // Toolbar actions
            undo() { try { window.history.back(); } catch (_) {} }
            redo() { try { window.history.forward(); } catch (_) {} }
            toggleLivePreview() { this.updateLivePreview(); }
            preview() { window.open('{{ route('builder.sandbox') }}', '_blank'); }
            toggleCodeEditor() {
                const codeEditor = document.getElementById('code-editor');
                if (!codeEditor) return;
                this.isCodeMode = !this.isCodeMode;
                codeEditor.classList.toggle('active');
            }
            save() { this.autoSave(); }
            publish() { this.autoSave(); this.showNotification('Published (sandbox)', 'success'); }
            syncCodeWithVisual() { this.aceEditor && this.aceEditor.setValue(this.generateHTML()); }

        }

        // Initialize page builder when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Page builder initializing...');
            window.pageBuilder = new PageBuilder();
            console.log('Page builder initialized successfully');
        });
    </script>
</body>
</html>
                        <button onclick="pageBuilder.deleteElement('${elementId}')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                `;
                element.appendChild(controls);

                // Add element content based on type
                const content = this.createElementContent(elementType);
                element.appendChild(content);

                // Add click handler for selection
                element.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.selectElement(element);
                });

                return element;
            }

            createElementContent(elementType) {
                const content = document.createElement('div');
                content.className = 'element-content';

                switch (elementType) {
                    case 'heading':
                        content.innerHTML = '<h2 contenteditable="true">Heading Text</h2>';
                        break;
                    case 'text':
                        content.innerHTML = '<p contenteditable="true">Click to edit this text...</p>';
                        break;
                    case 'button':
                        content.innerHTML = '<button class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Button</button>';
                        break;
                    case 'image':
                        content.innerHTML = '<div class="bg-gray-200 h-32 flex items-center justify-center text-gray-500"><i class="fas fa-image text-2xl"></i></div>';
                        break;
                    case 'container':
                        content.innerHTML = '<div class="border-2 border-dashed border-gray-300 p-4 min-h-20">Container</div>';
                        break;
                    case 'form':
                        content.innerHTML = `
                            <form class="space-y-4">
                                <input type="text" placeholder="Name" class="w-full p-2 border rounded">
                                <input type="email" placeholder="Email" class="w-full p-2 border rounded">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
                            </form>
                        `;
                        break;
                    case 'animation':
                        content.innerHTML = `
                            <div class="p-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg animate-pulse">
                                <h3 class="text-lg font-bold">Animated Element</h3>
                                <p>This element has animations!</p>
                            </div>
                        `;
                        break;
                    case 'counter':
                        content.innerHTML = `
                            <div class="text-center p-6 bg-blue-50 rounded-lg">
                                <div class="text-4xl font-bold text-blue-600 counter" data-target="100">0</div>
                                <p class="text-gray-600 mt-2">Counter Element</p>
                            </div>
                        `;
                        break;
                    case 'slider':
                        content.innerHTML = `
                            <div class="relative bg-gray-200 rounded-lg overflow-hidden">
                                <div class="slider-container">
                                    <div class="slide active bg-blue-500 h-32 flex items-center justify-center text-white">
                                        <span>Slide 1</span>
                                    </div>
                                    <div class="slide bg-green-500 h-32 flex items-center justify-center text-white">
                                        <span>Slide 2</span>
                                    </div>
                                    <div class="slide bg-red-500 h-32 flex items-center justify-center text-white">
                                        <span>Slide 3</span>
                                    </div>
                                </div>
                                <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex space-x-2">
                                    <button class="w-2 h-2 bg-white rounded-full"></button>
                                    <button class="w-2 h-2 bg-gray-400 rounded-full"></button>
                                    <button class="w-2 h-2 bg-gray-400 rounded-full"></button>
                                </div>
                            </div>
                        `;
                        break;
                    default:
                        content.innerHTML = `<div class="p-4 bg-gray-100 rounded">${elementType}</div>`;
                }

                return content;
            }

            selectElement(element) {
                // Remove previous selection
                document.querySelectorAll('.draggable-element').forEach(el => {
                    el.classList.remove('selected');
                });

                // Select new element
                element.classList.add('selected');
                this.selectedElement = element;

                // Update properties panel
                this.updatePropertiesPanel(element);
            }

            updatePropertiesPanel(element) {
                const elementId = element.dataset.elementId;
                const elementType = element.dataset.elementType;
                const elementData = this.elements.get(elementId);

                document.getElementById('selected-element').textContent = elementType;

                const propertiesContent = document.getElementById('properties-content');
                propertiesContent.innerHTML = this.generatePropertiesHTML(elementType, elementData);
            }

            generatePropertiesHTML(elementType, elementData) {
                let html = '';

                // Common properties
                html += `
                    <div class="property-group">
                        <h4>General</h4>
                        <div class="property-field">
                            <label>Element ID</label>
                            <input type="text" value="${elementData.element.dataset.elementId}" readonly>
                        </div>
                        <div class="property-field">
                            <label>Element Type</label>
                            <input type="text" value="${elementType}" readonly>
                        </div>
                    </div>
                `;

                // Style properties
                html += `
                    <div class="property-group">
                        <h4>Style</h4>
                        <div class="property-field">
                            <label>Background Color</label>
                            <input type="color" value="#ffffff">
                        </div>
                        <div class="property-field">
                            <label>Text Color</label>
                            <input type="color" value="#000000">
                        </div>
                        <div class="property-field">
                            <label>Padding</label>
                            <input type="text" placeholder="0px">
                        </div>
                        <div class="property-field">
                            <label>Margin</label>
                            <input type="text" placeholder="0px">
                        </div>
                    </div>
                `;

                // Element-specific properties
                switch (elementType) {
                    case 'heading':
                        html += `
                            <div class="property-group">
                                <h4>Heading</h4>
                                <div class="property-field">
                                    <label>Level</label>
                                    <select>
                                        <option value="h1">H1</option>
                                        <option value="h2" selected>H2</option>
                                        <option value="h3">H3</option>
                                        <option value="h4">H4</option>
                                        <option value="h5">H5</option>
                                        <option value="h6">H6</option>
                                    </select>
                                </div>
                                <div class="property-field">
                                    <label>Font Size</label>
                                    <input type="text" placeholder="24px">
                                </div>
                            </div>
                        `;
                        break;
                    case 'button':
                        html += `
                            <div class="property-group">
                                <h4>Button</h4>
                                <div class="property-field">
                                    <label>Text</label>
                                    <input type="text" value="Button">
                                </div>
                                <div class="property-field">
                                    <label>Link</label>
                                    <input type="url" placeholder="https://">
                                </div>
                                <div class="property-field">
                                    <label>Style</label>
                                    <select>
                                        <option value="primary">Primary</option>
                                        <option value="secondary">Secondary</option>
                                        <option value="success">Success</option>
                                        <option value="danger">Danger</option>
                                    </select>
                                </div>
                            </div>
                        `;
                        break;
                }

                return html;
            }

            duplicateElement(elementId) {
                const elementData = this.elements.get(elementId);
                if (elementData) {
                    const newElementId = `element-${++this.elementCounter}`;
                    const newElement = elementData.element.cloneNode(true);
                    newElement.dataset.elementId = newElementId;
                    
                    elementData.element.parentNode.insertBefore(newElement, elementData.element.nextSibling);
                    this.elements.set(newElementId, { type: elementData.type, element: newElement });
                    
                    this.selectElement(newElement);
                    this.saveToHistory();
                }
            }

            deleteElement(elementId) {
                const elementData = this.elements.get(elementId);
                if (elementData) {
                    elementData.element.remove();
                    this.elements.delete(elementId);
                    this.selectedElement = null;
                    this.updatePropertiesPanel();
                    this.saveToHistory();
                }
            }

            saveToHistory() {
                const state = this.serializePage();
                this.history = this.history.slice(0, this.historyIndex + 1);
                this.history.push(state);
                this.historyIndex++;
                
                // Limit history to 50 states
                if (this.history.length > 50) {
                    this.history.shift();
                    this.historyIndex--;
                }
            }

            undo() {
                if (this.historyIndex > 0) {
                    this.historyIndex--;
                    this.restoreFromHistory(this.history[this.historyIndex]);
                }
            }

            redo() {
                if (this.historyIndex < this.history.length - 1) {
                    this.historyIndex++;
                    this.restoreFromHistory(this.history[this.historyIndex]);
                }
            }

            serializePage() {
                const canvas = document.getElementById('main-drop-zone');
                return {
                    html: canvas.innerHTML,
                    elements: Array.from(this.elements.entries()),
                    device: this.currentDevice
                };
            }

            restoreFromHistory(state) {
                const canvas = document.getElementById('main-drop-zone');
                canvas.innerHTML = state.html;
                
                // Rebuild elements map
                this.elements.clear();
                state.elements.forEach(([id, data]) => {
                    const element = document.querySelector(`[data-element-id="${id}"]`);
                    if (element) {
                        this.elements.set(id, { type: data.type, element: element });
                    }
                });
            }

            toggleCodeEditor() {
                const codeEditor = document.getElementById('code-editor');
                this.isCodeMode = !this.isCodeMode;
                
                if (this.isCodeMode) {
                    codeEditor.classList.add('active');
                    this.aceEditor.setValue(this.generateHTML());
                } else {
                    codeEditor.classList.remove('active');
                }
            }

            generateHTML() {
                const canvas = document.getElementById('main-drop-zone');
                return canvas.innerHTML;
            }

            updateVisualFromCode(html) {
                const canvas = document.getElementById('main-drop-zone');
                canvas.innerHTML = html;
                this.saveToHistory();
            }

            syncCodeWithVisual() {
                this.aceEditor.setValue(this.generateHTML());
            }

            preview() {
                const html = this.generateHTML();
                const previewWindow = window.open('', '_blank');
                previewWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Preview - Page</title>
                        <script src="https://cdn.tailwindcss.com"></script>
                        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                    </head>
                    <body>
                        ${html}
                    </body>
                    </html>
                `);
            }

            autoSave() {
                // Auto-save functionality
                console.log('Auto-saving...');
                this.save(true);
            }

            save(isAutoSave = false) {
                const pageData = {
                    id: 10,
                    content: this.generateHTML(),
                    elements: Array.from(this.elements.entries()).map(([id, data]) => ({
                        id: id,
                        type: data.type,
                        properties: this.getElementProperties(data.element)
                    })),
                    device: this.currentDevice,
                    lastModified: new Date().toISOString()
                };

                fetch('/admin/page-builder/save/10', {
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
                        if (!isAutoSave) {
                            this.showNotification('Page saved successfully!', 'success');
                        }
                    } else {
                        this.showNotification('Error saving page: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    this.showNotification('Error saving page: ' + error.message, 'error');
                });
            }

            publish() {
                this.save();
                // Add publish logic here
                this.showNotification('Page published successfully!', 'success');
            }

            loadPageContent() {
                // Load existing page content
                fetch('/admin/page-builder/load/10')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.content) {
                        const canvas = document.getElementById('main-drop-zone');
                        canvas.innerHTML = data.content;
                        canvas.classList.remove('drop-zone');
                    }
                })
                .catch(error => {
                    console.log('No existing content found');
                });
            }

            getElementProperties(element) {
                // Extract properties from element
                return {
                    classes: element.className,
                    styles: element.style.cssText,
                    attributes: Array.from(element.attributes).reduce((acc, attr) => {
                        acc[attr.name] = attr.value;
                        return acc;
                    }, {})
                };
            }

            showNotification(message, type = 'info') {
                // Simple notification system
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-md text-white z-50 ${
                    type === 'success' ? 'bg-green-600' : 
                    type === 'error' ? 'bg-red-600' : 'bg-blue-600'
                }`;
                notification.textContent = message;
                
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.remove();
                }, 3000);
            }

            // AI Features
            handleAIElement(aiType, container) {
                switch (aiType) {
                    case 'generate-section':
                        this.generateAISection(container);
                        break;
                    case 'optimize-content':
                        this.optimizeContent();
                        break;
                    case 'suggest-layout':
                        this.suggestLayout();
                        break;
                }
            }

            generateAISection(container) {
                const prompt = prompt('Describe the section you want to generate:');
                if (!prompt) return;

                this.showNotification('Generating AI section...', 'info');
                
                // Simulate AI generation (in real implementation, call AI API)
                setTimeout(() => {
                    const elementId = `element-${++this.elementCounter}`;
                    const element = document.createElement('div');
                    element.className = 'draggable-element';
                    element.dataset.elementId = elementId;
                    element.dataset.elementType = 'ai-generated';

                    const content = document.createElement('div');
                    content.className = 'element-content';
                    content.innerHTML = `
                        <div class="p-6 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg border border-blue-200">
                            <h3 class="text-xl font-bold text-gray-800 mb-3">AI Generated Section</h3>
                            <p class="text-gray-600 mb-4">${prompt}</p>
                            <div class="flex space-x-4">
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white mb-2">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <p class="text-sm text-gray-600">Feature 1</p>
                                </div>
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center text-white mb-2">
                                        <i class="fas fa-heart"></i>
                                    </div>
                                    <p class="text-sm text-gray-600">Feature 2</p>
                                </div>
                                <div class="text-center">
                                    <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center text-white mb-2">
                                        <i class="fas fa-rocket"></i>
                                    </div>
                                    <p class="text-sm text-gray-600">Feature 3</p>
                                </div>
                            </div>
                        </div>
                    `;

                    element.appendChild(content);
                    container.appendChild(element);
                    this.elements.set(elementId, { type: 'ai-generated', element: element });
                    this.selectElement(element);
                    this.saveToHistory();
                    this.showNotification('AI section generated successfully!', 'success');
                }, 2000);
            }

            optimizeContent() {
                if (!this.selectedElement) {
                    this.showNotification('Please select an element to optimize', 'error');
                    return;
                }

                this.showNotification('Optimizing content with AI...', 'info');
                
                // Simulate AI optimization
                setTimeout(() => {
                    const content = this.selectedElement.querySelector('.element-content');
                    if (content) {
                        // Add optimization suggestions
                        const suggestions = document.createElement('div');
                        suggestions.className = 'mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded';
                        suggestions.innerHTML = `
                            <h4 class="font-semibold text-yellow-800 mb-2">AI Optimization Suggestions:</h4>
                            <ul class="text-sm text-yellow-700 space-y-1">
                                <li>• Consider adding more descriptive text</li>
                                <li>• Optimize for mobile responsiveness</li>
                                <li>• Add call-to-action buttons</li>
                            </ul>
                        `;
                        content.appendChild(suggestions);
                    }
                    this.showNotification('Content optimization complete!', 'success');
                }, 1500);
            }

            suggestLayout() {
                this.showNotification('Generating layout suggestions...', 'info');
                
                // Simulate AI layout suggestions
                setTimeout(() => {
                    const suggestions = [
                        'Hero Section with Call-to-Action',
                        'Features Grid Layout',
                        'Testimonials Carousel',
                        'Contact Form Section'
                    ];

                    const modal = document.createElement('div');
                    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
                    modal.innerHTML = `
                        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
                            <h3 class="text-lg font-semibold mb-4">AI Layout Suggestions</h3>
                            <div class="space-y-2">
                                ${suggestions.map(suggestion => `
                                    <button class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded border" 
                                            onclick="pageBuilder.applyLayoutSuggestion('${suggestion}')">
                                        ${suggestion}
                                    </button>
                                `).join('')}
                            </div>
                            <button onclick="this.closest('.fixed').remove()" 
                                    class="mt-4 w-full bg-gray-600 text-white py-2 rounded">
                                Close
                            </button>
                        </div>
                    `;
                    
                    document.body.appendChild(modal);
                    this.showNotification('Layout suggestions ready!', 'success');
                }, 1000);
            }

            applyLayoutSuggestion(suggestion) {
                const canvas = document.getElementById('main-drop-zone');
                
                // Remove existing content
                canvas.innerHTML = '';
                canvas.classList.remove('drop-zone');
                
                // Apply suggested layout
                let layoutHTML = '';
                switch (suggestion) {
                    case 'Hero Section with Call-to-Action':
                        layoutHTML = `
                            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20 text-center">
                                <h1 class="text-5xl font-bold mb-6">Welcome to Our Service</h1>
                                <p class="text-xl mb-8 max-w-2xl mx-auto">Transform your business with our innovative solutions</p>
                                <button class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                    Get Started
                                </button>
                            </div>
                        `;
                        break;
                    case 'Features Grid Layout':
                        layoutHTML = `
                            <div class="py-16 bg-gray-50">
                                <div class="max-w-6xl mx-auto px-4">
                                    <h2 class="text-3xl font-bold text-center mb-12">Our Features</h2>
                                    <div class="grid md:grid-cols-3 gap-8">
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-rocket text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Fast Performance</h3>
                                            <p class="text-gray-600">Lightning-fast loading times</p>
                                        </div>
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-shield-alt text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Secure</h3>
                                            <p class="text-gray-600">Enterprise-grade security</p>
                                        </div>
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-cog text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Customizable</h3>
                                            <p class="text-gray-600">Fully customizable solutions</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        break;
                }
                
                canvas.innerHTML = layoutHTML;
                this.saveToHistory();
                document.querySelector('.fixed.inset-0').remove();
                this.showNotification('Layout applied successfully!', 'success');
            }

            // Live Preview Functionality
            toggleLivePreview() {
                const canvasFrame = document.getElementById('canvas-frame');
                const livePreviewFrame = document.getElementById('live-preview-frame');
                const livePreviewBtn = document.getElementById('live-preview-btn');
                
                if (livePreviewFrame.style.display === 'none') {
                    // Switch to live preview
                    canvasFrame.style.display = 'none';
                    livePreviewFrame.style.display = 'block';
                    livePreviewBtn.classList.add('bg-blue-600', 'text-white');
                    livePreviewBtn.classList.remove('text-gray-600');
                    
                    this.updateLivePreview();
                } else {
                    // Switch back to builder
                    canvasFrame.style.display = 'block';
                    livePreviewFrame.style.display = 'none';
                    livePreviewBtn.classList.remove('bg-blue-600', 'text-white');
                    livePreviewBtn.classList.add('text-gray-600');
                }
            }

            highlightLiveSelection(cssPath) {
                const iframe = document.getElementById('live-preview-iframe');
                const doc = iframe?.contentDocument;
                if (!doc) return;
                try {
                    // Remove previous highlight if any
                    doc.querySelectorAll('[data-builder-selected]')
                        .forEach(el => el.removeAttribute('data-builder-selected'));
                    const el = doc.querySelector(cssPath);
                    if (el) {
                        el.setAttribute('data-builder-selected', '1');
                        const styleId = 'builder-live-style';
                        if (!doc.getElementById(styleId)) {
                            const s = doc.createElement('style');
                            s.id = styleId;
                            s.textContent = '[data-builder-selected]{outline:2px solid #2563eb; outline-offset:2px;}';
                            doc.head.appendChild(s);
                        }
                    }
                } catch (e) {}
            }

            selectLiveElement(cssPath) {
                this.liveSelectedPath = cssPath;
                const iframe = document.getElementById('live-preview-iframe');
                const doc = iframe?.contentDocument;
                if (!doc) return;
                const el = doc.querySelector(cssPath);
                if (!el) return;

                const selectedLabel = document.getElementById('selected-element');
                if (selectedLabel) {
                    selectedLabel.textContent = `${el.tagName.toLowerCase()}${el.id ? '#' + el.id : ''}${el.className ? '.' + el.className.toString().trim().replace(/\s+/g,'.') : ''}`;
                }
                this.renderLiveProperties(el);
            }

            renderLiveProperties(el) {
                const panel = document.getElementById('properties-content');
                if (!panel) return;
                const getText = () => {
                    // Prefer text for simple tags, innerHTML for complex children
                    const simple = ['h1','h2','h3','h4','h5','h6','p','a','button','span','div'];
                    if (simple.includes(el.tagName.toLowerCase()) && el.children.length === 0) {
                        return el.textContent;
                    }
                    return el.innerHTML;
                };

                panel.innerHTML = `
                    <div class="property-group">
                        <h4>Content</h4>
                        <div class="property-field">
                            <label>Text/HTML</label>
                            <textarea id="prop-text" rows="5" style="width:100%;padding:.5rem;border:1px solid #d1d5db;border-radius:.375rem;">${getText()}</textarea>
                        </div>
                    </div>
                    <div class="property-group">
                        <h4>Attributes</h4>
                        <div class="property-field">
                            <label>CSS Classes</label>
                            <input id="prop-classes" type="text" value="${(el.className||'').toString()}" />
                        </div>
                        <div class="property-field">
                            <label>ID</label>
                            <input id="prop-id" type="text" value="${el.id||''}" />
                        </div>
                    </div>
                `;

                // Bind events
                const textEl = panel.querySelector('#prop-text');
                const clsEl = panel.querySelector('#prop-classes');
                const idEl = panel.querySelector('#prop-id');
                const applyHeight = () => this.attachIframeAutoHeight();

                if (textEl) {
                    let t;
                    textEl.addEventListener('input', () => {
                        clearTimeout(t); t = setTimeout(() => {
                            try {
                                // Heuristic: if original had children, treat as HTML, else text
                                if (el.children.length === 0) {
                                    el.textContent = textEl.value;
                                } else {
                                    el.innerHTML = textEl.value;
                                }
                                applyHeight();
                            } catch(_) {}
                        }, 250);
                    });
                }
                if (clsEl) {
                    clsEl.addEventListener('input', () => {
                        el.className = clsEl.value;
                        applyHeight();
                    });
                }
                if (idEl) {
                    idEl.addEventListener('input', () => {
                        el.id = idEl.value;
                        applyHeight();
                    });
                }
            }

            updateLivePreview() {
                const iframe = document.getElementById('live-preview-iframe');
                // If we're using the live URL, just sync height after load
                if (iframe && !iframe.srcdoc) {
                    this.attachIframeAutoHeight();
                } else if (iframe && iframe.srcdoc) {
                    const html = this.generateFullPageHTML();
                    iframe.srcdoc = html;
                }
            }

            attachIframeAutoHeight() {
                const iframe = document.getElementById('live-preview-iframe');
                if (!iframe) return;
                
                // Force iframe to fill the full canvas height immediately
                const setFullHeight = () => {
                    const canvasFrame = document.getElementById('live-preview-frame');
                    if (canvasFrame) {
                        const canvasHeight = canvasFrame.offsetHeight;
                        iframe.style.height = canvasHeight + 'px';
                        iframe.style.minHeight = canvasHeight + 'px';
                        iframe.style.maxHeight = 'none';
                    }
                };
                
                // Set height immediately and repeatedly
                setFullHeight();
                
                // Also set height based on content if it's larger
                const setHeight = () => {
                    try {
                        const doc = iframe.contentDocument;
                        if (!doc) return;
                        const body = doc.body, html = doc.documentElement;
                        const contentHeight = Math.max(
                            body.scrollHeight,
                            body.offsetHeight,
                            html.clientHeight,
                            html.scrollHeight,
                            html.offsetHeight
                        );
                        // Use the larger of canvas height or content height
                        const canvasFrame = document.getElementById('live-preview-frame');
                        const canvasHeight = canvasFrame ? canvasFrame.offsetHeight : 600;
                        const finalHeight = Math.max(canvasHeight, contentHeight);
                        iframe.style.height = finalHeight + 'px';
                        iframe.style.minHeight = finalHeight + 'px';
                        iframe.style.maxHeight = 'none';
                    } catch (e) {
                        // If we can't access the iframe content, just use canvas height
                        setFullHeight();
                    }
                };
                
                iframe.addEventListener('load', () => {
                    setHeight();
                    try {
                        const doc = iframe.contentDocument;
                        if (!doc) return;
                        const ro = new ResizeObserver(() => setHeight());
                        ro.observe(doc.documentElement);
                        // Fallback periodic check
                        setTimeout(setHeight, 300);
                        setTimeout(setHeight, 1000);
                    } catch (e) {}
                });
                
                // Multiple attempts to ensure height is set
                setTimeout(setFullHeight, 100);
                setTimeout(setFullHeight, 500);
                setTimeout(setFullHeight, 1000);
                setTimeout(setFullHeight, 2000);
                
                // Also set on window resize
                window.addEventListener('resize', setFullHeight);
            }

            generateFullPageHTML() {
                const content = this.generateHTML();
                return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Preview</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; }
        .draggable-element { position: relative; }
        .draggable-element:hover { outline: 2px dashed #3b82f6; }
        .element-controls { display: none; }
        .draggable-element:hover .element-controls { display: flex; }
    </style>
</head>
<body>
    ${content}
    <script>
        // Make elements editable in live preview
        document.addEventListener('click', function(e) {
            if (e.target.closest('.draggable-element')) {
                const element = e.target.closest('.draggable-element');
                if (element.querySelector('[contenteditable]')) {
                    element.querySelector('[contenteditable]').focus();
                }
            }
        });
    </script>
</body>
</html>`;
            }

            // Component Functionality
            addComponent(componentType, container) {
                const elementId = `element-${++this.elementCounter}`;
                const element = document.createElement('div');
                element.className = 'draggable-element';
                element.dataset.elementId = elementId;
                element.dataset.elementType = componentType;

                const content = document.createElement('div');
                content.className = 'element-content';
                content.innerHTML = this.getComponentHTML(componentType);

                element.appendChild(content);
                container.appendChild(element);
                this.elements.set(elementId, { type: componentType, element: element });
                
                this.selectElement(element);
                this.saveToHistory();
            }

            getComponentHTML(componentType) {
                switch (componentType) {
                    case 'hero-banner':
                        return `
                            <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20 text-center">
                                <h1 class="text-5xl font-bold mb-6">Hero Banner</h1>
                                <p class="text-xl mb-8 max-w-2xl mx-auto">This is a professional hero banner component</p>
                                <button class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                                    Call to Action
                                </button>
                            </div>
                        `;
                    case 'feature-grid':
                        return `
                            <div class="py-16 bg-gray-50">
                                <div class="max-w-6xl mx-auto px-4">
                                    <h2 class="text-3xl font-bold text-center mb-12">Feature Grid</h2>
                                    <div class="grid md:grid-cols-3 gap-8">
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-rocket text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Feature 1</h3>
                                            <p class="text-gray-600">Description of feature 1</p>
                                        </div>
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-shield-alt text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Feature 2</h3>
                                            <p class="text-gray-600">Description of feature 2</p>
                                        </div>
                                        <div class="text-center p-6 bg-white rounded-lg shadow">
                                            <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                                <i class="fas fa-cog text-white text-2xl"></i>
                                            </div>
                                            <h3 class="text-xl font-semibold mb-3">Feature 3</h3>
                                            <p class="text-gray-600">Description of feature 3</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    case 'testimonial':
                        return `
                            <div class="py-16 bg-white">
                                <div class="max-w-4xl mx-auto px-4 text-center">
                                    <div class="bg-gray-50 p-8 rounded-lg">
                                        <i class="fas fa-quote-left text-4xl text-blue-600 mb-4"></i>
                                        <p class="text-xl text-gray-700 mb-6">"This is an amazing testimonial component that showcases customer feedback beautifully."</p>
                                        <div class="flex items-center justify-center">
                                            <img src="https://via.placeholder.com/60" alt="Customer" class="w-15 h-15 rounded-full mr-4">
                                            <div>
                                                <h4 class="font-semibold text-gray-900">John Doe</h4>
                                                <p class="text-gray-600">CEO, Company Inc.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    case 'pricing-table':
                        return `
                            <div class="py-16 bg-gray-50">
                                <div class="max-w-6xl mx-auto px-4">
                                    <h2 class="text-3xl font-bold text-center mb-12">Pricing Plans</h2>
                                    <div class="grid md:grid-cols-3 gap-8">
                                        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                                            <h3 class="text-2xl font-bold mb-4">Basic</h3>
                                            <div class="text-4xl font-bold text-blue-600 mb-6">$29<span class="text-lg text-gray-600">/mo</span></div>
                                            <ul class="space-y-3 mb-8">
                                                <li>Feature 1</li>
                                                <li>Feature 2</li>
                                                <li>Feature 3</li>
                                            </ul>
                                            <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">Choose Plan</button>
                                        </div>
                                        <div class="bg-white rounded-lg shadow-lg p-8 text-center border-2 border-blue-600 relative">
                                            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-blue-600 text-white px-4 py-1 rounded-full text-sm">Popular</div>
                                            <h3 class="text-2xl font-bold mb-4">Pro</h3>
                                            <div class="text-4xl font-bold text-blue-600 mb-6">$59<span class="text-lg text-gray-600">/mo</span></div>
                                            <ul class="space-y-3 mb-8">
                                                <li>All Basic features</li>
                                                <li>Feature 4</li>
                                                <li>Feature 5</li>
                                            </ul>
                                            <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">Choose Plan</button>
                                        </div>
                                        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                                            <h3 class="text-2xl font-bold mb-4">Enterprise</h3>
                                            <div class="text-4xl font-bold text-blue-600 mb-6">$99<span class="text-lg text-gray-600">/mo</span></div>
                                            <ul class="space-y-3 mb-8">
                                                <li>All Pro features</li>
                                                <li>Feature 6</li>
                                                <li>Feature 7</li>
                                            </ul>
                                            <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">Choose Plan</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    case 'newsletter-signup':
                        return `
                            <div class="py-16 bg-blue-600 text-white">
                                <div class="max-w-4xl mx-auto px-4 text-center">
                                    <h2 class="text-3xl font-bold mb-4">Stay Updated</h2>
                                    <p class="text-xl mb-8">Subscribe to our newsletter for the latest updates and news.</p>
                                    <form class="max-w-md mx-auto flex">
                                        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-l-lg text-gray-900">
                                        <button type="submit" class="bg-white text-blue-600 px-6 py-3 rounded-r-lg font-semibold hover:bg-gray-100">
                                            Subscribe
                                        </button>
                                    </form>
                                </div>
                            </div>
                        `;
                    default:
                        return `<div class="p-4 bg-gray-100 rounded">${componentType}</div>`;
                }
            }

            // Media Functionality
            addMedia(mediaType, container) {
                const elementId = `element-${++this.elementCounter}`;
                const element = document.createElement('div');
                element.className = 'draggable-element';
                element.dataset.elementId = elementId;
                element.dataset.elementType = mediaType;

                const content = document.createElement('div');
                content.className = 'element-content';
                
                if (mediaType === 'image') {
                    content.innerHTML = `
                        <div class="bg-gray-200 h-48 flex items-center justify-center text-gray-500 rounded-lg">
                            <div class="text-center">
                                <i class="fas fa-image text-4xl mb-2"></i>
                                <p>Sample Image</p>
                            </div>
                        </div>
                    `;
                } else if (mediaType === 'video') {
                    content.innerHTML = `
                        <div class="bg-gray-200 h-48 flex items-center justify-center text-gray-500 rounded-lg">
                            <div class="text-center">
                                <i class="fas fa-video text-4xl mb-2"></i>
                                <p>Sample Video</p>
                            </div>
                        </div>
                    `;
                }

                element.appendChild(content);
                container.appendChild(element);
                this.elements.set(elementId, { type: mediaType, element: element });
                
                this.selectElement(element);
                this.saveToHistory();
            }

            // Additional functionality
            createComponent() {
                if (!this.selectedElement) {
                    this.showNotification('Please select an element to save as component', 'error');
                    return;
                }

                const componentName = prompt('Enter component name:');
                if (!componentName) return;

                // In a real implementation, this would save to the database
                this.showNotification(`Component "${componentName}" saved successfully!`, 'success');
            }

            uploadMedia() {
                // In a real implementation, this would open a file upload dialog
                this.showNotification('Media upload feature coming soon!', 'info');
            }
        }

        // Initialize page builder when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Page builder initializing...');
            window.pageBuilder = new PageBuilder();
            console.log('Page builder initialized successfully');
        });
    </script>
</body>
</html>
