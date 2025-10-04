<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Enhanced Page Builder - {{ $page->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.11/dist/interact.min.js"></script>
    <script src="https://unpkg.com/@wotz/livewire-sortablejs@1.0.0/dist/livewire-sortable.js"></script>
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
            height: 100vh;
            width: 100vw;
        }

        /* Top Navigation Bar */
        .top-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #1e293b;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1rem;
            z-index: 1001;
            border-bottom: 1px solid #334155;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .nav-brand i {
            color: #3b82f6;
        }

        .nav-breadcrumb {
            color: #94a3b8;
            font-size: 0.9rem;
        }

        .nav-center {
            display: flex;
            align-items: center;
        }

        .nav-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            padding: 0.5rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .nav-btn:hover {
            background: #334155;
            color: white;
        }

        .nav-divider {
            width: 1px;
            height: 20px;
            background: #334155;
            margin: 0 0.5rem;
        }

        .nav-right {
            display: flex;
            align-items: center;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-btn-primary {
            background: #3b82f6;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .nav-btn-primary:hover {
            background: #2563eb;
        }

        .nav-btn-success {
            background: #10b981;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .nav-btn-success:hover {
            background: #059669;
        }

        .page-builder {
            display: flex;
            height: calc(100vh - 60px);
            width: 100vw;
            background: #f1f5f9;
            position: fixed;
            top: 60px;
            left: 0;
            z-index: 1000;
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

        .live-preview-frame {
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            min-height: 100%;
            height: 100%;
            width: 100%;
            max-width: none;
            position: relative;
            overflow: hidden;
            display: none;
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

        /* Draggable Blocks */
        .draggable-block {
            position: relative;
            border: 2px dashed transparent;
            transition: all 0.2s;
            min-height: 50px;
            margin-bottom: 1rem;
        }

        .draggable-block:hover {
            border-color: var(--primary-color);
        }

        .draggable-block.selected {
            border-color: var(--primary-color);
            border-style: solid;
        }

        .block-controls {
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
            z-index: 10;
        }

        .draggable-block.selected .block-controls {
            display: flex;
        }

        .block-controls button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 0.25rem;
        }

        .block-controls button:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .block-content {
            padding: 1rem;
            min-height: 50px;
        }

        .block-content.editable {
            cursor: text;
        }

        .block-content.editable:hover {
            background: rgba(59, 130, 246, 0.05);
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

        /* Resize Handles */
        .resize-handle {
            position: absolute;
            background: var(--primary-color);
            opacity: 0;
            transition: opacity 0.2s;
        }

        .resize-handle:hover {
            opacity: 1;
        }

        .draggable-block.selected .resize-handle {
            opacity: 0.7;
        }

        .resize-handle.n {
            top: -2px;
            left: 0;
            right: 0;
            height: 4px;
            cursor: n-resize;
        }

        .resize-handle.s {
            bottom: -2px;
            left: 0;
            right: 0;
            height: 4px;
            cursor: s-resize;
        }

        .resize-handle.e {
            top: 0;
            right: -2px;
            bottom: 0;
            width: 4px;
            cursor: e-resize;
        }

        .resize-handle.w {
            top: 0;
            left: -2px;
            bottom: 0;
            width: 4px;
            cursor: w-resize;
        }

        .resize-handle.ne {
            top: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            cursor: ne-resize;
        }

        .resize-handle.nw {
            top: -2px;
            left: -2px;
            width: 8px;
            height: 8px;
            cursor: nw-resize;
        }

        .resize-handle.se {
            bottom: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            cursor: se-resize;
        }

        .resize-handle.sw {
            bottom: -2px;
            left: -2px;
            width: 8px;
            height: 8px;
            cursor: sw-resize;
        }

        /* Sortable Styles */
        .sortable-ghost {
            opacity: 0.4;
        }

        .sortable-chosen {
            transform: scale(1.02);
        }

        .sortable-drag {
            transform: rotate(5deg);
        }

        /* Mobile Touch Support */
        @media (max-width: 768px) {
            .draggable-block {
                min-height: 60px;
            }
            
            .block-controls {
                padding: 0.5rem;
                font-size: 0.875rem;
            }
            
            .resize-handle {
                width: 8px;
                height: 8px;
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
    <!-- Top Navigation Bar -->
    <div class="top-nav">
        <div class="nav-left">
            <div class="nav-brand">
                <i class="fas fa-cube"></i>
                <span>Enhanced Page Builder</span>
            </div>
            <div class="nav-breadcrumb">
                <span>{{ $page->title }}</span>
            </div>
            <div class="ml-4">
                <select id="page-switcher" class="bg-white text-gray-800 px-3 py-2 rounded-md">
                    @foreach(($pages ?? []) as $p)
                        <option value="{{ $p->slug === 'home' ? '/' : '/' . ltrim($p->slug,'/') }}" {{ $p->id === ($page->id ?? null) ? 'selected' : '' }}>{{ $p->title }}</option>
                    @endforeach
                    @if(empty($pages))
                        <option value="/{{ $page->slug }}" selected>{{ $page->title }}</option>
                    @endif
                </select>
            </div>
        </div>
        <div class="nav-center">
            <div class="nav-controls">
                <button id="undo-btn-nav" class="nav-btn" title="Undo">
                    <i class="fas fa-undo"></i>
                </button>
                <button id="redo-btn-nav" class="nav-btn" title="Redo">
                    <i class="fas fa-redo"></i>
                </button>
                <div class="nav-divider"></div>
                <button id="live-preview-btn-nav" class="nav-btn" title="Live Preview">
                    <i class="fas fa-external-link-alt"></i>
                </button>
                <button id="preview-btn-nav" class="nav-btn" title="Preview">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        <div class="nav-right">
            <div class="nav-actions">
                <button id="save-btn-nav" class="nav-btn-primary">
                    <i class="fas fa-save"></i>
                    Save
                </button>
                <button id="publish-btn-nav" class="nav-btn-success">
                    <i class="fas fa-rocket"></i>
                    Publish
                </button>
            </div>
        </div>
    </div>

    <div class="page-builder">
        <!-- Left Sidebar - Element Library -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2 class="text-lg font-semibold">Enhanced Page Builder</h2>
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
                        <div class="element-item" data-element="container" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-square"></i>
                            </div>
                            <div class="element-name">Container</div>
                        </div>
                        <div class="element-item" data-element="row" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-grip-lines"></i>
                            </div>
                            <div class="element-name">Row</div>
                        </div>
                        <div class="element-item" data-element="column" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-columns"></i>
                            </div>
                            <div class="element-name">Column</div>
                        </div>
                        <div class="element-item" data-element="section" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-layer-group"></i>
                            </div>
                            <div class="element-name">Section</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>Content</h3>
                        <div class="element-item" data-element="heading" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-heading"></i>
                            </div>
                            <div class="element-name">Heading</div>
                        </div>
                        <div class="element-item" data-element="text" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-paragraph"></i>
                            </div>
                            <div class="element-name">Text</div>
                        </div>
                        <div class="element-item" data-element="image" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="element-name">Image</div>
                        </div>
                        <div class="element-item" data-element="button" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-hand-pointer"></i>
                            </div>
                            <div class="element-name">Button</div>
                        </div>
                    </div>

                    <div class="element-category">
                        <h3>Forms</h3>
                        <div class="element-item" data-element="form" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-wpforms"></i>
                            </div>
                            <div class="element-name">Form</div>
                        </div>
                        <div class="element-item" data-element="input" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-keyboard"></i>
                            </div>
                            <div class="element-name">Input</div>
                        </div>
                        <div class="element-item" data-element="textarea" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <div class="element-name">Textarea</div>
                        </div>
                    </div>
                </div>

                <!-- Components Tab -->
                <div class="tab-content" id="components-tab">
                    <div class="element-category">
                        <h3>Pre-built Components</h3>
                        <div class="element-item" data-component="hero" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="element-name">Hero Banner</div>
                        </div>
                        <div class="element-item" data-component="features" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-th"></i>
                            </div>
                            <div class="element-name">Feature Grid</div>
                        </div>
                        <div class="element-item" data-component="testimonial" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-quote-left"></i>
                            </div>
                            <div class="element-name">Testimonial</div>
                        </div>
                        <div class="element-item" data-component="pricing" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-dollar-sign"></i>
                            </div>
                            <div class="element-name">Pricing Table</div>
                        </div>
                        <div class="element-item" data-component="newsletter" draggable="true">
                            <div class="element-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="element-name">Newsletter Signup</div>
                        </div>
                    </div>
                </div>

                <!-- Templates Tab -->
                <div class="tab-content" id="templates-tab">
                    <div class="element-category">
                        <h3>Page Templates</h3>
                        <div class="element-item" data-template="landing">
                            <div class="element-icon">
                                <i class="fas fa-rocket"></i>
                            </div>
                            <div class="element-name">Landing Page</div>
                        </div>
                        <div class="element-item" data-template="about">
                            <div class="element-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div class="element-name">About Page</div>
                        </div>
                        <div class="element-item" data-template="contact">
                            <div class="element-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="element-name">Contact Page</div>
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
            </div>

            <div class="canvas-viewport">
                <!-- Builder Canvas -->
                <div class="canvas-frame desktop" id="canvas-frame">
                    <div class="drop-zone" id="main-drop-zone">
                        <div class="text-center">
                            <i class="fas fa-plus-circle text-4xl text-gray-400 mb-4"></i>
                            <p class="text-gray-500">Drag elements here to start building</p>
                        </div>
                    </div>
                </div>

                <!-- Live Preview Frame -->
                <div class="live-preview-frame desktop" id="live-preview-frame">
                    <iframe id="live-preview-iframe" src="{{ ($page->slug === 'home' || $page->slug === '/' || empty($page->slug)) ? url('/') : url('/' . ltrim($page->slug, '/')) }}" style="width: 100%; height: 100%; min-height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>

        <!-- Properties Panel -->
        <div class="properties-panel">
            <div class="properties-header">
                <h3 class="text-lg font-semibold">Properties</h3>
                <p class="text-sm text-gray-600" id="selected-element">
                    No element selected
                </p>
            </div>

            <div class="properties-content" id="properties-content">
                <!-- Page Properties -->
                <div class="space-y-4">
                    <div class="property-group">
                        <h4>Page Settings</h4>
                        <div class="property-field">
                            <label>Page Title</label>
                            <input 
                                type="text" 
                                value="{{ $page->title }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div class="property-field">
                            <label>Page Slug</label>
                            <input 
                                type="text" 
                                value="{{ $page->slug }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <div class="property-group">
                        <h4>SEO</h4>
                        <div class="property-field">
                            <label>Meta Description</label>
                            <textarea 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                rows="3"
                                placeholder="Enter SEO description..."></textarea>
                        </div>
                        
                        <div class="property-field">
                            <label>Keywords</label>
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter keywords...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/page-builder-enhanced.js') }}"></script>
</body>
</html>
