/**
 * Enhanced Page Builder with Drag & Drop Functionality
 * Handles communication between main builder and iframe content
 */

class EnhancedPageBuilder {
    constructor() {
        this.selectedBlock = null;
        this.isDragging = false;
        this.isResizing = false;
        this.currentDevice = 'desktop';
        this.sortableInstance = null;
        this.iframe = null;
        this.iframeDocument = null;
        this.blockCounter = 0;
        this.blocks = [];
        
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.setupDragAndDrop();
        this.setupResizeHandles();
        this.setupSortable();
        this.setupIframeCommunication();
        console.log('Enhanced page builder initialized');
    }

            setupEventListeners() {
                // Sidebar tabs
                document.querySelectorAll('.sidebar-tab').forEach(tab => {
                    tab.addEventListener('click', (e) => {
                        const tabName = e.currentTarget?.dataset?.tab;
                        this.switchTab(tabName);
                    });
                });

                // Device toggle (use currentTarget to avoid <i> inner icon target)
                document.querySelectorAll('.device-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        const device = e.currentTarget && e.currentTarget.dataset ? e.currentTarget.dataset.device : null;
                        if (device) {
                            this.switchDevice(device);
                        }
                    });
                });

                // Top navigation buttons
                const undoBtnNav = document.getElementById('undo-btn-nav');
                const redoBtnNav = document.getElementById('redo-btn-nav');
                const livePreviewBtnNav = document.getElementById('live-preview-btn-nav');
                const previewBtnNav = document.getElementById('preview-btn-nav');
                const saveBtnNav = document.getElementById('save-btn-nav');
                const publishBtnNav = document.getElementById('publish-btn-nav');
                const pageSwitcher = document.getElementById('page-switcher');

                // Ensure buttons do not trigger browser navigation
                const safeHandler = (fn) => (e) => { e.preventDefault(); e.stopPropagation(); try { fn.call(this); } catch (err) { console.error(err); } };
                if (undoBtnNav) undoBtnNav.addEventListener('click', safeHandler(this.undo));
                if (redoBtnNav) redoBtnNav.addEventListener('click', safeHandler(this.redo));
                if (livePreviewBtnNav) livePreviewBtnNav.addEventListener('click', safeHandler(this.toggleLivePreview));
                if (previewBtnNav) previewBtnNav.addEventListener('click', safeHandler(this.preview));
                if (saveBtnNav) saveBtnNav.addEventListener('click', safeHandler(this.save));
                if (publishBtnNav) publishBtnNav.addEventListener('click', safeHandler(this.publish));

                if (pageSwitcher) {
                    pageSwitcher.addEventListener('change', (e) => {
                        const url = e.target.value;
                        const iframe = document.getElementById('live-preview-iframe');
                        if (iframe) {
                            iframe.src = url; // do NOT append builder flag; show real desktop page
                            // ensure preview is visible
                            const builder = document.getElementById('canvas-frame');
                            const preview = document.getElementById('live-preview-frame');
                            if (builder && preview) { builder.style.display = 'none'; preview.style.display = 'block'; }
                        }
                    });
                }

                // Legacy toolbar buttons (for backward compatibility)
                const undoBtn = document.getElementById('undo-btn');
                const redoBtn = document.getElementById('redo-btn');
                const livePreviewBtn = document.getElementById('live-preview-btn');
                const previewBtn = document.getElementById('preview-btn');
                const saveBtn = document.getElementById('save-btn');
                const publishBtn = document.getElementById('publish-btn');

                if (undoBtn) undoBtn.addEventListener('click', safeHandler(this.undo));
                if (redoBtn) redoBtn.addEventListener('click', safeHandler(this.redo));
                if (livePreviewBtn) livePreviewBtn.addEventListener('click', safeHandler(this.toggleLivePreview));
                if (previewBtn) previewBtn.addEventListener('click', safeHandler(this.preview));
                if (saveBtn) saveBtn.addEventListener('click', safeHandler(this.save));
                if (publishBtn) publishBtn.addEventListener('click', safeHandler(this.publish));

        // Block selection
        document.addEventListener('click', (e) => {
            const block = e.target.closest('.draggable-block');
            if (block && !e.target.closest('.block-controls')) {
                this.selectBlock(block);
            } else if (!e.target.closest('.properties-panel') && !e.target.closest('.sidebar')) {
                this.deselectAll();
            }
        });

        // Touch events for mobile
        document.addEventListener('touchstart', (e) => {
            const block = e.target.closest('.draggable-block');
            if (block) {
                this.handleTouchStart(e, block);
            }
        });

        document.addEventListener('touchmove', (e) => {
            if (this.isDragging) {
                e.preventDefault();
                this.handleTouchMove(e);
            }
        });

        document.addEventListener('touchend', (e) => {
            if (this.isDragging) {
                this.handleTouchEnd(e);
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 's':
                        e.preventDefault();
                        this.save();
                        break;
                    case 'z':
                        e.preventDefault();
                        if (e.shiftKey) {
                            this.redo();
                        } else {
                            this.undo();
                        }
                        break;
                    case 'c':
                        if (this.selectedBlock) {
                            e.preventDefault();
                            this.duplicateBlock(this.selectedBlock);
                        }
                        break;
                    case 'Delete':
                    case 'Backspace':
                        if (this.selectedBlock) {
                            e.preventDefault();
                            this.deleteBlock(this.selectedBlock);
                        }
                        break;
                }
            }
        });
    }

    setupDragAndDrop() {
        // Make sidebar elements draggable
        document.querySelectorAll('.element-item').forEach(item => {
            item.addEventListener('dragstart', (e) => {
                const elementType = item.dataset.element || item.dataset.component || item.dataset.template || item.dataset.media;
                e.dataTransfer.setData('text/plain', JSON.stringify({
                    type: elementType,
                    source: 'sidebar'
                }));
                e.dataTransfer.effectAllowed = 'copy';
                
                // Add visual feedback
                item.classList.add('dragging');
            });

            item.addEventListener('dragend', (e) => {
                item.classList.remove('dragging');
            });
        });

        // Setup drop zone
        const dropZone = document.getElementById('main-drop-zone');
        if (dropZone) {
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                e.dataTransfer.dropEffect = 'copy';
                dropZone.classList.add('drag-over');
            });

            dropZone.addEventListener('dragleave', (e) => {
                if (!dropZone.contains(e.relatedTarget)) {
                    dropZone.classList.remove('drag-over');
                }
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('drag-over');
                
                const data = JSON.parse(e.dataTransfer.getData('text/plain'));
                if (data.source === 'sidebar') {
                    this.addBlockFromSidebar(data.type);
                }
            });
        }
    }

    setupSortable() {
        const dropZone = document.getElementById('main-drop-zone');
        if (dropZone && typeof Sortable !== 'undefined') {
            this.sortableInstance = new Sortable(dropZone, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                dragClass: 'sortable-drag',
                handle: '.draggable-block',
                onStart: (evt) => {
                    this.isDragging = true;
                    evt.item.classList.add('dragging');
                },
                onEnd: (evt) => {
                    this.isDragging = false;
                    evt.item.classList.remove('dragging');
                    
                    // Update order
                    const newOrder = Array.from(dropZone.children).map((child, index) => ({
                        order: index + 1,
                        value: child.dataset.blockId
                    }));
                    
                    this.updateBlockOrder(newOrder);
                }
            });
        }
    }

    setupResizeHandles() {
        document.addEventListener('mousedown', (e) => {
            const handle = e.target.closest('.resize-handle');
            if (handle) {
                e.preventDefault();
                this.startResize(e, handle);
            }
        });

        document.addEventListener('mousemove', (e) => {
            if (this.isResizing) {
                this.handleResize(e);
            }
        });

        document.addEventListener('mouseup', (e) => {
            if (this.isResizing) {
                this.endResize();
            }
        });
    }

    setupIframeCommunication() {
        // Listen for messages from iframe
        window.addEventListener('message', (event) => {
            const data = event.data || {};
            
            switch(data.type) {
                case 'builder.select':
                    this.handleIframeSelection(data);
                    break;
                case 'builder.edit':
                    this.handleIframeEdit(data);
                    break;
                case 'builder.resize':
                    this.handleIframeResize(data);
                    break;
                case 'builder.move':
                    this.handleIframeMove(data);
                    break;
                case 'builder.mutated':
                    this.handleIframeMutation(data);
                    break;
            }
        });

        // Setup iframe reference
        this.iframe = document.getElementById('live-preview-iframe');
        if (this.iframe) {
            this.iframe.addEventListener('load', () => {
                this.iframeDocument = this.iframe.contentDocument;
                this.injectBuilderScripts();
                // Enable drop forwarding into iframe
                try {
                    const iframeDoc = this.iframe.contentDocument;
                    let iframeDropZone = iframeDoc.getElementById('builder-drop-zone');
                    if (!iframeDropZone) {
                        iframeDropZone = iframeDoc.createElement('div');
                        iframeDropZone.id = 'builder-drop-zone';
                        iframeDropZone.style.minHeight = '200px';
                        iframeDropZone.style.border = '2px dashed #cbd5e1';
                        iframeDropZone.style.margin = '20px';
                        iframeDoc.body.prepend(iframeDropZone);
                    }
                    iframeDropZone.addEventListener('dragover', (e) => { e.preventDefault(); });
                    iframeDropZone.addEventListener('drop', (e) => {
                        e.preventDefault();
                        const data = e.dataTransfer.getData('text/plain');
                        try {
                            const parsed = JSON.parse(data);
                            if (parsed && parsed.source === 'sidebar') {
                                const el = iframeDoc.createElement('div');
                                el.textContent = parsed.type.toUpperCase() + ' block';
                                el.style.padding = '12px';
                                el.style.marginBottom = '8px';
                                el.style.background = '#f8fafc';
                                el.setAttribute('data-builder-element', 'el_' + Date.now());
                                el.setAttribute('data-builder-type', parsed.type);
                                iframeDropZone.appendChild(el);
                            }
                        } catch(_) {}
                    });
                } catch (err) {
                    console.warn('Unable to setup iframe drop zone', err);
                }
            });
        }
    }

    injectBuilderScripts() {
        if (!this.iframeDocument) return;

        const script = this.iframeDocument.createElement('script');
        script.textContent = `
            // Enhanced Builder Script for Iframe
            class IframeBuilder {
                constructor() {
                    this.selectedElement = null;
                    this.isDragging = false;
                    this.isResizing = false;
                    this.init();
                }

                init() {
                    this.setupEventListeners();
                    this.setupDragAndDrop();
                    this.setupResizeHandles();
                    this.makeElementsEditable();
                }

                setupEventListeners() {
                    document.addEventListener('click', (e) => {
                        const element = e.target.closest('[data-builder-element]');
                        if (element) {
                            this.selectElement(element);
                        } else {
                            this.deselectAll();
                        }
                    });

                    document.addEventListener('touchstart', (e) => {
                        const element = e.target.closest('[data-builder-element]');
                        if (element) {
                            this.handleTouchStart(e, element);
                        }
                    });

                    document.addEventListener('touchmove', (e) => {
                        if (this.isDragging) {
                            e.preventDefault();
                            this.handleTouchMove(e);
                        }
                    });

                    document.addEventListener('touchend', (e) => {
                        if (this.isDragging) {
                            this.handleTouchEnd(e);
                        }
                    });
                }

                setupDragAndDrop() {
                    document.querySelectorAll('[data-builder-element]').forEach(element => {
                        element.draggable = true;
                        
                        element.addEventListener('dragstart', (e) => {
                            this.isDragging = true;
                            e.dataTransfer.setData('text/plain', JSON.stringify({
                                type: 'iframe-element',
                                elementId: element.dataset.builderElement,
                                elementType: element.dataset.builderType
                            }));
                        });

                        element.addEventListener('dragend', (e) => {
                            this.isDragging = false;
                        });
                    });
                }

                setupResizeHandles() {
                    document.querySelectorAll('[data-builder-element]').forEach(element => {
                        this.addResizeHandles(element);
                    });
                }

                addResizeHandles(element) {
                    const handles = ['n', 's', 'e', 'w', 'ne', 'nw', 'se', 'sw'];
                    
                    handles.forEach(handle => {
                        const handleEl = document.createElement('div');
                        handleEl.className = 'resize-handle-' + handle;
                        handleEl.style.cssText = \`
                            position: absolute;
                            background: #3b82f6;
                            opacity: 0;
                            transition: opacity 0.2s;
                            z-index: 1000;
                        \`;
                        
                        // Position handles
                        switch(handle) {
                            case 'n':
                                handleEl.style.top = '-2px';
                                handleEl.style.left = '0';
                                handleEl.style.right = '0';
                                handleEl.style.height = '4px';
                                handleEl.style.cursor = 'n-resize';
                                break;
                            case 's':
                                handleEl.style.bottom = '-2px';
                                handleEl.style.left = '0';
                                handleEl.style.right = '0';
                                handleEl.style.height = '4px';
                                handleEl.style.cursor = 's-resize';
                                break;
                            case 'e':
                                handleEl.style.top = '0';
                                handleEl.style.right = '-2px';
                                handleEl.style.bottom = '0';
                                handleEl.style.width = '4px';
                                handleEl.style.cursor = 'e-resize';
                                break;
                            case 'w':
                                handleEl.style.top = '0';
                                handleEl.style.left = '-2px';
                                handleEl.style.bottom = '0';
                                handleEl.style.width = '4px';
                                handleEl.style.cursor = 'w-resize';
                                break;
                            case 'ne':
                                handleEl.style.top = '-2px';
                                handleEl.style.right = '-2px';
                                handleEl.style.width = '8px';
                                handleEl.style.height = '8px';
                                handleEl.style.cursor = 'ne-resize';
                                break;
                            case 'nw':
                                handleEl.style.top = '-2px';
                                handleEl.style.left = '-2px';
                                handleEl.style.width = '8px';
                                handleEl.style.height = '8px';
                                handleEl.style.cursor = 'nw-resize';
                                break;
                            case 'se':
                                handleEl.style.bottom = '-2px';
                                handleEl.style.right = '-2px';
                                handleEl.style.width = '8px';
                                handleEl.style.height = '8px';
                                handleEl.style.cursor = 'se-resize';
                                break;
                            case 'sw':
                                handleEl.style.bottom = '-2px';
                                handleEl.style.left = '-2px';
                                handleEl.style.width = '8px';
                                handleEl.style.height = '8px';
                                handleEl.style.cursor = 'sw-resize';
                                break;
                        }
                        
                        element.appendChild(handleEl);
                        
                        // Show handles on hover/selection
                        element.addEventListener('mouseenter', () => {
                            handleEl.style.opacity = '0.7';
                        });
                        
                        element.addEventListener('mouseleave', () => {
                            if (!element.classList.contains('selected')) {
                                handleEl.style.opacity = '0';
                            }
                        });
                    });
                }

                makeElementsEditable() {
                    document.querySelectorAll('[data-builder-element]').forEach(element => {
                        // Add selection styles
                        element.style.position = 'relative';
                        element.style.outline = '2px dashed transparent';
                        element.style.transition = 'outline 0.2s';
                        
                        element.addEventListener('mouseenter', () => {
                            if (!element.classList.contains('selected')) {
                                element.style.outline = '2px dashed #3b82f6';
                            }
                        });
                        
                        element.addEventListener('mouseleave', () => {
                            if (!element.classList.contains('selected')) {
                                element.style.outline = '2px dashed transparent';
                            }
                        });
                        
                        // Make text elements editable
                        if (['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'div'].includes(element.tagName.toLowerCase())) {
                            element.contentEditable = true;
                            element.addEventListener('blur', () => {
                                this.notifyParent('builder.edit', {
                                    elementId: element.dataset.builderElement,
                                    content: element.textContent
                                });
                            });
                        }
                    });
                }

                selectElement(element) {
                    this.deselectAll();
                    element.classList.add('selected');
                    element.style.outline = '2px solid #3b82f6';
                    this.selectedElement = element;
                    
                    this.notifyParent('builder.select', {
                        elementId: element.dataset.builderElement,
                        elementType: element.dataset.builderType,
                        content: element.textContent,
                        styles: this.getElementStyles(element)
                    });
                }

                deselectAll() {
                    document.querySelectorAll('[data-builder-element]').forEach(el => {
                        el.classList.remove('selected');
                        el.style.outline = '2px dashed transparent';
                    });
                    this.selectedElement = null;
                }

                getElementStyles(element) {
                    const computed = window.getComputedStyle(element);
                    return {
                        width: computed.width,
                        height: computed.height,
                        backgroundColor: computed.backgroundColor,
                        color: computed.color,
                        fontSize: computed.fontSize,
                        padding: computed.padding,
                        margin: computed.margin
                    };
                }

                notifyParent(type, data) {
                    window.parent.postMessage({
                        type: type,
                        ...data
                    }, '*');
                }

                handleTouchStart(e, element) {
                    this.touchStartTime = Date.now();
                    this.touchStartElement = element;
                    this.touchStartX = e.touches[0].clientX;
                    this.touchStartY = e.touches[0].clientY;
                }

                handleTouchMove(e) {
                    const deltaX = Math.abs(e.touches[0].clientX - this.touchStartX);
                    const deltaY = Math.abs(e.touches[0].clientY - this.touchStartY);
                    
                    if (deltaX > 10 || deltaY > 10) {
                        this.isDragging = true;
                        this.touchStartElement.classList.add('dragging');
                    }
                }

                handleTouchEnd(e) {
                    const touchDuration = Date.now() - this.touchStartTime;
                    
                    if (touchDuration < 200 && !this.isDragging) {
                        // Quick tap - select element
                        this.selectElement(this.touchStartElement);
                    } else if (this.isDragging) {
                        // Long press and drag - end drag
                        this.isDragging = false;
                        this.touchStartElement.classList.remove('dragging');
                    }
                }
            }

            // Initialize iframe builder
            window.iframeBuilder = new IframeBuilder();
        `;
        
        this.iframeDocument.head.appendChild(script);
    }

    handleIframeSelection(data) {
        console.log('Iframe selection:', data);
        // Update properties panel with iframe element data
        this.updatePropertiesPanel(data);
    }

    handleIframeEdit(data) {
        console.log('Iframe edit:', data);
        // Update block content from iframe
        this.updateBlockContent(data.elementId, data.content);
    }

    handleIframeResize(data) {
        console.log('Iframe resize:', data);
        // Update block dimensions from iframe
        this.updateBlockDimensions(data.elementId, data.dimensions);
    }

    handleIframeMove(data) {
        console.log('Iframe move:', data);
        // Update block position from iframe
        this.updateBlockPosition(data.elementId, data.position);
    }

    handleIframeMutation(data) {
        console.log('Iframe mutation:', data);
        // Handle DOM mutations in iframe
        this.refreshIframeContent();
    }

    switchTab(tabName) {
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
        }
    }

    switchDevice(device) {
        this.currentDevice = device;
        document.querySelectorAll('.device-btn').forEach(btn => btn.classList.remove('active'));
        const activeBtn = document.querySelector(`.device-btn[data-device="${device}"]`);
        if (activeBtn) activeBtn.classList.add('active');
        
        const frame = document.getElementById('canvas-frame');
        const viewport = document.querySelector('.canvas-viewport');
        if (frame) {
            frame.classList.remove('desktop','tablet','mobile');
            frame.classList.add(device);
            // Apply width presets for visual preview
            const presetWidths = { desktop: '100%', tablet: '768px', mobile: '390px' };
            frame.style.width = presetWidths[device] || '100%';
            frame.style.margin = '0 auto';
        }
        if (viewport) {
            viewport.scrollTo({ top: 0, left: 0, behavior: 'smooth' });
        }
    }

    selectBlock(block) {
        // Remove previous selection
        document.querySelectorAll('.draggable-block').forEach(b => {
            b.classList.remove('selected');
        });

        // Select new block
        block.classList.add('selected');
        this.selectedBlock = block;

        // Update Livewire selection
        if (window.Livewire) {
            window.Livewire.dispatch('selectBlock', { blockId: block.dataset.blockId });
        }
    }

    deselectAll() {
        document.querySelectorAll('.draggable-block').forEach(block => {
            block.classList.remove('selected');
        });
        this.selectedBlock = null;
    }

    addBlockFromSidebar(elementType) {
        // Call Livewire method to add block
        if (window.Livewire) {
            window.Livewire.dispatch('addBlock', { blockType: elementType });
        }
    }

    updateBlockOrder(order) {
        // Call Livewire method to update order
        if (window.Livewire) {
            window.Livewire.dispatch('updateBlockOrder', { order: order });
        }
    }

    updateBlockContent(blockId, content) {
        // Call Livewire method to update content
        if (window.Livewire) {
            window.Livewire.dispatch('updateBlockContent', { blockId: blockId, content: content });
        }
    }

    updateBlockDimensions(blockId, dimensions) {
        // Call Livewire method to update dimensions
        if (window.Livewire) {
            window.Livewire.dispatch('updateBlockStyle', { 
                blockId: blockId, 
                style: dimensions 
            });
        }
    }

    updateBlockPosition(blockId, position) {
        // Call Livewire method to update position
        if (window.Livewire) {
            window.Livewire.dispatch('updateBlockStyle', { 
                blockId: blockId, 
                style: position 
            });
        }
    }

    duplicateBlock(block) {
        // Call Livewire method to duplicate block
        if (window.Livewire) {
            window.Livewire.dispatch('duplicateBlock', { blockId: block.dataset.blockId });
        }
    }

    deleteBlock(block) {
        // Call Livewire method to delete block
        if (window.Livewire) {
            window.Livewire.dispatch('deleteBlock', { blockId: block.dataset.blockId });
        }
    }

    startResize(e, handle) {
        this.isResizing = true;
        this.resizeHandle = handle;
        this.resizeBlock = handle.closest('.draggable-block');
        this.startX = e.clientX;
        this.startY = e.clientY;
        this.startWidth = this.resizeBlock.offsetWidth;
        this.startHeight = this.resizeBlock.offsetHeight;
    }

    handleResize(e) {
        if (!this.isResizing) return;

        const deltaX = e.clientX - this.startX;
        const deltaY = e.clientY - this.startY;
        const handleClass = this.resizeHandle.className;

        let newWidth = this.startWidth;
        let newHeight = this.startHeight;

        if (handleClass.includes('e') || handleClass.includes('ne') || handleClass.includes('se')) {
            newWidth = this.startWidth + deltaX;
        }
        if (handleClass.includes('w') || handleClass.includes('nw') || handleClass.includes('sw')) {
            newWidth = this.startWidth - deltaX;
        }
        if (handleClass.includes('s') || handleClass.includes('se') || handleClass.includes('sw')) {
            newHeight = this.startHeight + deltaY;
        }
        if (handleClass.includes('n') || handleClass.includes('ne') || handleClass.includes('nw')) {
            newHeight = this.startHeight - deltaY;
        }

        // Apply minimum dimensions
        newWidth = Math.max(50, newWidth);
        newHeight = Math.max(50, newHeight);

        this.resizeBlock.style.width = newWidth + 'px';
        this.resizeBlock.style.height = newHeight + 'px';
    }

    endResize() {
        this.isResizing = false;
        this.resizeHandle = null;
        this.resizeBlock = null;
    }

    handleTouchStart(e, block) {
        this.touchStartTime = Date.now();
        this.touchStartBlock = block;
        this.touchStartX = e.touches[0].clientX;
        this.touchStartY = e.touches[0].clientY;
    }

    handleTouchMove(e) {
        const deltaX = Math.abs(e.touches[0].clientX - this.touchStartX);
        const deltaY = Math.abs(e.touches[0].clientY - this.touchStartY);
        
        if (deltaX > 10 || deltaY > 10) {
            this.isDragging = true;
            this.touchStartBlock.classList.add('dragging');
        }
    }

    handleTouchEnd(e) {
        const touchDuration = Date.now() - this.touchStartTime;
        
        if (touchDuration < 200 && !this.isDragging) {
            // Quick tap - select block
            this.selectBlock(this.touchStartBlock);
        } else if (this.isDragging) {
            // Long press and drag - end drag
            this.isDragging = false;
            this.touchStartBlock.classList.remove('dragging');
        }
    }

    updatePropertiesPanel(data) {
        const panel = document.getElementById('properties-content');
        if (!panel) return;

        panel.innerHTML = `
            <div class="property-group">
                <h4>Element Properties</h4>
                <div class="property-field">
                    <label>Element ID</label>
                    <input type="text" value="${data.elementId}" readonly>
                </div>
                <div class="property-field">
                    <label>Element Type</label>
                    <input type="text" value="${data.elementType}" readonly>
                </div>
            </div>
            <div class="property-group">
                <h4>Content</h4>
                <div class="property-field">
                    <label>Text Content</label>
                    <textarea rows="3" onchange="pageBuilder.updateBlockContent('${data.elementId}', this.value)">${data.content}</textarea>
                </div>
            </div>
            <div class="property-group">
                <h4>Style</h4>
                <div class="property-field">
                    <label>Width</label>
                    <input type="text" value="${data.styles.width}" onchange="pageBuilder.updateBlockDimensions('${data.elementId}', {width: this.value})">
                </div>
                <div class="property-field">
                    <label>Height</label>
                    <input type="text" value="${data.styles.height}" onchange="pageBuilder.updateBlockDimensions('${data.elementId}', {height: this.value})">
                </div>
                <div class="property-field">
                    <label>Background Color</label>
                    <input type="color" value="${this.rgbToHex(data.styles.backgroundColor)}" onchange="pageBuilder.updateBlockDimensions('${data.elementId}', {backgroundColor: this.value})">
                </div>
                <div class="property-field">
                    <label>Text Color</label>
                    <input type="color" value="${this.rgbToHex(data.styles.color)}" onchange="pageBuilder.updateBlockDimensions('${data.elementId}', {color: this.value})">
                </div>
                <div class="property-field">
                    <label>Font Size</label>
                    <input type="text" value="${data.styles.fontSize}" onchange="pageBuilder.updateBlockDimensions('${data.elementId}', {fontSize: this.value})">
                </div>
            </div>
        `;
    }

    rgbToHex(rgb) {
        if (rgb.startsWith('#')) return rgb;
        const result = rgb.match(/\d+/g);
        if (!result) return '#000000';
        return '#' + result.map(x => parseInt(x).toString(16).padStart(2, '0')).join('');
    }

    refreshIframeContent() {
        // Refresh iframe content if needed
        if (this.iframe) {
            this.iframe.src = this.iframe.src;
        }
    }

    // Toolbar actions
    undo() { 
        if (window.Livewire) {
            window.Livewire.dispatch('undo');
        }
    }
    
    redo() { 
        if (window.Livewire) {
            window.Livewire.dispatch('redo');
        }
    }
    
    toggleLivePreview() { 
        // Toggle between builder and live preview
        const builder = document.getElementById('canvas-frame');
        const preview = document.getElementById('live-preview-frame');
        const iframe = document.getElementById('live-preview-iframe');
        if (!builder || !preview) return;

        const isPreviewVisible = preview.style.display !== 'none' && preview.offsetParent !== null;
        if (isPreviewVisible) {
            preview.style.display = 'none';
            builder.style.display = 'block';
        } else {
            // ensure iframe has correct src (sandbox by default)
            // keep whatever src page switcher selected
            builder.style.display = 'none';
            preview.style.display = 'block';
        }
    }
    
    preview() { 
        window.open('/builder-sandbox', '_blank'); 
    }
    
    save() { 
        if (window.Livewire) {
            window.Livewire.dispatch('save');
        }
    }
    
    publish() { 
        if (window.Livewire) {
            window.Livewire.dispatch('publish');
        }
    }

    uploadMedia() {
        // Open file upload dialog
        const input = document.createElement('input');
        input.type = 'file';
        input.multiple = true;
        input.accept = 'image/*';
        input.click();
    }
}

// Initialize enhanced page builder when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    console.log('Enhanced page builder initializing...');
    window.pageBuilder = new EnhancedPageBuilder();
    console.log('Enhanced page builder initialized successfully');
});
