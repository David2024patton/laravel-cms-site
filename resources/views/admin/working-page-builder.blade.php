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
        .page-canvas.drag-over { border-color: #3b82f6; background: #eff6ff; }
        .component-item { background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; margin: 8px 0; cursor: pointer; transition: all 0.2s; user-select: none; }
        .component-item:hover { border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); transform: translateY(-1px); }
        .dropped-component { background: white; border: 1px solid #e2e8f0; border-radius: 8px; margin: 8px 0; position: relative; transition: all 0.2s; }
        .dropped-component:hover { border-color: #3b82f6; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .dropped-component.selected { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .component-controls { position: absolute; top: -8px; right: -8px; background: #ef4444; border-radius: 50%; width: 24px; height: 24px; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; cursor: pointer; opacity: 0; transition: opacity 0.2s; }
        .dropped-component:hover .component-controls { opacity: 1; }
        .component-preview { padding: 16px; }
        .editable { cursor: pointer; border: 2px dashed transparent; transition: all 0.2s; }
        .editable:hover { border-color: #3b82f6; background: rgba(59, 130, 246, 0.05); }
        .editing { border-color: #3b82f6 !important; background: rgba(59, 130, 246, 0.1) !important; }
        .sortable-ghost { opacity: 0.4; }
        .sortable-chosen { transform: rotate(5deg); }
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
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Title</label>
                        <input type="text" id="meta-title" value="{{ $page->meta_title ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                        <textarea id="meta-description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $page->meta_description ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Components -->
            <div class="mb-6">
                <h3 class="font-semibold text-gray-900 mb-3">Components</h3>
                <div id="component-palette">
                    <div class="component-item" data-component="hero" onclick="addComponent('hero')">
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

                    <div class="component-item" data-component="text" onclick="addComponent('text')">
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

                    <div class="component-item" data-component="features" onclick="addComponent('features')">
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

                    <div class="component-item" data-component="cta" onclick="addComponent('cta')">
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
            const component = createComponent(type);
            components.push(component);
            renderCanvas();
            updateComponentCount();
        }

        function createComponent(type) {
            const id = 'comp_' + (++componentIdCounter);
            const componentTypes = {
                hero: {
                    id,
                    type: 'hero',
                    data: {
                        title: 'Your Trusted Partner in Pest Control',
                        subtitle: 'Effective, eco-friendly, and reliable pest management solutions for a healthier home and business.',
                        buttonText: 'Call Us Today',
                        buttonLink: 'tel:509-471-5767'
                    }
                },
                text: {
                    id,
                    type: 'text',
                    data: {
                        content: '<p>Add your text content here. You can use <strong>bold</strong>, <em>italic</em>, and other formatting options.</p>'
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
                }
            };

            return componentTypes[type] || componentTypes.text;
        }

        function renderCanvas() {
            const canvas = document.getElementById('page-canvas');
            
            if (components.length === 0) {
                canvas.innerHTML = `
                    <div class="text-center text-gray-500 py-12">
                        <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <p class="text-lg font-medium">Click components to build your page</p>
                        <p class="text-sm">Start by clicking a Hero Section from the left panel</p>
                    </div>
                `;
                return;
            }

            canvas.innerHTML = components.map(component => renderComponent(component)).join('');
            setupSortable();
        }

        function renderComponent(component) {
            const controls = `
                <div class="component-controls" onclick="deleteComponent('${component.id}')">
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
                                        <h1 class="text-4xl md:text-6xl font-bold mb-6 editable" 
                                            onclick="editText(this, '${component.id}', 'title')" 
                                            data-field="title">${component.data.title}</h1>
                                        <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto editable" 
                                           onclick="editText(this, '${component.id}', 'subtitle')" 
                                           data-field="subtitle">${component.data.subtitle}</p>
                                        <a href="${component.data.buttonLink}" 
                                           class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition-colors editable" 
                                           onclick="editText(this, '${component.id}', 'buttonText')" 
                                           data-field="buttonText">${component.data.buttonText}</a>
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
                                <div class="prose max-w-none p-8 editable" onclick="editHTML(this, '${component.id}', 'content')">
                                    ${component.data.content}
                                </div>
                            </div>
                        </div>
                    `;

                case 'features':
                    const features = component.data.features.map(feature => `
                        <div class="text-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-3 editable" onclick="editFeatureTitle(this, '${component.id}', '${feature.title}')">${feature.title}</h3>
                            <p class="text-gray-600 editable" onclick="editFeatureDesc(this, '${component.id}', '${feature.description}')">${feature.description}</p>
                        </div>
                    `).join('');

                    return `
                        <div class="dropped-component" data-component-id="${component.id}">
                            ${controls}
                            <div class="component-preview">
                                <section class="py-16 bg-gray-50">
                                    <div class="max-w-7xl mx-auto px-4">
                                        <div class="text-center mb-12">
                                            <h2 class="text-3xl font-bold text-gray-900 mb-4 editable" onclick="editText(this, '${component.id}', 'title')">${component.data.title}</h2>
                                            <p class="text-xl text-gray-600 editable" onclick="editText(this, '${component.id}', 'subtitle')">${component.data.subtitle}</p>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                            ${features}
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
                                        <h2 class="text-3xl font-bold mb-4 editable" onclick="editText(this, '${component.id}', 'title')">${component.data.title}</h2>
                                        <p class="text-xl mb-8 text-${component.data.backgroundColor}-100 max-w-3xl mx-auto editable" onclick="editText(this, '${component.id}', 'subtitle')">${component.data.subtitle}</p>
                                        <a href="${component.data.buttonLink}" 
                                           class="inline-flex items-center justify-center px-6 py-3 bg-white text-${component.data.backgroundColor}-600 font-bold rounded-md hover:bg-gray-100 transition-colors editable" 
                                           onclick="editText(this, '${component.id}', 'buttonText')">${component.data.buttonText}</a>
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

        function setupSortable() {
            const canvas = document.getElementById('page-canvas');
            new Sortable(canvas, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                onEnd: function(evt) {
                    updateComponentOrder();
                }
            });
        }

        function updateComponentOrder() {
            const canvas = document.getElementById('page-canvas');
            const componentElements = canvas.querySelectorAll('.dropped-component');
            const newOrder = Array.from(componentElements).map(el => el.dataset.componentId);
            
            components.sort((a, b) => {
                const aIndex = newOrder.indexOf(a.id);
                const bIndex = newOrder.indexOf(b.id);
                return aIndex - bIndex;
            });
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

        function editText(element, componentId, field) {
            const currentText = element.textContent;
            const input = document.createElement('input');
            input.type = 'text';
            input.value = currentText;
            input.className = 'w-full p-2 border border-blue-500 rounded focus:outline-none focus:ring-2 focus:ring-blue-500';
            
            element.innerHTML = '';
            element.appendChild(input);
            element.classList.add('editing');
            input.focus();
            input.select();
            
            function saveEdit() {
                const newText = input.value;
                element.textContent = newText;
                element.classList.remove('editing');
                
                const component = components.find(c => c.id === componentId);
                if (component) {
                    component.data[field] = newText;
                }
            }
            
            function cancelEdit() {
                element.textContent = currentText;
                element.classList.remove('editing');
            }
            
            input.addEventListener('blur', saveEdit);
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    saveEdit();
                } else if (e.key === 'Escape') {
                    cancelEdit();
                }
            });
        }

        function editHTML(element, componentId, field) {
            const currentHTML = element.innerHTML;
            const textarea = document.createElement('textarea');
            textarea.value = currentHTML;
            textarea.className = 'w-full h-32 p-2 border border-blue-500 rounded focus:outline-none focus:ring-2 focus:ring-blue-500';
            
            element.innerHTML = '';
            element.appendChild(textarea);
            element.classList.add('editing');
            textarea.focus();
            
            function saveEdit() {
                const newHTML = textarea.value;
                element.innerHTML = newHTML;
                element.classList.remove('editing');
                
                const component = components.find(c => c.id === componentId);
                if (component) {
                    component.data[field] = newHTML;
                }
            }
            
            function cancelEdit() {
                element.innerHTML = currentHTML;
                element.classList.remove('editing');
            }
            
            textarea.addEventListener('blur', saveEdit);
            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && e.ctrlKey) {
                    saveEdit();
                } else if (e.key === 'Escape') {
                    cancelEdit();
                }
            });
        }

        function loadExistingContent() {
            const existingContent = @json($page->content ?? '');
            if (existingContent && existingContent.trim() !== '') {
                parseHTMLToComponents(existingContent);
                renderCanvas();
                updateComponentCount();
            }
        }

        function parseHTMLToComponents(html) {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;
            
            components = [];
            
            const sections = tempDiv.querySelectorAll('section');
            
            sections.forEach(section => {
                const classes = section.className;
                
                if (classes.includes('bg-gradient-to-r') || classes.includes('hero')) {
                    const title = section.querySelector('h1')?.textContent || 'Your Trusted Partner in Pest Control';
                    const subtitle = section.querySelector('p')?.textContent || 'Effective, eco-friendly, and reliable pest management solutions.';
                    const button = section.querySelector('a');
                    const buttonText = button?.textContent?.trim() || 'Call Us Today';
                    const buttonLink = button?.href || 'tel:509-471-5767';
                    
                    components.push({
                        id: 'comp_' + (++componentIdCounter),
                        type: 'hero',
                        data: {
                            title: title,
                            subtitle: subtitle,
                            buttonText: buttonText,
                            buttonLink: buttonLink
                        }
                    });
                } else if (classes.includes('bg-gray-50') && section.querySelector('.grid')) {
                    const title = section.querySelector('h2')?.textContent || 'Why Choose Us?';
                    const subtitle = section.querySelector('p')?.textContent || 'Experience the difference with our dedicated team.';
                    const featureItems = section.querySelectorAll('.text-center');
                    const features = [];
                    
                    featureItems.forEach(item => {
                        const featureTitle = item.querySelector('h3')?.textContent?.trim();
                        const featureDesc = item.querySelector('p')?.textContent?.trim();
                        if (featureTitle && featureDesc) {
                            features.push({
                                icon: 'shield',
                                title: featureTitle,
                                description: featureDesc
                            });
                        }
                    });
                    
                    if (features.length > 0) {
                        components.push({
                            id: 'comp_' + (++componentIdCounter),
                            type: 'features',
                            data: {
                                title: title,
                                subtitle: subtitle,
                                features: features
                            }
                        });
                    }
                } else if (classes.includes('bg-blue-600') || classes.includes('bg-red-600') || classes.includes('bg-green-600')) {
                    const title = section.querySelector('h2')?.textContent || 'Ready for a Pest-Free Environment?';
                    const subtitle = section.querySelector('p')?.textContent || 'Contact us today for a free consultation.';
                    const button = section.querySelector('a');
                    const buttonText = button?.textContent?.trim() || 'Get Free Quote';
                    const buttonLink = button?.href || '/contact';
                    const backgroundColor = classes.includes('blue') ? 'blue' : classes.includes('red') ? 'red' : 'green';
                    
                    components.push({
                        id: 'comp_' + (++componentIdCounter),
                        type: 'cta',
                        data: {
                            title: title,
                            subtitle: subtitle,
                            buttonText: buttonText,
                            buttonLink: buttonLink,
                            backgroundColor: backgroundColor
                        }
                    });
                } else if (section.querySelector('.prose') || section.querySelector('p')) {
                    const content = section.innerHTML;
                    components.push({
                        id: 'comp_' + (++componentIdCounter),
                        type: 'text',
                        data: {
                            content: content
                        }
                    });
                }
            });
            
            if (components.length === 0 && html.trim()) {
                components.push({
                    id: 'comp_' + (++componentIdCounter),
                    type: 'text',
                    data: {
                        content: html
                    }
                });
            }
        }

        function generateHTML() {
            return components.map(component => renderComponent(component)).join('');
        }

        function savePage() {
            const pageData = {
                title: document.getElementById('page-title').value,
                slug: document.getElementById('page-slug').value,
                meta_title: document.getElementById('meta-title').value,
                meta_description: document.getElementById('meta-description').value,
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
        loadExistingContent();
        updateComponentCount();
    </script>
</body>
</html>
