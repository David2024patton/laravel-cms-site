@extends('layouts.app')

@section('title', 'Customer Login - Patriot Pest Control')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">
        @if(request('action') === 'register')
          Create an Account
        @else
          Customer Login
        @endif
      </h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        @if(request('action') === 'register')
          Join us to manage your pest control services and receive exclusive offers.
        @else
          Access your account to manage your pest control services.
        @endif
      </p>
    </div>
  </div>
</section>

<!-- Authentication Form Section -->
<section class="py-16">
  <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
    @if (session('auth_error'))
      <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-red-500">
              <circle cx="12" cy="12" r="10"></circle>
              <line x1="12" y1="8" x2="12" y2="12"></line>
              <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
          </div>
          <div class="ml-3">
            <p class="text-sm text-red-700">
              {{ session('auth_error') }}
            </p>
          </div>
        </div>
      </div>
    @endif
    
    <div class="bg-white p-8 rounded-lg shadow-lg">
      <div class="flex border-b border-gray-200 mb-6">
        <a href="{{ url('/customer-auth?action=login') }}" class="{{ request('action') !== 'register' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }} flex-1 py-2 text-center font-medium">
          Login
        </a>
        <a href="{{ url('/customer-auth?action=register') }}" class="{{ request('action') === 'register' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }} flex-1 py-2 text-center font-medium">
          Register
        </a>
      </div>
      
      @if(request('action') !== 'register')
        <!-- Login Form -->
        <form action="{{ url('/customer-auth') }}" method="POST">
          @csrf
          <input type="hidden" name="login" value="1">
          <div class="space-y-6">
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
              <div class="mt-1">
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div>
              <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
              <div class="mt-1">
                <input type="password" name="password" id="password" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <input id="remember_me" name="remember_me" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                  Remember me
                </label>
              </div>
              <div class="text-sm">
                <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                  Forgot your password?
                </a>
              </div>
            </div>
            <div>
              <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Sign In
              </button>
            </div>
          </div>
        </form>
      @else
        <!-- Registration Form -->
        <form action="{{ url('/customer-auth?action=register') }}" method="POST">
          @csrf
          <input type="hidden" name="register" value="1">
          <div class="space-y-6">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
              <div class="mt-1">
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div>
              <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
              <div class="mt-1">
                <input type="email" name="email" id="email" value="{{ old('email') }}" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div>
              <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
              <div class="mt-1">
                <input type="password" name="password" id="password" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div>
              <label for="confirm_password" class="block text-sm font-medium text-gray-700">Confirm Password</label>
              <div class="mt-1">
                <input type="password" name="confirm_password" id="confirm_password" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
              </div>
            </div>
            <div class="flex items-center">
              <input id="terms" name="terms" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" required>
              <label for="terms" class="ml-2 block text-sm text-gray-700">
                I agree to the <a href="{{ url('/terms-of-use') }}" class="text-blue-600 hover:text-blue-500">Terms of Service</a> and <a href="{{ url('/privacy-policy') }}" class="text-blue-600 hover:text-blue-500">Privacy Policy</a>
              </label>
            </div>
            <div>
              <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Create Account
              </button>
            </div>
          </div>
        </form>
      @endif
    </div>
  </div>
</section>

<!-- Benefits Section -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Benefits of Creating an Account</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Enjoy these exclusive features when you register with Patriot Pest Control.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Manage Your Services
        </h3>
        <p class="text-gray-600 text-center">
          View your service history, upcoming appointments, and manage your pest control plan all in one place.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Exclusive Offers
        </h3>
        <p class="text-gray-600 text-center">
          Receive special promotions, discounts, and seasonal offers available only to registered customers.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-600 text-white mx-auto mb-4">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-3 text-center">
          Easy Communication
        </h3>
        <p class="text-gray-600 text-center">
          Quickly request services, ask questions, or provide feedback through your personalized dashboard.
        </p>
      </div>
    </div>
  </div>
</section>
@endsection
