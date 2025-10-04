@extends('layouts.app')

@section('content')
@php
// Define services array
$services = [
    [
        'id' => 'ants',
        'name' => 'Ant Control',
        'description' => 'Effective solutions for ant infestations in and around your property.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1611693507683-a0c2b8517cc3?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'termites',
        'name' => 'Termite Control',
        'description' => 'Protect your property from destructive termites with our specialized treatments.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1626277828517-314c9c37c8f5?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'bed-bugs',
        'name' => 'Bed Bug Treatment',
        'description' => 'Comprehensive bed bug elimination for a peaceful night\'s sleep.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1583532452513-a02186582ccd?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'rodents',
        'name' => 'Rodent Control',
        'description' => 'Effective rodent removal and prevention strategies for your home or business.',
        'icon' => 'mouse',
        'image' => 'https://images.unsplash.com/photo-1548366565-6bbab241282d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1074&q=80'
    ],
    [
        'id' => 'mosquitoes',
        'name' => 'Mosquito Control',
        'description' => 'Reclaim your outdoor spaces with our effective mosquito control solutions.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1584179234471-5c1777f79ae6?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'spiders',
        'name' => 'Spider Control',
        'description' => 'Safe and effective spider control for your home and garden.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1065&q=80'
    ],
    [
        'id' => 'wasps',
        'name' => 'Wasp & Hornet Control',
        'description' => 'Professional removal of wasps, hornets, and their nests from your property.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1568526381923-caf3fd520382?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'cockroaches',
        'name' => 'Cockroach Control',
        'description' => 'Effective elimination of cockroach infestations for a cleaner, healthier environment.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1589656966895-2f33e7653819?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ],
    [
        'id' => 'fleas-ticks',
        'name' => 'Flea & Tick Control',
        'description' => 'Protect your family and pets from disease-carrying fleas and ticks.',
        'icon' => 'bug',
        'image' => 'https://images.unsplash.com/photo-1567460074231-541a2a47963c?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80'
    ]
];
@endphp

<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">Our Pest Control Services</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        Comprehensive pest management solutions for residential and commercial properties.
      </p>
    </div>
  </div>
</section>

<!-- Services Overview -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Comprehensive Pest Solutions</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        We offer a wide range of pest control services to address any infestation issue you may be facing.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach ($services as $service)
      <div class="bg-white rounded-lg shadow-lg overflow-hidden service-card">
        <img src="{{ $service['image'] }}" alt="{{ $service['name'] }}" class="w-full h-48 object-cover" />
        <div class="p-6">
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            {{ $service['name'] }}
          </h3>
          <p class="text-gray-600 mb-4">
            {{ $service['description'] }}
          </p>
          <a href="/pest/{{ $service['id'] }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            Learn more
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1">
              <line x1="5" y1="12" x2="19" y2="12"></line>
              <polyline points="12 5 19 12 12 19"></polyline>
            </svg>
          </a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Our Approach -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Pest Control Approach</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        We follow a systematic approach to ensure effective and long-lasting pest control.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <span class="text-lg font-bold">1</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Inspection
        </h3>
        <p class="text-gray-600">
          We thoroughly inspect your property to identify pest entry points, harborage areas, and the extent of infestation.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <span class="text-lg font-bold">2</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Identification
        </h3>
        <p class="text-gray-600">
          We accurately identify the pest species to determine the most effective treatment methods for your specific situation.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <span class="text-lg font-bold">3</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Treatment
        </h3>
        <p class="text-gray-600">
          We implement targeted treatment strategies using the most effective and environmentally responsible methods available.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md text-center">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <span class="text-lg font-bold">4</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Prevention
        </h3>
        <p class="text-gray-600">
          We provide ongoing monitoring and preventative measures to ensure long-term protection against future infestations.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Residential & Commercial -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <div class="bg-white p-8 rounded-lg shadow-lg">
        <div class="flex items-center mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10 text-blue-600 mr-4">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            <polyline points="9 22 9 12 15 12 15 22"></polyline>
          </svg>
          <h3 class="text-2xl font-bold text-gray-900">Residential Services</h3>
        </div>
        <p class="text-gray-600 mb-6">
          Protect your home and family from unwanted pests with our comprehensive residential pest control services. We offer customized solutions to address your specific needs.
        </p>
        <ul class="space-y-3 mb-6">
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">One-time treatments for immediate issues</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Quarterly preventative maintenance plans</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Eco-friendly options safe for families and pets</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Comprehensive home protection plans</span>
          </li>
        </ul>
        <a href="{{ route('prices') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
          View Residential Plans
        </a>
      </div>
      
      <div class="bg-white p-8 rounded-lg shadow-lg">
        <div class="flex items-center mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-10 w-10 text-blue-600 mr-4">
            <rect x="4" y="2" width="16" height="20" rx="2" ry="2"></rect>
            <line x1="12" y1="18" x2="12.01" y2="18"></line>
          </svg>
          <h3 class="text-2xl font-bold text-gray-900">Commercial Services</h3>
        </div>
        <p class="text-gray-600 mb-6">
          Maintain a pest-free business environment with our specialized commercial pest control services. We understand the unique challenges businesses face and provide discreet, effective solutions.
        </p>
        <ul class="space-y-3 mb-6">
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Customized pest management programs</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Industry-specific solutions (restaurants, healthcare, etc.)</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Compliance with health and safety regulations</span>
          </li>
          <li class="flex items-start">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 mr-2 mt-1">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-700">Discreet service with minimal disruption</span>
          </li>
        </ul>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
          Request Commercial Quote
        </a>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold mb-4">Ready for a Pest-Free Environment?</h2>
    <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
      Contact us today for a free consultation and let our experts provide you with the best pest control solutions.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-blue-600 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
        Get a Free Quote
      </a>
      <a href="tel:+15094715767" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 mr-2">
          <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
        </svg>
        Call (509) 471-5767
      </a>
    </div>
  </div>
</section>
@endsection
