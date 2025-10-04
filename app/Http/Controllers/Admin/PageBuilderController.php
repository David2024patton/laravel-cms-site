<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageBuilderController extends Controller
{
    public function index()
    {
        $pages = Page::select(['id', 'title', 'slug', 'is_active', 'template'])
                    ->orderBy('title')
                    ->get();
        return view('admin.pages-index', compact('pages'));
    }

    public function pageBuilderIndex()
    {
        $pages = Page::select(['id', 'title', 'slug', 'is_active', 'template'])
                    ->orderBy('title')
                    ->get();
        return view('admin.page-builder-index', compact('pages'));
    }

    public function show($id)
    {
        $page = Page::findOrFail($id);
        
        return view('admin.page-builder-pro', compact('page'));
    }

    public function sandbox()
    {
        $page = (object) [
            'id' => 0,
            'title' => 'Sandbox',
            'slug' => 'builder-sandbox'
        ];
        return view('admin.page-builder-pro', compact('page'));
    }

    public function save(Request $request, $id = null)
    {
        try {
            $data = $request->validate([
                'title' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
                'content' => 'required|string',
                'components' => 'nullable|array',
            ]);

            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            // Ensure slug is unique
            $originalSlug = $data['slug'];
            $counter = 1;
            while (Page::where('slug', $data['slug'])->where('id', '!=', $id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }

            if ($id) {
                $page = Page::findOrFail($id);
                $page->update($data);
            } else {
                $data['is_active'] = true;
                $data['template'] = 'custom';
                $page = Page::create($data);
            }

            return response()->json([
                'success' => true,
                'message' => 'Page saved successfully',
                'page' => $page
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving page: ' . $e->getMessage()
            ], 500);
        }
    }

    public function load($id)
    {
        try {
            $page = Page::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'content' => $page->content,
                'elements' => json_decode($page->custom_fields ?? '[]', true),
                'lastModified' => $page->updated_at
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading page: ' . $e->getMessage()
            ], 500);
        }
    }

    public function publish(Request $request, $id)
    {
        try {
            $page = Page::findOrFail($id);
            
            $data = $request->validate([
                'content' => 'required|string',
                'elements' => 'nullable|array',
                'meta_title' => 'nullable|string|max:255',
                'meta_description' => 'nullable|string|max:500',
            ]);

            $page->update([
                'content' => $data['content'],
                'custom_fields' => json_encode($data['elements'] ?? []),
                'meta_title' => $data['meta_title'] ?? $page->meta_title,
                'meta_description' => $data['meta_description'] ?? $page->meta_description,
                'is_active' => true,
                'published_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Page published successfully',
                'page' => $page
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error publishing page: ' . $e->getMessage()
            ], 500);
        }
    }

    public function preview(Request $request)
    {
        $components = $request->input('components', []);
        $html = $this->generatePreviewHTML($components);
        
        return response($html)->header('Content-Type', 'text/html');
    }

    private function generatePreviewHTML($components)
    {
        $html = '<!DOCTYPE html><html><head><title>Page Preview</title><script src="https://cdn.tailwindcss.com"></script></head><body>';
        
        foreach ($components as $component) {
            $html .= $this->renderComponent($component);
        }
        
        $html .= '</body></html>';
        
        return $html;
    }

    private function renderComponent($component)
    {
        switch ($component['type']) {
            case 'hero':
                return $this->renderHeroComponent($component['data']);
            case 'text':
                return $this->renderTextComponent($component['data']);
            case 'image':
                return $this->renderImageComponent($component['data']);
            case 'features':
                return $this->renderFeaturesComponent($component['data']);
            case 'cta':
                return $this->renderCTAComponent($component['data']);
            case 'form':
                return $this->renderFormComponent($component['data']);
            default:
                return '<div class="p-4 border-2 border-dashed border-gray-300 rounded">Unknown component</div>';
        }
    }

    private function renderHeroComponent($data)
    {
        return '
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">' . htmlspecialchars($data['title']) . '</h1>
                <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">' . htmlspecialchars($data['subtitle']) . '</p>
                <a href="' . htmlspecialchars($data['buttonLink']) . '" class="inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-bold rounded-md transition-colors">
                    ' . htmlspecialchars($data['buttonText']) . '
                </a>
            </div>
        </section>';
    }

    private function renderTextComponent($data)
    {
        return '<div class="prose max-w-none p-8">' . $data['content'] . '</div>';
    }

    private function renderImageComponent($data)
    {
        return '
        <div class="text-center p-8">
            <img src="' . htmlspecialchars($data['src']) . '" alt="' . htmlspecialchars($data['alt']) . '" class="mx-auto max-w-full h-auto rounded-lg shadow-lg">
            ' . ($data['caption'] ? '<p class="mt-2 text-sm text-gray-600">' . htmlspecialchars($data['caption']) . '</p>' : '') . '
        </div>';
    }

    private function renderFeaturesComponent($data)
    {
        $features = '';
        foreach ($data['features'] as $feature) {
            $features .= '
            <div class="text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-3">' . htmlspecialchars($feature['title']) . '</h3>
                <p class="text-gray-600">' . htmlspecialchars($feature['description']) . '</p>
            </div>';
        }

        return '
        <section class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">' . htmlspecialchars($data['title']) . '</h2>
                    <p class="text-xl text-gray-600">' . htmlspecialchars($data['subtitle']) . '</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    ' . $features . '
                </div>
            </div>
        </section>';
    }

    private function renderCTAComponent($data)
    {
        return '
        <section class="py-16 bg-' . $data['backgroundColor'] . '-600 text-white">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <h2 class="text-3xl font-bold mb-4">' . htmlspecialchars($data['title']) . '</h2>
                <p class="text-xl mb-8 text-' . $data['backgroundColor'] . '-100 max-w-3xl mx-auto">' . htmlspecialchars($data['subtitle']) . '</p>
                <a href="' . htmlspecialchars($data['buttonLink']) . '" class="inline-flex items-center justify-center px-6 py-3 bg-white text-' . $data['backgroundColor'] . '-600 font-bold rounded-md hover:bg-gray-100 transition-colors">
                    ' . htmlspecialchars($data['buttonText']) . '
                </a>
            </div>
        </section>';
    }

    private function renderFormComponent($data)
    {
        return '
        <section class="py-16 bg-gray-50">
            <div class="max-w-2xl mx-auto px-4">
                <div class="text-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">' . htmlspecialchars($data['title']) . '</h2>
                    <p class="text-xl text-gray-600">' . htmlspecialchars($data['subtitle']) . '</p>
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
        </section>';
    }
}
