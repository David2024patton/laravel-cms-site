<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display the blog index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get published blog posts from database
        $blog_posts = Blog::published()
            ->orderBy('published_at', 'desc')
            ->paginate(12);
        
        // Fallback to mock data if no posts exist
        $blog_posts = [
            [
                'id' => 1,
                'title' => 'How to Prevent Ants in Your Kitchen',
                'excerpt' => 'Discover effective strategies to keep ants out of your kitchen and maintain a pest-free home.',
                'date' => '2025-09-15',
                'author' => 'John Smith',
                'image' => 'https://images.unsplash.com/photo-1611693507683-a0c2b8517cc3?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80',
                'category' => 'Prevention',
                'tags' => ['ants', 'kitchen', 'prevention'],
                'slug' => 'ant-control-tips'
            ],
            [
                'id' => 2,
                'title' => 'Identifying Common Household Spiders',
                'excerpt' => 'Learn how to identify common household spiders in the Spokane area and determine which ones require professional attention.',
                'date' => '2025-09-01',
                'author' => 'Sarah Johnson',
                'image' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1065&q=80',
                'category' => 'Identification',
                'tags' => ['spiders', 'identification', 'household pests'],
                'slug' => 'spider-identification'
            ],
            [
                'id' => 3,
                'title' => 'The Dangers of DIY Pest Control',
                'excerpt' => 'Why DIY pest control methods can sometimes do more harm than good, and when to call in the professionals.',
                'date' => '2025-08-20',
                'author' => 'Michael Brown',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80',
                'category' => 'Education',
                'tags' => ['DIY', 'safety', 'professional pest control'],
                'slug' => 'diy-pest-control-dangers'
            ],
            [
                'id' => 4,
                'title' => 'Seasonal Pest Guide: Fall Edition',
                'excerpt' => 'As temperatures drop, certain pests seek shelter indoors. Learn which pests to watch for this fall and how to prevent them.',
                'date' => '2025-08-10',
                'author' => 'Jennifer Lee',
                'image' => 'https://images.unsplash.com/photo-1507783548227-544c3b8fc065?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80',
                'category' => 'Seasonal',
                'tags' => ['fall', 'seasonal pests', 'prevention'],
                'slug' => 'fall-pest-guide'
            ],
            [
                'id' => 5,
                'title' => 'Rodent-Proofing Your Home',
                'excerpt' => 'Comprehensive guide to identifying and sealing entry points to keep mice and rats out of your home.',
                'date' => '2025-07-25',
                'author' => 'David Wilson',
                'image' => 'https://images.unsplash.com/photo-1548366565-6bbab241282d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1074&q=80',
                'category' => 'Prevention',
                'tags' => ['rodents', 'mice', 'rats', 'exclusion'],
                'slug' => 'rodent-proofing'
            ],
            [
                'id' => 6,
                'title' => 'Eco-Friendly Pest Control Methods',
                'excerpt' => 'Discover environmentally responsible approaches to pest management that are effective and safe for your family and pets.',
                'date' => '2025-07-15',
                'author' => 'Emily Green',
                'image' => 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1141&q=80',
                'category' => 'Green Solutions',
                'tags' => ['eco-friendly', 'natural', 'green pest control'],
                'slug' => 'eco-friendly-pest-control'
            ],
        ];

        return view('pages.blog', compact('blog_posts'));
    }

    /**
     * Display a specific blog post.
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function show($slug)
    {
        // Get the blog post from database
        $post = Blog::where('slug', $slug)
            ->where('is_published', true)
            ->where('published_at', '<=', now())
            ->first();

        if (!$post) {
            // Check if we have a specific template for this blog post
            if (view()->exists('pages.blog.' . $slug)) {
                return view('pages.blog.' . $slug);
            }

        // Otherwise, use the generic blog post template with mock data
        // Mock blog post data - in a real implementation, this would come from a database
        $blog_posts = [
            'ant-control-tips' => [
                'title' => 'Effective Ant Control Tips for Homeowners',
                'date' => '2025-08-15',
                'author' => 'Pest Control Expert',
                'category' => 'Ant Control',
                'excerpt' => 'Learn how to effectively manage and prevent ant infestations in your home with these professional tips.',
                'content' => '<p>Ants are among the most common household pests in the Spokane area. While they may seem harmless, they can contaminate food, damage structures, and some species can even bite. Understanding ant behavior and implementing preventative measures is key to keeping these pests at bay.</p>',
                'featured_image' => 'https://via.placeholder.com/800x400',
                'faq' => [
                    [
                        'question' => 'How do I know if I have an ant infestation?',
                        'answer' => 'Signs of an ant infestation include seeing live ants in your home, especially in the kitchen or bathroom; finding ant trails; discovering small piles of debris near baseboards (frass); and noticing damage to wood structures (in the case of carpenter ants).'
                    ],
                ],
                'related_posts' => ['termite-prevention', 'mosquito-control-guide', 'pest-control-seasons'],
            ],
        ];

        $post = $blog_posts[$slug] ?? null;

            if (!$post) {
                abort(404);
            }

            return view('pages.blog-template', compact('post', 'slug'));
        }

        // If we found the post in database, use it
        return view('pages.blog-single', compact('post'));
    }
}
