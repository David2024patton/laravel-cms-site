@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title . ' - Patriot Pest Control')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">{{ $post->title }}</h1>
      @if($post->excerpt)
        <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
          {{ $post->excerpt }}
        </p>
      @endif
      <div class="flex items-center justify-center space-x-4 text-blue-100">
        <span>{{ $post->formatted_published_date }}</span>
        @if($post->category)
          <span>•</span>
          <span>{{ ucfirst($post->category) }}</span>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- Blog Content -->
<section class="py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($post->featured_image)
      <div class="mb-8">
        <img src="{{ $post->featured_image }}" alt="{{ $post->title }}" class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
      </div>
    @endif
    
    <div class="prose prose-lg max-w-none">
      {!! $post->content !!}
    </div>
    
    @if($post->tags && count($post->tags) > 0)
      <div class="mt-8 pt-8 border-t border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
        <div class="flex flex-wrap gap-2">
          @foreach($post->tags as $tag)
            <span class="inline-block px-3 py-1 text-sm bg-blue-100 text-blue-800 rounded-full">
              {{ $tag }}
            </span>
          @endforeach
        </div>
      </div>
    @endif
  </div>
</section>

<!-- Back to Blog -->
<section class="py-8 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <a href="{{ url('/blog') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
      ← Back to Blog
    </a>
  </div>
</section>
@endsection
