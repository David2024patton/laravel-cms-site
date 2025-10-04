@extends('layouts.app')

@section('title', 'Referral Program - Patriot Pest Control')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">Refer a Friend & Save</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        Share the benefits of professional pest control with friends and family, and you both save!
      </p>
    </div>
  </div>
</section>

<!-- Referral Program Section -->
<section class="py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">How Our Referral Program Works</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        It's simple! Refer someone you know, and you both receive exclusive benefits.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
      <!-- Step 1 -->
      <div class="text-center">
        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white mx-auto mb-6">
          <span class="text-2xl font-bold">1</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          Refer Your Friends
        </h3>
        <p class="text-gray-600">
          Tell your friends, family, or neighbors about our excellent pest control services. Use our referral form or just mention your name when they call.
        </p>
      </div>

      <!-- Step 2 -->
      <div class="text-center">
        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white mx-auto mb-6">
          <span class="text-2xl font-bold">2</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          They Schedule Service
        </h3>
        <p class="text-gray-600">
          Your referral contacts us and schedules their first pest control service. We'll take great care of them just like we do for you.
        </p>
      </div>

      <!-- Step 3 -->
      <div class="text-center">
        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-blue-600 text-white mx-auto mb-6">
          <span class="text-2xl font-bold">3</span>
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-4">
          You Both Save!
        </h3>
        <p class="text-gray-600">
          After their service is completed, you'll receive a credit on your next service, and they'll get a discount on their first treatment.
        </p>
      </div>
    </div>

    <!-- Benefits Section -->
    <div class="bg-gray-50 rounded-lg p-8 mb-16">
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Referral Rewards</h3>
        <p class="text-lg text-gray-600">
          Everyone wins with our referral program!
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Your Reward -->
        <div class="bg-white p-6 rounded-lg shadow-md text-center">
          <div class="text-4xl font-bold text-green-600 mb-4">$25</div>
          <h4 class="text-xl font-semibold text-gray-900 mb-3">Your Reward</h4>
          <p class="text-gray-600">
            Receive a $25 credit applied to your next pest control service for each successful referral.
          </p>
        </div>

        <!-- Their Reward -->
        <div class="bg-white p-6 rounded-lg shadow-md text-center">
          <div class="text-4xl font-bold text-blue-600 mb-4">15%</div>
          <h4 class="text-xl font-semibold text-gray-900 mb-3">Their Reward</h4>
          <p class="text-gray-600">
            Your referral receives 15% off their first pest control service when they mention your name.
          </p>
        </div>
      </div>
    </div>

    <!-- Referral Form Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
      <!-- Referral Form -->
      <div class="bg-white p-8 rounded-lg shadow-lg">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Submit a Referral</h3>
        <form action="{{ url('/referral') }}" method="POST">
          @csrf
          <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="your_name" class="block text-sm font-medium text-gray-700">Your Name</label>
                <div class="mt-1">
                  <input type="text" name="your_name" id="your_name" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                </div>
              </div>
              <div>
                <label for="your_email" class="block text-sm font-medium text-gray-700">Your Email</label>
                <div class="mt-1">
                  <input type="email" name="your_email" id="your_email" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                </div>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label for="friend_name" class="block text-sm font-medium text-gray-700">Friend's Name</label>
                <div class="mt-1">
                  <input type="text" name="friend_name" id="friend_name" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                </div>
              </div>
              <div>
                <label for="friend_email" class="block text-sm font-medium text-gray-700">Friend's Email</label>
                <div class="mt-1">
                  <input type="email" name="friend_email" id="friend_email" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" required>
                </div>
              </div>
            </div>

            <div>
              <label for="friend_phone" class="block text-sm font-medium text-gray-700">Friend's Phone Number</label>
              <div class="mt-1">
                <input type="tel" name="friend_phone" id="friend_phone" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md">
              </div>
            </div>

            <div>
              <label for="message" class="block text-sm font-medium text-gray-700">Additional Message (Optional)</label>
              <div class="mt-1">
                <textarea name="message" id="message" rows="3" class="py-3 px-4 block w-full shadow-sm focus:ring-blue-500 focus:border-blue-500 border-gray-300 rounded-md" placeholder="Tell us why you think they'd benefit from our services..."></textarea>
              </div>
            </div>

            <div>
              <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-3 border border-transparent rounded-md shadow-sm text-base font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Submit Referral
              </button>
            </div>
          </div>
        </form>
      </div>

      <!-- Program Details -->
      <div>
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Program Details</h3>
        
        <div class="space-y-6">
          <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-lg font-semibold text-gray-900 mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 inline mr-2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              No Limit on Referrals
            </h4>
            <p class="text-gray-600">
              Refer as many friends as you like! Each successful referral earns you another $25 credit.
            </p>
          </div>

          <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-lg font-semibold text-gray-900 mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 inline mr-2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              Credits Never Expire
            </h4>
            <p class="text-gray-600">
              Your referral credits will be applied to future services and never expire as long as you remain an active customer.
            </p>
          </div>

          <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-lg font-semibold text-gray-900 mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 inline mr-2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              Easy Tracking
            </h4>
            <p class="text-gray-600">
              We'll keep track of your referrals and notify you when credits are earned and applied to your account.
            </p>
          </div>

          <div class="bg-white p-6 rounded-lg shadow-md">
            <h4 class="text-lg font-semibold text-gray-900 mb-3">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 text-green-500 inline mr-2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
              Quick Processing
            </h4>
            <p class="text-gray-600">
              Credits are typically applied within 1-2 business days after your referral's first service is completed.
            </p>
          </div>
        </div>

        <div class="mt-8 p-4 bg-blue-50 border-l-4 border-blue-600 rounded-lg">
          <p class="text-blue-700 text-sm">
            <strong>Terms & Conditions:</strong> Referral must be a new customer who hasn't used our services in the past 12 months. Credits apply to future services only and cannot be redeemed for cash. Both parties must complete their service for rewards to be processed.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600 text-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <h2 class="text-3xl font-bold mb-4">Questions About Our Referral Program?</h2>
    <p class="text-xl text-blue-100 mb-8 max-w-3xl mx-auto">
      Contact us today and we'll be happy to explain how you can start earning rewards!
    </p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
      <a href="{{ url('/contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-blue-600 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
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
