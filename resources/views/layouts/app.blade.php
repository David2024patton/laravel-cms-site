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
    </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    @if(request()->has('builder'))
    <style>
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
        // Lightweight selection highlighter to mirror picks back to editor (future hookup)
        (function(){
            const highlight=document.createElement('div');
            highlight.id='builder-overlay-highlight';
            document.body.appendChild(highlight);
            function rect(el){const r=el.getBoundingClientRect();highlight.style.left=r.left+window.scrollX+'px';highlight.style.top=r.top+window.scrollY+'px';highlight.style.width=r.width+'px';highlight.style.height=r.height+'px'}
            document.addEventListener('mouseover',e=>{
                const el=e.target.closest('section,main,header,footer,div,article');
                if(!el) return; rect(el);
            },{capture:true});
            document.addEventListener('click',e=>{
                e.preventDefault(); e.stopPropagation();
                const el=e.target.closest('section,main,header,footer,div,article');
                if(!el) return; rect(el);
                // Send selection to builder via postMessage
                try{
                    const path = (function(el){
                        const parts=[]; let node=el;
                        while(node && node.nodeType===1 && node!==document.body){
                            let sel=node.nodeName.toLowerCase();
                            if(node.id){ sel += `#${node.id}`; parts.unshift(sel); break; }
                            const cls=(node.className||'').toString().trim().split(/\s+/).filter(Boolean).slice(0,3).join('.');
                            if(cls) sel += `.${cls.replace(/\./g,'.')}`;
                            const siblings=Array.from(node.parentNode?.children||[]).filter(n=>n.nodeName===node.nodeName);
                            if(siblings.length>1){ sel += `:nth-of-type(${siblings.indexOf(node)+1})`; }
                            parts.unshift(sel);
                            node=node.parentElement;
                        }
                        return parts.length? parts.join(' > '): 'body';
                    })(el);
                    window.parent.postMessage({type:'builder.select', path}, '*');
                }catch(_){}
            },{capture:true});

            // Enable receiving drag payload and support drops to insert placeholder blocks
            document.addEventListener('dragover', e => {
                e.preventDefault();
            }, {capture:true});
            document.addEventListener('drop', e => {
                e.preventDefault();
                // Find a reasonable container to insert into
                const target = e.target.closest('main,section,div,article,header,footer,body');
                if(!target) return;
                let payload = null;
                try { payload = JSON.parse(e.dataTransfer.getData('text/plain')); } catch(_) {}
                if(!payload && window.parent && window.parent.pageBuilder){ payload = window.parent.pageBuilder.dragPayload || null; }
                if(!payload) return;
                const block = document.createElement('div');
                block.setAttribute('data-builder-inserted','1');
                block.style.outline='2px dashed #60a5fa';
                block.style.margin='12px 0';
                block.style.padding='16px';
                block.style.background='#f8fafc';
                if(payload.element==='heading'){ block.innerHTML = '<h2 contenteditable="true">New Heading</h2>'; }
                else if(payload.element==='text'){ block.innerHTML = '<p contenteditable="true">New paragraph text...</p>'; }
                else if(payload.element==='image'){ block.innerHTML = '<img alt="" src="https://via.placeholder.com/800x400" style="max-width:100%;height:auto;border-radius:8px;" />'; }
                else if(payload.element==='button'){ block.innerHTML = '<a href="#" style="display:inline-block;background:#2563eb;color:#fff;padding:10px 16px;border-radius:8px;">Button</a>'; }
                else if(payload.element==='container'){ block.innerHTML = '<div style="border:2px dashed #cbd5e1;padding:16px;border-radius:8px;">Container</div>'; }
                else if(payload.element==='row'){ block.innerHTML = '<div style="display:flex;gap:16px;border:1px solid #e5e7eb;padding:16px;border-radius:8px;"><div style="flex:1">Col 1</div><div style="flex:1">Col 2</div></div>'; }
                else if(payload.element==='column'){ block.innerHTML = '<div style="border:1px solid #e5e7eb;padding:16px;border-radius:8px;">Column</div>'; }
                else if(payload.element==='grid'){ block.innerHTML = '<div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px"><div class="g">Item</div><div class="g">Item</div><div class="g">Item</div></div>'; }
                else { block.innerHTML = '<div contenteditable="true">New element</div>'; }
                target.appendChild(block);
                // Notify editor a mutation occurred (to refresh height and selection)
                try { window.parent.postMessage({type:'builder.mutated'}, '*'); } catch(_) {}
            }, {capture:true});

            // Make all sections draggable and reorderable
            let dragEl = null, startY = 0, placeholder = null;
            
            document.addEventListener('mousedown', e => {
                const el = e.target.closest('section, main, div[class*="section"], div[class*="container"]');
                if (!el || el.closest('[data-builder-inserted]')) return;
                
                dragEl = el;
                startY = e.clientY;
                el.style.cursor = 'move';
                el.style.opacity = '0.7';
                
                // Create placeholder
                placeholder = document.createElement('div');
                placeholder.style.height = el.offsetHeight + 'px';
                placeholder.style.border = '2px dashed #3b82f6';
                               placeholder.style.margin = '12px 0';
                placeholder.style.background = '#f0f9ff';
                
                el.parentNode.insertBefore(placeholder, el);
            }, {capture: true});
            
            document.addEventListener('mousemove', e => {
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
            }, {capture: true});
            
            document.addEventListener('mouseup', () => {
                if (dragEl && placeholder) {
                    dragEl.parentNode.insertBefore(dragEl, placeholder);
                    dragEl.parentNode.removeChild(placeholder);
                    dragEl.style.cursor = 'default';
                    dragEl.style.opacity = '1';
                    dragEl = null;
                    placeholder = null;
                    try { window.parent.postMessage({type:'builder.mutated'}, '*'); } catch(_) {}
                }
            }, {capture: true});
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