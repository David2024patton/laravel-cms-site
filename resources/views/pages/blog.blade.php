@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">Pest Control Blog</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        Expert tips, insights, and advice for keeping your property pest-free.
      </p>
    </div>
  </div>
</section>

<!-- Blog Posts Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Latest Articles</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Stay informed with the latest pest control tips and industry insights.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Blog Post 1 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1611693507683-a0c2b8517cc3?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Ant Prevention Tips" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>March 15, 2024</span>
            <span class="mx-2">•</span>
            <span>Pest Prevention</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            10 Effective Ways to Prevent Ant Infestations
          </h3>
          <p class="text-gray-600 mb-4">
            Learn the most effective methods to keep ants out of your home and garden with these proven prevention strategies.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Blog Post 2 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1626277828517-314c9c37c8f5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Termite Signs" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>March 10, 2024</span>
            <span class="mx-2">•</span>
            <span>Termite Control</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            Early Warning Signs of Termite Damage
          </h3>
          <p class="text-gray-600 mb-4">
            Identify the early signs of termite activity before they cause extensive damage to your property.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Blog Post 3 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1584179234471-5c1777f79ae6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Mosquito Control" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>March 5, 2024</span>
            <span class="mx-2">•</span>
            <span>Seasonal Tips</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            Spring Mosquito Control: Getting Ahead of the Season
          </h3>
          <p class="text-gray-600 mb-4">
            Prepare for mosquito season with these proactive control measures to protect your outdoor spaces.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Blog Post 4 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1583532452513-a02186582ccd?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Bed Bug Treatment" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>February 28, 2024</span>
            <span class="mx-2">•</span>
            <span>Bed Bug Control</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            How to Identify and Treat Bed Bug Infestations
          </h3>
          <p class="text-gray-600 mb-4">
            A comprehensive guide to recognizing bed bug problems and the most effective treatment options.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Blog Post 5 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1548366565-6bbab241282d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1074&q=80" alt="Rodent Prevention" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>February 20, 2024</span>
            <span class="mx-2">•</span>
            <span>Rodent Control</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            Winter Rodent Prevention for Homeowners
          </h3>
          <p class="text-gray-600 mb-4">
            Keep mice and rats out of your home during the cold winter months with these essential prevention tips.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>

      <!-- Blog Post 6 -->
      <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <img src="https://images.unsplash.com/photo-1557800636-894a64c1696f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1065&q=80" alt="Spider Control" class="w-full h-48 object-cover" />
        <div class="p-6">
          <div class="flex items-center text-sm text-gray-500 mb-2">
            <span>February 15, 2024</span>
            <span class="mx-2">•</span>
            <span>Spider Control</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-3">
            Common House Spiders and How to Control Them
          </h3>
          <p class="text-gray-600 mb-4">
            Learn about the most common house spiders and safe, effective methods to keep them under control.
          </p>
          <a href="#" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Read More
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
      <nav class="flex items-center space-x-2">
        <a href="#" class="px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">Previous</a>
        <a href="#" class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-md">1</a>
        <a href="#" class="px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">2</a>
        <a href="#" class="px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">3</a>
        <a href="#" class="px-3 py-2 text-sm font-medium text-gray-500 hover:text-gray-700">Next</a>
      </nav>
    </div>
  </div>
</section>

<!-- Newsletter Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Stay Updated</h2>
      <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
        Subscribe to our newsletter for the latest pest control tips and seasonal advice.
      </p>
      <form class="max-w-md mx-auto flex">
        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 border border-gray-300 rounded-l-md focus:ring-blue-500 focus:border-blue-500">
        <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-r-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
          Subscribe
        </button>
      </form>
    </div>
  </div>
</section>
@endsection
