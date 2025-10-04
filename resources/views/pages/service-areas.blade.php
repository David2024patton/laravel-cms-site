@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">Service Areas</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        We provide professional pest control services throughout Spokane and surrounding areas.
      </p>
    </div>
  </div>
</section>

<!-- Service Areas Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Areas We Serve</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Our experienced technicians provide reliable pest control services across the Pacific Northwest.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Spokane Area -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Spokane Metropolitan Area
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Spokane</li>
          <li>Spokane Valley</li>
          <li>North Spokane</li>
          <li>South Hill</li>
          <li>Downtown Spokane</li>
          <li>West Plains</li>
          <li>Millwood</li>
          <li>Dishman</li>
        </ul>
      </div>

      <!-- Surrounding Washington Areas -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Washington Surrounding Areas
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Cheney</li>
          <li>Liberty Lake</li>
          <li>Airway Heights</li>
          <li>Medical Lake</li>
          <li>Deer Park</li>
          <li>Mead</li>
          <li>Nine Mile Falls</li>
          <li>Fairfield</li>
        </ul>
      </div>

      <!-- Idaho Areas -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Northern Idaho
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Coeur d'Alene</li>
          <li>Post Falls</li>
          <li>Hayden</li>
          <li>Rathdrum</li>
          <li>Sandpoint</li>
          <li>Spirit Lake</li>
          <li>Athol</li>
          <li>Dalton Gardens</li>
        </ul>
      </div>

      <!-- Additional Areas -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Extended Service Areas
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Pullman</li>
          <li>Moscow, ID</li>
          <li>Lewiston, ID</li>
          <li>Clarkston</li>
          <li>Colville</li>
          <li>Newport</li>
          <li>Priest River, ID</li>
          <li>Bonners Ferry, ID</li>
        </ul>
      </div>

      <!-- Commercial Areas -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Commercial Districts
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Downtown Business District</li>
          <li>Industrial Parks</li>
          <li>Shopping Centers</li>
          <li>Restaurant Districts</li>
          <li>Healthcare Facilities</li>
          <li>Educational Institutions</li>
          <li>Warehouses</li>
          <li>Office Buildings</li>
        </ul>
      </div>

      <!-- Special Services -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Specialized Service Areas
        </h3>
        <ul class="space-y-2 text-gray-600">
          <li>Rural Properties</li>
          <li>Lakefront Homes</li>
          <li>Mountain Cabins</li>
          <li>Agricultural Facilities</li>
          <li>Vacation Rentals</li>
          <li>Multi-family Housing</li>
          <li>Senior Living Communities</li>
          <li>New Construction</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Coverage Map Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Coverage Area</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        We serve a wide area across Eastern Washington and Northern Idaho.
      </p>
    </div>
    
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
      <!-- Map Placeholder -->
      <div class="h-96 bg-gray-300 flex items-center justify-center">
        <p class="text-gray-600">Service Area Map - Coverage across Spokane, WA and Northern Idaho</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold mb-4">Don't See Your Area Listed?</h2>
    <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
      We're always expanding our service areas. Contact us to see if we can provide pest control services in your location.
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-blue-600 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
        Contact Us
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
