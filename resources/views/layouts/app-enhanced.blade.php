<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Patriot Pest Control') }} - @yield('title')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: "Inter", sans-serif;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #60a5fa 100%);
        }
        
        .service-card {
            transition: all 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Builder Mode Styles */
        .builder-mode-outline {
            outline: 2px dashed #3b82f6 !important;
            outline-offset: -2px !important;
            cursor: pointer !important;
        }
        .builder-mode-selected {
            outline: 2px solid #10b981 !important;
            outline-offset: -2px !important;
            position: relative !important;
        }
        .builder-mode-selected::before {
            content: '';
            position: absolute;
            top: -8px;
            left: -8px;
            right: -8px;
            bottom: -8px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 4px;
            pointer-events: none;
            z-index: 1;
        }
        .builder-resize-handles {
            position: absolute;
            top: -4px;
            left: -4px;
            right: -4px;
            bottom: -4px;
            pointer-events: none;
            z-index: 2;
        }
        .builder-resize-handle {
            position: absolute;
            background: #10b981;
            border: 2px solid #fff;
            border-radius: 50%;
            width: 12px;
            height: 12px;
            pointer-events: all;
            cursor: pointer;
        }
        .builder-resize-handle.nw { top: -6px; left: -6px; cursor: nw-resize; }
        .builder-resize-handle.ne { top: -6px; right: -6px; cursor: ne-resize; }
        .builder-resize-handle.sw { bottom: -6px; left: -6px; cursor: sw-resize; }
        .builder-resize-handle.se { bottom: -6px; right: -6px; cursor: se-resize; }
        .builder-resize-handle.n { top: -6px; left: 50%; transform: translateX(-50%); cursor: n-resize; }
        .builder-resize-handle.s { bottom: -6px; left: 50%; transform: translateX(-50%); cursor: s-resize; }
        .builder-resize-handle.w { left: -6px; top: 50%; transform: translateY(-50%); cursor: w-resize; }
        .builder-resize-handle.e { right: -6px; top: 50%; transform: translateY(-50%); cursor: e-resize; }
        
        .builder-toolbar {
            position: fixed;
            top: 12px;
            right: 12px;
            z-index: 2147483647;
            background: #111827;
            color: #fff;
            border-radius: 8px;
            padding: 8px 10px;
            display: flex;
            gap: 8px;
            align-items: center;
            font-family: Inter, system-ui, sans-serif;
            font-size: 12px;
        }
        .builder-toolbar button {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 6px 10px;
            cursor: pointer;
            font-size: 11px;
        }
        .builder-toolbar button:hover {
            background: #1d4ed8;
        }
        
        .builder-drop-zone {
            position: relative;
            min-height: 60px;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            margin: 12px 0;
            padding: 16px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }
        .builder-drop-zone:hover {
            border-color: #3b82f6;
            background: #eff6ff;
        }
        .builder-drop-zone.active {
            border-color: #10b981;
            background: #ecfdf5;
        }
        
        .builder-element {
            position: relative;
            margin: 8px 0;
            transition: all 0.2s ease;
        }
        .builder-element:hover {
            outline: 2px dashed #3b82f6;
            outline-offset: -2px;
        }
        .builder-element.selected {
            outline: 2px solid #10b981;
            outline-offset: -2px;
        }
        
        .builder-inline-edit {
            position: relative;
        }
        .builder-inline-edit[contenteditable="true"] {
            outline: none;
            border: 1px dashed transparent;
            border-radius: 4px;
            padding: 4px;
            transition: all 0.2s ease;
        }
        .builder-inline-edit[contenteditable="true"]:hover {
            border-color: #3b82f6;
            background: rgba(59, 130, 246, 0.05);
        }
        .builder-inline-edit[contenteditable="true"]:focus {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.05);
        }
        
        .builder-properties-panel {
            position: fixed;
            top: 60px;
            right: 12px;
            width: 280px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            z-index: 2147483646;
            font-family: Inter, system-ui, sans-serif;
            font-size: 12px;
            display: none;
        }
        .builder-properties-panel.show {
            display: block;
        }
        .builder-properties-header {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            font-weight: 600;
            color: #111827;
        }
        .builder-properties-content {
            padding: 12px;
        }
        .builder-property-group {
            margin-bottom: 16px;
        }
        .builder-property-label {
            display: block;
            margin-bottom: 4px;
            font-weight: 500;
            color: #374151;
        }
        .builder-property-input {
            width: 100%;
            padding: 6px 8px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            font-size: 12px;
        }
        .builder-property-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    @if(false && request()->has('builder'))
    <div class="builder-toolbar">
        <span>Builder Mode</span>
        <button onclick="window.parent?.pageBuilder?.toggleLivePreview?.()">Back to Editor</button>
    </div>
    
    <div class="builder-properties-panel" id="builder-properties-panel">
        <div class="builder-properties-header">Element Properties</div>
        <div class="builder-properties-content" id="builder-properties-content">
            <p>Select an element to edit its properties</p>
        </div>
    </div>
    
    <script>
        (function() {
            'use strict';
            
            let selectedElement = null;
            let isDragging = false;
            let isResizing = false;
            let dragStart = { x: 0, y: 0 };
            let resizeHandle = null;
            let originalSize = { width: 0, height: 0 };
            
            // Initialize builder functionality
            function initBuilder() {
                makeElementsEditable();
                setupDragAndDrop();
                setupResizeHandles();
                setupInlineEditing();
                setupPropertiesPanel();
            }
            
            // Make elements editable and interactive
            function makeElementsEditable() {
                // Add builder classes to main content elements
                const elements = document.querySelectorAll('section, main, header, footer, div, article, h1, h2, h3, h4, h5, h6, p, img, a, button');
                elements.forEach(el => {
                    if (!el.closest('[data-builder-inserted]')) {
                        el.classList.add('builder-element');
                        
                        // Make text elements inline editable
                        if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'a'].includes(el.tagName.toLowerCase())) {
                            el.classList.add('builder-inline-edit');
                            el.setAttribute('contenteditable', 'true');
                        }
                    }
                });
            }
            
            // Setup drag and drop functionality
            function setupDragAndDrop() {
                let dragEl = null;
                let placeholder = null;
                let startY = 0;
                
                document.addEventListener('mousedown', (e) => {
                    const el = e.target.closest('.builder-element');
                    if (!el || el.closest('[data-builder-inserted]')) return;
                    
                    // Check if clicking on resize handle
                    if (e.target.classList.contains('builder-resize-handle')) {
                        return;
                    }
                    
                    dragEl = el;
                    startY = e.clientY;
                    el.style.cursor = 'move';
                    el.style.opacity = '0.7';
                    el.style.transform = 'scale(1.02)';
                    
                    // Create placeholder
                    placeholder = document.createElement('div');
                    placeholder.className = 'builder-drop-zone';
                    placeholder.innerHTML = '<div style="text-align: center; color: #6b7280; font-size: 12px;">Drop here</div>';
                    placeholder.style.height = el.offsetHeight + 'px';
                    
                    el.parentNode.insertBefore(placeholder, el);
                }, { capture: true });
                
                document.addEventListener('mousemove', (e) => {
                    if (!dragEl || !placeholder) return;
                    
                    const dy = e.clientY - startY;
                    const rect = placeholder.getBoundingClientRect();
                    const nextEl = Array.from(dragEl.parentNode.children)
                        .find(child => child !== placeholder && child !== dragEl && 
                              child.getBoundingClientRect().top > rect.top + dy);
                    
                    if (nextEl) {
                        dragEl.parentNode.insertBefore(placeholder, nextEl);
                    } else {
                        dragEl.parentNode.appendChild(placeholder);
                    }
                }, { capture: true });
                
                document.addEventListener('mouseup', () => {
                    if (dragEl && placeholder) {
                        dragEl.parentNode.insertBefore(dragEl, placeholder);
                        dragEl.parentNode.removeChild(placeholder);
                        dragEl.style.cursor = 'default';
                        dragEl.style.opacity = '1';
                        dragEl.style.transform = 'scale(1)';
                        dragEl = null;
                        placeholder = null;
                        
                        // Notify parent of changes
                        try { 
                            window.parent.postMessage({type: 'builder.mutated'}, '*'); 
                        } catch(_) {}
                    }
                }, { capture: true });
            }
            
            // Setup resize handles
            function setupResizeHandles() {
                function addResizeHandles(element) {
                    if (element.querySelector('.builder-resize-handles')) return;
                    
                    const handles = document.createElement('div');
                    handles.className = 'builder-resize-handles';
                    handles.innerHTML = `
                        <div class="builder-resize-handle nw"></div>
                        <div class="builder-resize-handle ne"></div>
                        <div class="builder-resize-handle sw"></div>
                        <div class="builder-resize-handle se"></div>
                        <div class="builder-resize-handle n"></div>
                        <div class="builder-resize-handle s"></div>
                        <div class="builder-resize-handle w"></div>
                        <div class="builder-resize-handle e"></div>
                    `;
                    element.appendChild(handles);
                    
                    // Add resize functionality
                    handles.addEventListener('mousedown', (e) => {
                        if (!e.target.classList.contains('builder-resize-handle')) return;
                        
                        e.preventDefault();
                        e.stopPropagation();
                        
                        isResizing = true;
                        resizeHandle = e.target;
                        originalSize = {
                            width: element.offsetWidth,
                            height: element.offsetHeight
                        };
                        
                        const rect = element.getBoundingClientRect();
                        dragStart = {
                            x: e.clientX,
                            y: e.clientY,
                            width: rect.width,
                            height: rect.height
                        };
                        
                        document.addEventListener('mousemove', handleResize);
                        document.addEventListener('mouseup', stopResize);
                    });
                }
                
                function handleResize(e) {
                    if (!isResizing || !resizeHandle) return;
                    
                    const deltaX = e.clientX - dragStart.x;
                    const deltaY = e.clientY - dragStart.y;
                    
                    let newWidth = dragStart.width;
                    let newHeight = dragStart.height;
                    
                    if (resizeHandle.classList.contains('e') || resizeHandle.classList.contains('se') || resizeHandle.classList.contains('ne')) {
                        newWidth = Math.max(50, dragStart.width + deltaX);
                    }
                    if (resizeHandle.classList.contains('w') || resizeHandle.classList.contains('sw') || resizeHandle.classList.contains('nw')) {
                        newWidth = Math.max(50, dragStart.width - deltaX);
                    }
                    if (resizeHandle.classList.contains('s') || resizeHandle.classList.contains('se') || resizeHandle.classList.contains('sw')) {
                        newHeight = Math.max(30, dragStart.height + deltaY);
                    }
                    if (resizeHandle.classList.contains('n') || resizeHandle.classList.contains('ne') || resizeHandle.classList.contains('nw')) {
                        newHeight = Math.max(30, dragStart.height - deltaY);
                    }
                    
                    selectedElement.style.width = newWidth + 'px';
                    selectedElement.style.height = newHeight + 'px';
                }
                
                function stopResize() {
                    isResizing = false;
                    resizeHandle = null;
                    document.removeEventListener('mousemove', handleResize);
                    document.removeEventListener('mouseup', stopResize);
                }
                
                // Add resize handles to selected elements
                document.addEventListener('click', (e) => {
                    const el = e.target.closest('.builder-element');
                    if (el && !e.target.classList.contains('builder-resize-handle')) {
                        selectElement(el);
                    }
                });
                
                function selectElement(element) {
                    // Remove previous selection
                    document.querySelectorAll('.builder-element').forEach(el => {
                        el.classList.remove('builder-mode-selected');
                        el.classList.add('builder-mode-outline');
                    });
                    
                    // Select new element
                    element.classList.remove('builder-mode-outline');
                    element.classList.add('builder-mode-selected');
                    selectedElement = element;
                    
                    // Add resize handles
                    addResizeHandles(element);
                    
                    // Update properties panel
                    updatePropertiesPanel(element);
                    
                    // Send selection to parent
                    try {
                        const path = getElementPath(element);
                        window.parent.postMessage({type: 'builder.select', path}, '*');
                    } catch(_) {}
                }
                
                // Make elements selectable on hover
                document.addEventListener('mouseover', (e) => {
                    const el = e.target.closest('.builder-element');
                    if (el && el !== selectedElement) {
                        el.classList.add('builder-mode-outline');
                    }
                });
                
                document.addEventListener('mouseout', (e) => {
                    const el = e.target.closest('.builder-element');
                    if (el && el !== selectedElement) {
                        el.classList.remove('builder-mode-outline');
                    }
                });
            }
            
            // Setup inline editing
            function setupInlineEditing() {
                document.addEventListener('click', (e) => {
                    const el = e.target.closest('.builder-inline-edit');
                    if (el) {
                        e.preventDefault();
                        el.focus();
                        selectElement(el.closest('.builder-element'));
                    }
                });
                
                // Handle content changes
                document.addEventListener('input', (e) => {
                    if (e.target.classList.contains('builder-inline-edit')) {
                        // Notify parent of changes
                        try { 
                            window.parent.postMessage({type: 'builder.mutated'}, '*'); 
                        } catch(_) {}
                    }
                });
            }
            
            // Setup properties panel
            function setupPropertiesPanel() {
                const panel = document.getElementById('builder-properties-panel');
                const content = document.getElementById('builder-properties-content');
                
                function updatePropertiesPanel(element) {
                    panel.classList.add('show');
                    
                    const tagName = element.tagName.toLowerCase();
                    const tagId = element.id || '';
                    const tagClasses = element.className || '';
                    const tagStyle = element.style.cssText || '';
                    
                    let html = `
                        <div class="builder-property-group">
                            <label class="builder-property-label">Element Type</label>
                            <input type="text" class="builder-property-input" value="${tagName}" readonly>
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">ID</label>
                            <input type="text" class="builder-property-input" value="${tagId}" 
                                   onchange="updateElementProperty('id', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">CSS Classes</label>
                            <input type="text" class="builder-property-input" value="${tagClasses}" 
                                   onchange="updateElementProperty('className', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Width</label>
                            <input type="text" class="builder-property-input" value="${element.style.width || ''}" 
                                   onchange="updateElementProperty('width', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Height</label>
                            <input type="text" class="builder-property-input" value="${element.style.height || ''}" 
                                   onchange="updateElementProperty('height', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Background Color</label>
                            <input type="color" class="builder-property-input" value="${element.style.backgroundColor || '#ffffff'}" 
                                   onchange="updateElementProperty('backgroundColor', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Text Color</label>
                            <input type="color" class="builder-property-input" value="${element.style.color || '#000000'}" 
                                   onchange="updateElementProperty('color', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Padding</label>
                            <input type="text" class="builder-property-input" value="${element.style.padding || ''}" 
                                   onchange="updateElementProperty('padding', this.value)">
                        </div>
                        <div class="builder-property-group">
                            <label class="builder-property-label">Margin</label>
                            <input type="text" class="builder-property-input" value="${element.style.margin || ''}" 
                                   onchange="updateElementProperty('margin', this.value)">
                        </div>
                    `;
                    
                    content.innerHTML = html;
                }
                
                // Global function to update element properties
                window.updateElementProperty = function(property, value) {
                    if (!selectedElement) return;
                    
                    if (property === 'className') {
                        selectedElement.className = value;
                    } else {
                        selectedElement.style[property] = value;
                    }
                    
                    // Notify parent of changes
                    try { 
                        window.parent.postMessage({type: 'builder.mutated'}, '*'); 
                    } catch(_) {}
                };
            }
            
            // Helper function to get element path
            function getElementPath(element) {
                const parts = [];
                let node = element;
                
                while (node && node.nodeType === 1 && node !== document.body) {
                    let sel = node.nodeName.toLowerCase();
                    if (node.id) {
                        sel += `#${node.id}`;
                        parts.unshift(sel);
                        break;
                    }
                    const cls = (node.className || '').toString().trim().split(/\s+/).filter(Boolean).slice(0, 3).join('.');
                    if (cls) sel += `.${cls.replace(/\./g, '.')}`;
                    const siblings = Array.from(node.parentNode?.children || []).filter(n => n.nodeName === node.nodeName);
                    if (siblings.length > 1) {
                        sel += `:nth-of-type(${siblings.indexOf(node) + 1})`;
                    }
                    parts.unshift(sel);
                    node = node.parentElement;
                }
                
                return parts.length ? parts.join(' > ') : 'body';
            }
            
            // Handle drag and drop from sidebar
            document.addEventListener('dragover', (e) => {
                e.preventDefault();
                const target = e.target.closest('.builder-element, main, section, div, article, header, footer, body');
                if (target) {
                    target.classList.add('builder-drop-zone', 'active');
                }
            });
            
            document.addEventListener('dragleave', (e) => {
                const target = e.target.closest('.builder-element, main, section, div, article, header, footer, body');
                if (target) {
                    target.classList.remove('active');
                }
            });
            
            document.addEventListener('drop', (e) => {
                e.preventDefault();
                const target = e.target.closest('.builder-element, main, section, div, article, header, footer, body');
                if (!target) return;
                
                target.classList.remove('active');
                
                let payload = null;
                try { 
                    payload = JSON.parse(e.dataTransfer.getData('text/plain')); 
                } catch(_) {}
                
                if (!payload && window.parent && window.parent.pageBuilder) {
                    payload = window.parent.pageBuilder.dragPayload || null;
                }
                
                if (!payload) return;
                
                const block = document.createElement('div');
                block.setAttribute('data-builder-inserted', '1');
                block.className = 'builder-element';
                block.style.outline = '2px dashed #60a5fa';
                block.style.margin = '12px 0';
                block.style.padding = '16px';
                block.style.background = '#f8fafc';
                block.style.borderRadius = '8px';
                
                switch (payload.element) {
                    case 'heading':
                        block.innerHTML = '<h2 class="builder-inline-edit" contenteditable="true">New Heading</h2>';
                        break;
                    case 'text':
                        block.innerHTML = '<p class="builder-inline-edit" contenteditable="true">New paragraph text...</p>';
                        break;
                    case 'image':
                        block.innerHTML = '<img alt="" src="https://via.placeholder.com/800x400" style="max-width:100%;height:auto;border-radius:8px;" />';
                        break;
                    case 'button':
                        block.innerHTML = '<a href="#" class="builder-inline-edit" contenteditable="true" style="display:inline-block;background:#2563eb;color:#fff;padding:10px 16px;border-radius:8px;">Button</a>';
                        break;
                    case 'container':
                        block.innerHTML = '<div style="border:2px dashed #cbd5e1;padding:16px;border-radius:8px;">Container</div>';
                        break;
                    case 'row':
                        block.innerHTML = '<div style="display:flex;gap:16px;border:1px solid #e5e7eb;padding:16px;border-radius:8px;"><div style="flex:1">Col 1</div><div style="flex:1">Col 2</div></div>';
                        break;
                    case 'column':
                        block.innerHTML = '<div style="border:1px solid #e5e7eb;padding:16px;border-radius:8px;">Column</div>';
                        break;
                    case 'grid':
                        block.innerHTML = '<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px"><div class="g">Item</div><div class="g">Item</div><div class="g">Item</div></div>';
                        break;
                    default:
                        block.innerHTML = '<div class="builder-inline-edit" contenteditable="true">New element</div>';
                }
                
                target.appendChild(block);
                
                // Make the new element editable
                makeElementsEditable();
                
                // Notify parent of changes
                try { 
                    window.parent.postMessage({type: 'builder.mutated'}, '*'); 
                } catch(_) {}
            });
            
            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initBuilder);
            } else {
                initBuilder();
            }
            
            // Handle window resize
            window.addEventListener('resize', () => {
                try { 
                    window.parent.postMessage({type: 'builder.resize'}, '*'); 
                } catch(_) {}
            });
            
        })();
    </script>
    @endif
    
    <!-- Navigation -->
    @include('includes.header')

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('includes.footer')

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (menuButton && mobileMenu) {
                menuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>

