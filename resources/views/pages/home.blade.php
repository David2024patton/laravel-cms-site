@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <div>
        <h1 class="text-4xl md:text-6xl font-bold mb-6">Your Trusted Partner in Pest Control</h1>
        <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
          Effective, eco-friendly, and reliable pest management solutions for a healthier home and business.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <a href="tel:{{ config('app.phone_link', '509-471-5767') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-xl shadow-green-500/60 hover:shadow-green-500/80 transition-all duration-300 transform hover:-translate-y-0.5">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 mr-2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            <span class="font-bold">Call Us Today</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <div>
        <h2 class="text-3xl font-bold text-gray-900 mb-6">
          About Professional Pest Control
        </h2>
        <h3 class="text-xl text-blue-600 mb-4">Your Local Experts in Pest Management</h3>
        <p class="text-gray-600 mb-6 max-w-3xl mx-auto">
          PPC is dedicated to providing top-tier pest control services. With years of experience, our certified technicians use the latest methods to ensure your property is pest-free and safe.
        </p>
        <div class="flex flex-wrap justify-center gap-x-6 gap-y-4 mb-6 max-w-4xl mx-auto">
          <div class="flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-blue-600"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
            <span class="text-sm font-medium text-gray-700">Certified Experts</span>
          </div>
          <div class="flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-blue-600"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            <span class="text-sm font-medium text-gray-700">Professional Team</span>
          </div>
          <div class="flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-blue-600"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span class="text-sm font-medium text-gray-700">Cost-Effective Solutions</span>
          </div>
          <div class="flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-blue-600"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <span class="text-sm font-medium text-gray-700">Save Time & Money</span>
          </div>
          <div class="flex items-center space-x-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-blue-600"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            <span class="text-sm font-medium text-gray-700">Premium Support</span>
          </div>
        </div>
        <a href="{{ route('about') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
          Explore About Us
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Proactive Control Section -->
<section class="py-16 bg-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <div>
        <h2 class="text-3xl font-bold mb-6">Proactive Pest Control for Lasting Peace of Mind</h2>
        <p class="text-blue-100 mb-6 max-w-3xl mx-auto">
          Don't wait for pests to become a problem. Our proactive approach identifies and addresses potential infestations before they escalate, saving you time, money, and stress.
        </p>
        <p class="text-blue-100 mb-8 max-w-3xl mx-auto">
          With regular inspections and preventative treatments, we create a protective barrier around your property, ensuring long-term pest freedom. Enjoy a healthier, safer environment year-round.
        </p>
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-blue-600 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
          Contact Us Immediately
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">
        Why Choose Professional Pest Control?
      </h2>
      <p class="text-xl text-gray-600">Experience the difference with our dedicated team and superior service.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="text-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mx-auto mb-4"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Unmatched Expertise
        </h3>
        <p class="text-gray-600">Our team consists of highly trained and certified pest control specialists with extensive knowledge of local pest behaviors and effective treatment strategies.</p>
      </div>
      <div class="text-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mx-auto mb-4"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Comprehensive Services
        </h3>
        <p class="text-gray-600">From common household pests to complex commercial infestations, we offer a full spectrum of services, including inspection, treatment, and preventative measures.</p>
      </div>
      <div class="text-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-12 w-12 text-blue-600 mx-auto mb-4"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
        <h3 class="text-xl font-semibold text-gray-900 mb-3">
          Guaranteed Customer Satisfaction
        </h3>
        <p class="text-gray-600">Your peace of mind is our priority. We stand behind our work with a satisfaction guarantee, ensuring effective results and exceptional service every time.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gray-900 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <div>
      <h2 class="text-3xl font-bold mb-4">Ready for a Pest-Free Environment?</h2>
      <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
        Contact us today for a free consultation and let our experts provide you with the best pest control solutions.
      </p>
      <p class="text-4xl font-bold text-white mb-8">
        <a href="tel:{{ config('app.phone_link', '+15094715767') }}">{{ config('app.phone', '+1 (509) 471-5767') }}</a>
      </p>
    </div>
  </div>
</section>
@endsection





