<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Builder - {{ $page->title ?? 'New Page' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/interactjs@1.10.11/dist/interact.min.js"></script>
    <style>
        .draggable-section { 
            position: relative; 
            background: white; 
            border: 2px solid #3b82f6; 
            border-radius: 8px; 
            margin: 8px 0; 
            cursor: move; 
            padding: 20px;
        }
        .component-controls { 
            position: absolute; 
            top: -10px; 
            right: -10px; 
            background: #ef4444; 
            border-radius: 50%; 
            width: 30px; 
            height: 30px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
            font-size: 16px; 
            cursor: pointer; 
        }
    </style>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Individual Draggable Sections</h1>
        
        <div id="page-canvas" class="bg-white p-8 min-h-96">
            @if($page->content)
                <!-- Hero Section -->
                <div class="draggable-section" data-section="hero">
                    <div class="component-controls" onclick="deleteSection(this)">×</div>
                    <h2 class="text-2xl font-bold text-blue-600 mb-4">Hero Section</h2>
                    <p class="text-gray-700">This is the hero section that can be dragged individually.</p>
                </div>

                <!-- About Section -->
                <div class="draggable-section" data-section="about">
                    <div class="component-controls" onclick="deleteSection(this)">×</div>
                    <h2 class="text-2xl font-bold text-green-600 mb-4">About Section</h2>
                    <p class="text-gray-700">This is the about section that can be dragged individually.</p>
                </div>

                <!-- Services Section -->
                <div class="draggable-section" data-section="services">
                    <div class="component-controls" onclick="deleteSection(this)">×</div>
                    <h2 class="text-2xl font-bold text-purple-600 mb-4">Services Section</h2>
                    <p class="text-gray-700">This is the services section that can be dragged individually.</p>
                </div>

                <!-- CTA Section -->
                <div class="draggable-section" data-section="cta">
                    <div class="component-controls" onclick="deleteSection(this)">×</div>
                    <h2 class="text-2xl font-bold text-red-600 mb-4">CTA Section</h2>
                    <p class="text-gray-700">This is the CTA section that can be dragged individually.</p>
                </div>
            @else
                <p class="text-gray-500">No content available</p>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded, setting up draggable sections');
            setupDraggableSections();
        });

        function setupDraggableSections() {
            const sections = document.querySelectorAll('.draggable-section');
            console.log('Found sections:', sections.length);
            
            sections.forEach((section, index) => {
                console.log('Setting up section:', index);
                interact(section)
                    .draggable({
                        onstart: function(event) {
                            console.log('Drag started');
                            event.target.style.opacity = '0.7';
                        },
                        onmove: function(event) {
                            const target = event.target;
                            const x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
                            const y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;
                            
                            target.style.left = x + 'px';
                            target.style.top = y + 'px';
                            
                            target.setAttribute('data-x', x);
                            target.setAttribute('data-y', y);
                        },
                        onend: function(event) {
                            console.log('Drag ended');
                            event.target.style.opacity = '1';
                        }
                    });
            });
        }

        function deleteSection(button) {
            console.log('Delete section clicked');
            const section = button.closest('.draggable-section');
            if (section && confirm('Are you sure you want to delete this section?')) {
                section.remove();
                console.log('Section deleted');
            }
        }
    </script>
</body>
</html>
