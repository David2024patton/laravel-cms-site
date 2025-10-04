<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageBuilder extends Component
{
    use WithFileUploads;

    public $pageId;
    public $page;
    public $pageContent = "";
    public $pageTitle = "";
    public $pageSlug = "";
    public $activeTab = "elements";
    public $deviceView = "desktop";
    public $builderMode = true;
    public $livePreview = true;
    public $codeEditor = false;
    public $autoSaveEnabled = true;
    public $lastSaved = null;
    public $hasUnsavedChanges = false;
    public $selectedElementId = null;
    public $selectedElementType = null;
    public $selectedElementData = [];
    public $uploadedFiles = [];
    public $mediaFiles = [];
    public $blocks = [];
    public $blockCounter = 0;
    public $isDragging = false;
    public $dragPreview = null;

    public function mount($pageId = null)
    {
        $this->pageId = $pageId;
        
        if ($pageId === "sandbox" || $pageId === "sandbox/new") {
            $this->page = (object)[
                "id" => "sandbox",
                "slug" => "builder-sandbox",
                "title" => "Builder Sandbox",
                "content" => ""
            ];
        } else {
            $this->page = Page::findOrFail($pageId);
        }
        
        $this->pageTitle = $this->page->title ?? "";
        $this->pageSlug = $this->page->slug ?? "";
        $this->pageContent = $this->page->content ?? "";
    }

    public function render()
    {
        return view("livewire.page-builder")
            ->layout("layouts.admin");
    }

    public function switchTab($tabName)
    {
        $this->activeTab = $tabName;
    }

    public function setDeviceView($device)
    {
        $this->deviceView = $device;
    }

    public function toggleBuilderMode()
    {
        $this->builderMode = !$this->builderMode;
    }

    public function toggleLivePreview()
    {
        $this->livePreview = !$this->livePreview;
    }

    public function toggleCodeEditor()
    {
        $this->codeEditor = !$this->codeEditor;
    }

    public function save()
    {
        if ($this->pageId === "sandbox") {
            Storage::put("sandbox-content.html", $this->pageContent);
        } else {
            $page = Page::findOrFail($this->pageId);
            $page->update([
                "content" => $this->pageContent,
                "title" => $this->pageTitle,
                "slug" => $this->pageSlug,
            ]);
        }
        
        $this->lastSaved = now();
        $this->hasUnsavedChanges = false;
        $this->dispatch("saved");
    }

    public function publish()
    {
        $this->save();
        $this->dispatch("published");
    }

    // Additional methods for full functionality
    public function addElement($elementType, $targetPath = null)
    {
        $elementData = $this->createElementData($elementType);
        $this->pageContent .= $this->generateElementHTML($elementData);
        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function addComponent($componentType)
    {
        $componentHTML = $this->getComponentHTML($componentType);
        $this->pageContent .= $componentHTML;
        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function generateAISection($prompt)
    {
        $aiContent = $this->simulateAIGeneration($prompt);
        $this->pageContent .= $aiContent;
        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function optimizeContent($elementId)
    {
        $optimizedContent = $this->simulateContentOptimization($elementId);
        $this->updateElementContent($elementId, $optimizedContent);
    }

    public function suggestLayout()
    {
        $suggestions = $this->simulateLayoutSuggestions();
        $this->dispatch('show-layout-suggestions', suggestions: $suggestions);
    }

    public function undo()
    {
        // Implement undo functionality
    }

    public function redo()
    {
        // Implement redo functionality
    }

    // Helper methods
    private function createElementData($elementType)
    {
        return [
            'id' => uniqid('element_'),
            'type' => $elementType,
            'content' => $this->getDefaultElementContent($elementType),
            'style' => $this->getDefaultElementStyle($elementType),
        ];
    }

    private function generateElementHTML($elementData)
    {
        return match($elementData['type']) {
            'heading' => "<h2 id=\"{$elementData['id']}\" class=\"editable-heading\">{$elementData['content']}</h2>",
            'text' => "<p id=\"{$elementData['id']}\" class=\"editable-text\">{$elementData['content']}</p>",
            'button' => "<button id=\"{$elementData['id']}\" class=\"btn btn-primary editable-button\">{$elementData['content']}</button>",
            'image' => "<img id=\"{$elementData['id']}\" src=\"{$elementData['content']}\" class=\"editable-image\" alt=\"\">",
            'container' => "<div id=\"{$elementData['id']}\" class=\"container editable-container\">{$elementData['content']}</div>",
            'section' => "<section id=\"{$elementData['id']}\" class=\"editable-section\">{$elementData['content']}</section>",
            default => "<div id=\"{$elementData['id']}\" class=\"editable-element\">{$elementData['content']}</div>"
        };
    }

    private function getDefaultElementContent($elementType)
    {
        return match($elementType) {
            'heading' => 'New Heading',
            'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            'button' => 'Click Me',
            'image' => 'https://via.placeholder.com/400x300',
            'container' => 'Container content',
            'section' => 'Section content',
            default => 'Element content'
        };
    }

    private function getDefaultElementStyle($elementType)
    {
        return [
            'margin' => '0',
            'padding' => '1rem',
            'background' => 'transparent',
            'color' => '#000000',
            'fontSize' => '16px',
            'fontWeight' => 'normal',
        ];
    }

    private function getComponentHTML($componentType)
    {
        return match($componentType) {
            'hero-banner' => '<section class="hero-banner"><h1>Hero Banner</h1><p>Welcome to our amazing site!</p><button class="btn btn-primary">Get Started</button></section>',
            'feature-grid' => '<section class="feature-grid"><div class="grid grid-cols-3 gap-4"><div class="feature-card">Feature 1</div><div class="feature-card">Feature 2</div><div class="feature-card">Feature 3</div></div></section>',
            'testimonial' => '<section class="testimonial"><blockquote>"This is amazing!"</blockquote><cite>- Happy Customer</cite></section>',
            'pricing-table' => '<section class="pricing-table"><div class="pricing-card"><h3>Basic Plan</h3><div class="price">$29/month</div><ul><li>Feature 1</li><li>Feature 2</li></ul><button class="btn btn-primary">Choose Plan</button></div></section>',
            'newsletter-signup' => '<section class="newsletter-signup"><h3>Subscribe to our newsletter</h3><form><input type="email" placeholder="Enter your email"><button type="submit">Subscribe</button></form></section>',
            default => '<div class="component">Component content</div>'
        };
    }

    private function simulateAIGeneration($prompt)
    {
        return "<div class=\"ai-generated-section\"><h3>AI Generated Section</h3><p>Generated content based on: {$prompt}</p></div>";
    }

    private function simulateContentOptimization($elementId)
    {
        return "Optimized content for element: {$elementId}";
    }

    private function simulateLayoutSuggestions()
    {
        return [
            ['name' => 'Modern Layout', 'description' => 'Clean and modern design'],
            ['name' => 'Classic Layout', 'description' => 'Traditional and professional'],
            ['name' => 'Creative Layout', 'description' => 'Bold and innovative design'],
        ];
    }

    private function updateElementContent($elementId, $content)
    {
        // Implement element content update
    }

    private function autoSave()
    {
        if ($this->autoSaveEnabled && $this->hasUnsavedChanges) {
            $this->save();
        }
    }

    public function addMedia($mediaUrl)
    {
        $imageHTML = "<img src=\"{$mediaUrl}\" class=\"editable-image\" alt=\"Media\">";
        $this->pageContent .= $imageHTML;
        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function uploadMedia()
    {
        if ($this->uploadedFiles) {
            foreach ($this->uploadedFiles as $file) {
                $path = $file->store('media', 'public');
                $this->mediaFiles[] = [
                    'name' => $file->getClientOriginalName(),
                    'url' => asset('storage/' . $path)
                ];
            }
            $this->uploadedFiles = [];
        }
    }

    public function selectElement($elementId, $elementType)
    {
        $this->selectedElementId = $elementId;
        $this->selectedElementType = $elementType;
        $this->selectedElementData = [
            'content' => 'Sample content',
            'style' => [
                'background' => '#ffffff',
                'color' => '#000000',
                'fontSize' => '16',
                'padding' => '16'
            ]
        ];
    }

    public function updatedPageContent()
    {
        $this->hasUnsavedChanges = true;
        if ($this->autoSaveEnabled) {
            $this->autoSave();
        }
    }

    public function updatedPageTitle()
    {
        $this->hasUnsavedChanges = true;
    }

    public function updatedPageSlug()
    {
        $this->hasUnsavedChanges = true;
    }

    // Drag and Drop Methods
    public function updateBlockOrder($order)
    {
        $this->blocks = collect($order)->map(function ($item) {
            return $this->blocks[$item['value']] ?? null;
        })->filter()->values()->toArray();
        
        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function addBlock($blockType, $position = null)
    {
        $blockId = 'block_' . ++$this->blockCounter;
        $block = [
            'id' => $blockId,
            'type' => $blockType,
            'content' => $this->getDefaultBlockContent($blockType),
            'style' => $this->getDefaultBlockStyle($blockType),
            'position' => $position ?? count($this->blocks),
            'editable' => true,
            'resizable' => true,
            'draggable' => true,
        ];

        if ($position !== null) {
            array_splice($this->blocks, $position, 0, [$block]);
        } else {
            $this->blocks[] = $block;
        }

        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function selectBlock($blockId)
    {
        $this->selectedElementId = $blockId;
        $block = collect($this->blocks)->firstWhere('id', $blockId);
        
        if ($block) {
            $this->selectedElementType = $block['type'];
            $this->selectedElementData = $block;
        }
    }

    public function updateBlockContent($blockId, $content)
    {
        $index = collect($this->blocks)->search(function ($block) use ($blockId) {
            return $block['id'] === $blockId;
        });

        if ($index !== false) {
            $this->blocks[$index]['content'] = $content;
            $this->hasUnsavedChanges = true;
            $this->autoSave();
        }
    }

    public function updateBlockStyle($blockId, $style)
    {
        $index = collect($this->blocks)->search(function ($block) use ($blockId) {
            return $block['id'] === $blockId;
        });

        if ($index !== false) {
            $this->blocks[$index]['style'] = array_merge($this->blocks[$index]['style'], $style);
            $this->hasUnsavedChanges = true;
            $this->autoSave();
        }
    }

    public function deleteBlock($blockId)
    {
        $this->blocks = collect($this->blocks)->reject(function ($block) use ($blockId) {
            return $block['id'] === $blockId;
        })->values()->toArray();

        if ($this->selectedElementId === $blockId) {
            $this->selectedElementId = null;
            $this->selectedElementType = null;
            $this->selectedElementData = [];
        }

        $this->hasUnsavedChanges = true;
        $this->autoSave();
    }

    public function duplicateBlock($blockId)
    {
        $block = collect($this->blocks)->firstWhere('id', $blockId);
        
        if ($block) {
            $newBlockId = 'block_' . ++$this->blockCounter;
            $newBlock = $block;
            $newBlock['id'] = $newBlockId;
            $newBlock['content'] = $block['content'] . ' (Copy)';
            
            $index = collect($this->blocks)->search(function ($b) use ($blockId) {
                return $b['id'] === $blockId;
            });
            
            array_splice($this->blocks, $index + 1, 0, [$newBlock]);
            
            $this->hasUnsavedChanges = true;
            $this->autoSave();
        }
    }

    public function startDrag($blockId)
    {
        $this->isDragging = true;
        $this->dragPreview = $blockId;
    }

    public function endDrag()
    {
        $this->isDragging = false;
        $this->dragPreview = null;
    }

    // Helper methods for block management
    private function getDefaultBlockContent($blockType)
    {
        return match($blockType) {
            'heading' => 'New Heading',
            'text' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.',
            'button' => 'Click Me',
            'image' => 'https://via.placeholder.com/400x300',
            'container' => 'Container content',
            'section' => 'Section content',
            'hero' => 'Hero Section',
            'features' => 'Features Grid',
            'testimonial' => 'Customer Testimonial',
            'pricing' => 'Pricing Table',
            'newsletter' => 'Newsletter Signup',
            default => 'Block content'
        };
    }

    private function getDefaultBlockStyle($blockType)
    {
        return [
            'margin' => '0',
            'padding' => '1rem',
            'background' => 'transparent',
            'color' => '#000000',
            'fontSize' => '16px',
            'fontWeight' => 'normal',
            'width' => '100%',
            'height' => 'auto',
            'minHeight' => '50px',
        ];
    }

    public function renderBlockContent($block)
    {
        return match($block['type']) {
            'heading' => "<h2 style=\"font-size: {$block['style']['fontSize']}\">{$block['content']}</h2>",
            'text' => "<p style=\"font-size: {$block['style']['fontSize']}\">{$block['content']}</p>",
            'button' => "<button class=\"bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700\" style=\"font-size: {$block['style']['fontSize']}\">{$block['content']}</button>",
            'image' => "<img src=\"{$block['content']}\" alt=\"Image\" class=\"max-w-full h-auto rounded-lg\">",
            'container' => "<div class=\"border-2 border-dashed border-gray-300 p-4 rounded-lg\">{$block['content']}</div>",
            'section' => "<section class=\"border border-gray-200 p-4 rounded-lg\">{$block['content']}</section>",
            'hero' => "<div class=\"bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20 text-center rounded-lg\"><h1 class=\"text-5xl font-bold mb-6\">{$block['content']}</h1><p class=\"text-xl mb-8\">Welcome to our amazing site!</p><button class=\"bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold\">Get Started</button></div>",
            'features' => "<div class=\"py-16 bg-gray-50 rounded-lg\"><h2 class=\"text-3xl font-bold text-center mb-12\">{$block['content']}</h2><div class=\"grid md:grid-cols-3 gap-8\"><div class=\"text-center p-6 bg-white rounded-lg shadow\"><h3 class=\"text-xl font-semibold mb-3\">Feature 1</h3><p class=\"text-gray-600\">Description</p></div><div class=\"text-center p-6 bg-white rounded-lg shadow\"><h3 class=\"text-xl font-semibold mb-3\">Feature 2</h3><p class=\"text-gray-600\">Description</p></div><div class=\"text-center p-6 bg-white rounded-lg shadow\"><h3 class=\"text-xl font-semibold mb-3\">Feature 3</h3><p class=\"text-gray-600\">Description</p></div></div></div>",
            'testimonial' => "<div class=\"py-16 bg-white rounded-lg\"><div class=\"max-w-4xl mx-auto px-4 text-center\"><div class=\"bg-gray-50 p-8 rounded-lg\"><i class=\"fas fa-quote-left text-4xl text-blue-600 mb-4\"></i><p class=\"text-xl text-gray-700 mb-6\">\"{$block['content']}\"</p><div class=\"flex items-center justify-center\"><img src=\"https://via.placeholder.com/60\" alt=\"Customer\" class=\"w-15 h-15 rounded-full mr-4\"><div><h4 class=\"font-semibold text-gray-900\">John Doe</h4><p class=\"text-gray-600\">CEO, Company Inc.</p></div></div></div></div></div>",
            'pricing' => "<div class=\"py-16 bg-gray-50 rounded-lg\"><h2 class=\"text-3xl font-bold text-center mb-12\">{$block['content']}</h2><div class=\"grid md:grid-cols-3 gap-8\"><div class=\"bg-white rounded-lg shadow-lg p-8 text-center\"><h3 class=\"text-2xl font-bold mb-4\">Basic</h3><div class=\"text-4xl font-bold text-blue-600 mb-6\">$29<span class=\"text-lg text-gray-600\">/mo</span></div><button class=\"w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700\">Choose Plan</button></div></div></div>",
            'newsletter' => "<div class=\"py-16 bg-blue-600 text-white rounded-lg\"><div class=\"max-w-4xl mx-auto px-4 text-center\"><h2 class=\"text-3xl font-bold mb-4\">{$block['content']}</h2><p class=\"text-xl mb-8\">Subscribe to our newsletter for the latest updates.</p><form class=\"max-w-md mx-auto flex\"><input type=\"email\" placeholder=\"Enter your email\" class=\"flex-1 px-4 py-3 rounded-l-lg text-gray-900\"><button type=\"submit\" class=\"bg-white text-blue-600 px-6 py-3 rounded-r-lg font-semibold\">Subscribe</button></form></div></div>",
            default => "<div class=\"p-4 bg-gray-100 rounded\">{$block['content']}</div>"
        };
    }

    public function __invoke()
    {
        return $this->render();
    }
}
