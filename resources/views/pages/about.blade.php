@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">About Patriot Pest Control</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        Your trusted partner in effective and eco-friendly pest management solutions.
      </p>
    </div>
  </div>
</section>

<!-- About Content Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
      <div>
        <h2 class="text-3xl font-bold text-gray-900 mb-6">
          Our Mission
        </h2>
        <p class="text-lg text-gray-600 mb-6">
          At Patriot Pest Control, our mission is to provide exceptional pest management services that protect our customers' health, property, and peace of mind while maintaining the highest standards of environmental responsibility.
        </p>
        <p class="text-lg text-gray-600 mb-6">
          We are committed to using the most effective, innovative, and environmentally conscious pest control methods available, ensuring that our customers receive the best possible service with minimal impact on the environment.
        </p>
        <div class="bg-blue-50 border-l-4 border-blue-600 p-4 mb-6">
          <p class="text-blue-700 font-medium">
            "Our goal is not just to eliminate pests, but to create healthier living and working environments for our customers."
          </p>
        </div>
      </div>
      <div class="relative">
        <img src="https://images.unsplash.com/photo-1621905251189-08b45d6a269e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1169&q=80" alt="Pest Control Technician" class="rounded-lg shadow-xl w-full h-auto object-cover" />
        <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-lg shadow-lg hidden lg:block">
          <div class="flex items-center space-x-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-blue-600">
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
              <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
            <span class="text-gray-900 font-semibold">100% Satisfaction Guaranteed</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Values Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Core Values</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        These principles guide everything we do at Patriot Pest Control.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Excellence
        </h3>
        <p class="text-gray-600 text-center">
          We strive for excellence in every aspect of our service, from customer interactions to pest management techniques.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Integrity
        </h3>
        <p class="text-gray-600 text-center">
          We conduct our business with honesty, transparency, and ethical practices, building trust with our customers.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Sustainability
        </h3>
        <p class="text-gray-600 text-center">
          We are committed to environmentally responsible pest control methods that minimize impact on the ecosystem.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Our Team Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Our experienced professionals are dedicated to providing you with the best pest control service.
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=687&q=80" alt="John Smith" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover" />
        <h3 class="text-xl font-semibold text-gray-900 mb-1 text-center">
          John Smith
        </h3>
        <p class="text-blue-600 mb-3 text-center">Founder & CEO</p>
        <p class="text-gray-600 text-center">
          With over 20 years of experience in pest control, John founded Patriot Pest Control with a vision to provide effective and eco-friendly pest management solutions.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=688&q=80" alt="Sarah Johnson" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover" />
        <h3 class="text-xl font-semibold text-gray-900 mb-1 text-center">
          Sarah Johnson
        </h3>
        <p class="text-blue-600 mb-3 text-center">Operations Manager</p>
        <p class="text-gray-600 text-center">
          Sarah ensures that our day-to-day operations run smoothly and efficiently, coordinating our team of technicians to provide prompt and effective service.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <img src="https://images.unsplash.com/photo-1600486913747-55e5470d6f40?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1170&q=80" alt="Michael Brown" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover" />
        <h3 class="text-xl font-semibold text-gray-900 mb-1 text-center">
          Michael Brown
        </h3>
        <p class="text-blue-600 mb-3 text-center">Lead Technician</p>
        <p class="text-gray-600 text-center">
          With specialized training in advanced pest control methods, Michael leads our team of technicians and ensures the highest quality of service for our customers.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Certifications Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Certifications</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        We maintain the highest industry standards through continuous education and certification.
      </p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="bg-white p-4 rounded-lg shadow-md flex flex-col items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mb-3">
          <circle cx="12" cy="8" r="7"></circle>
          <polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 mb-1 text-center">
          NPMA Certified
        </h3>
        <p class="text-gray-600 text-center text-sm">
          National Pest Management Association
        </p>
      </div>
      <div class="bg-white p-4 rounded-lg shadow-md flex flex-col items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mb-3">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 mb-1 text-center">
          EPA Approved
        </h3>
        <p class="text-gray-600 text-center text-sm">
          Environmental Protection Agency
        </p>
      </div>
      <div class="bg-white p-4 rounded-lg shadow-md flex flex-col items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mb-3">
          <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
          <polyline points="22 4 12 14.01 9 11.01"></polyline>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 mb-1 text-center">
          QualityPro
        </h3>
        <p class="text-gray-600 text-center text-sm">
          Industry Standard of Excellence
        </p>
      </div>
      <div class="bg-white p-4 rounded-lg shadow-md flex flex-col items-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mb-3">
          <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-900 mb-1 text-center">
          BBB A+ Rating
        </h3>
        <p class="text-gray-600 text-center text-sm">
          Better Business Bureau
        </p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold mb-4">Ready to Experience the Patriot Difference?</h2>
    <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
      Contact us today for a free consultation and let our experts provide you with the best pest control solutions.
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
