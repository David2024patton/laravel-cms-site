@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-blue-600 text-white py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center">
      <h1 class="text-4xl md:text-5xl font-bold mb-6">Frequently Asked Questions</h1>
      <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
        Find answers to common questions about our pest control services.
      </p>
    </div>
  </div>
</section>

<!-- FAQs Section -->
<section class="py-16">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-4">Common Questions</h2>
      <p class="text-xl text-gray-600 max-w-3xl mx-auto">
        Here are answers to the most frequently asked questions about our pest control services.
      </p>
    </div>

    <div class="space-y-6">
      <!-- FAQ Item 1 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          How often should I schedule pest control treatments?
        </h3>
        <p class="text-gray-600">
          For optimal protection, we recommend quarterly treatments (every 3 months). However, the frequency may vary based on your location, the severity of pest issues, and the specific pests in your area. Our technicians will assess your property and recommend a customized schedule that works best for your situation.
        </p>
      </div>

      <!-- FAQ Item 2 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          Are your pest control treatments safe for children and pets?
        </h3>
        <p class="text-gray-600">
          Yes, the safety of your family and pets is our top priority. We use EPA-approved products and follow strict safety protocols. Our technicians are trained to apply treatments in a way that minimizes exposure while maximizing effectiveness. We'll provide specific safety instructions based on the treatment used, including any temporary evacuation requirements.
        </p>
      </div>

      <!-- FAQ Item 3 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          What types of pests do you treat?
        </h3>
        <p class="text-gray-600">
          We provide comprehensive pest control services for a wide range of pests including ants, termites, bed bugs, rodents (mice and rats), mosquitoes, spiders, wasps, hornets, cockroaches, fleas, ticks, and many other common household and commercial pests. If you're dealing with a specific pest not listed, please contact us to discuss treatment options.
        </p>
      </div>

      <!-- FAQ Item 4 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          How long does a typical pest control treatment take?
        </h3>
        <p class="text-gray-600">
          The duration of treatment depends on the size of your property and the type of service being performed. A typical residential treatment usually takes 30-60 minutes, while larger properties or commercial spaces may require 1-3 hours. Our technician will provide an estimated timeframe when scheduling your appointment.
        </p>
      </div>

      <!-- FAQ Item 5 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          Do I need to be home during the treatment?
        </h3>
        <p class="text-gray-600">
          While it's not always necessary for you to be home, we recommend being present during the initial treatment so our technician can explain the process, answer questions, and provide important safety and maintenance information. For routine follow-up treatments, many customers provide access instructions, allowing us to service the property while they're away.
        </p>
      </div>

      <!-- FAQ Item 6 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          What should I do to prepare for a pest control treatment?
        </h3>
        <p class="text-gray-600">
          Preparation requirements vary by treatment type, but generally include: removing or covering food items, clearing access to treatment areas, securing pets in a safe location, and removing personal items from areas to be treated. Our technician will provide specific preparation instructions when scheduling your appointment.
        </p>
      </div>

      <!-- FAQ Item 7 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          How quickly will I see results after treatment?
        </h3>
        <p class="text-gray-600">
          Results vary depending on the type of pest and treatment method used. Some pests may be eliminated within hours, while others may take several days to weeks for complete control. For example, ant colonies may take 1-2 weeks to be fully eliminated, while spider treatments often show immediate results. Our technician will explain what to expect for your specific situation.
        </p>
      </div>

      <!-- FAQ Item 8 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          Do you offer guarantees on your services?
        </h3>
        <p class="text-gray-600">
          Yes, we stand behind our work with a satisfaction guarantee. If pests return between scheduled treatments, we'll come back at no additional charge to re-treat the affected areas. Our guarantee terms vary by service type and will be clearly explained in your service agreement.
        </p>
      </div>

      <!-- FAQ Item 9 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          What areas do you service?
        </h3>
        <p class="text-gray-600">
          We provide pest control services throughout the Spokane metropolitan area, including Spokane Valley, Liberty Lake, Cheney, and surrounding communities in Eastern Washington. We also serve parts of Northern Idaho, including Coeur d'Alene, Post Falls, and Hayden. Contact us to confirm service availability in your specific location.
        </p>
      </div>

      <!-- FAQ Item 10 -->
      <div class="bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-lg font-semibold text-gray-900 mb-3">
          How much do your pest control services cost?
        </h3>
        <p class="text-gray-600">
          Our pricing varies based on property size, type of service, and frequency of treatments. We offer competitive rates with no hidden fees. Contact us for a free inspection and customized quote based on your specific needs. We also offer various service plans to fit different budgets and requirements.
        </p>
      </div>
    </div>

    <!-- Still Have Questions Section -->
    <div class="mt-16 text-center bg-gray-50 p-8 rounded-lg">
      <h3 class="text-2xl font-bold text-gray-900 mb-4">Still Have Questions?</h3>
      <p class="text-gray-600 mb-6">
        Can't find the answer you're looking for? Our friendly team is here to help.
      </p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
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
  </div>
</section>
@endsection
