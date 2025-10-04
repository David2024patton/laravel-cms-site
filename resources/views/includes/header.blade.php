<nav class="bg-slate-50/80 backdrop-blur-lg sticky top-0 z-50 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 lg:flex-col lg:items-center lg:h-auto lg:py-4">
            <div class="flex justify-between items-center w-full lg:justify-center">
                <a href="/" class="flex items-center space-x-3 group flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-8 w-8 text-blue-600 group-hover:animate-pulse lg:h-10 lg:w-10">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span class="lg:inline text-xl font-extrabold text-slate-900 tracking-tight lg:text-2xl">
                        {{ config('app.name', 'Patriot Pest Control') }}
                    </span>
                </a>

                <div class="lg:hidden flex items-center gap-2">
                    <a href="tel:{{ config('app.phone_link', '509-471-5767') }}" class="inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-xl shadow-green-500/60 hover:shadow-green-500/80 transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                    </a>

                    <!-- Account Button for mobile -->
                    <a href="{{ route('customer.auth') }}" class="inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-xl shadow-red-500/60 hover:shadow-red-500/80 transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="10" r="3"></circle><path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"></path>
                        </svg>
                    </a>

                    <button id="mobile-menu-button" class="text-slate-700 hover:text-blue-600 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6">
                            <line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="hidden lg:flex items-center space-x-4 mt-4">
                @guest
                @if(isset($loginItem))
                <a href="{{ $loginItem->url }}" title="{{ $loginItem->label }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-xl shadow-red-500/60 hover:shadow-red-500/80 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-2">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line>
                    </svg>
                    <span class="font-bold text-sm whitespace-nowrap">{{ $loginItem->label }}</span>
                </a>
                @endif
                @endguest
                <div class="flex items-center space-x-1 bg-slate-200/50 p-1 rounded-full">
                    @php
                        use Illuminate\Support\Str;
                        $rawItems = \App\Models\NavigationMenu::active()->topLevel()->orderBy('order')->get();
                        // Exclude CTA items (phone and login) from the centered nav
                        $menuItems = $rawItems->filter(fn($i) => !Str::startsWith($i->url, 'tel:') && $i->url !== '/customer-auth');
                        $ctaPhoneItem = $rawItems->first(fn($i) => Str::startsWith($i->url, 'tel:'));
                        $loginItem = $rawItems->first(fn($i) => $i->url === '/customer-auth');
                        if ($ctaPhoneItem) {
                            $phoneDisplay = $ctaPhoneItem->label;
                            $phoneLink = $ctaPhoneItem->url;
                        }
                    @endphp
                    @foreach ($menuItems as $item)
                    <a href="{{ $item->url }}" title="Go to {{ $item->label }}" class="relative px-3 py-2 text-sm font-semibold transition-colors duration-300 rounded-full whitespace-nowrap text-slate-600 hover:text-slate-900">
                        {{ $item->label }}
                    </a>
                    @endforeach
                    
                    @auth
                    <a href="{{ route('customer.dashboard') }}" class="relative px-3 py-2 text-sm font-semibold transition-colors duration-300 rounded-full whitespace-nowrap {{ request()->routeIs('customer.dashboard') ? 'text-blue-700 bg-white shadow-md' : 'text-slate-600 hover:text-slate-900' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('logout') }}" class="relative px-3 py-2 text-sm font-semibold transition-colors duration-300 rounded-full whitespace-nowrap text-slate-600 hover:text-slate-900">
                        Sign Out
                    </a>
                    @endauth
                </div>

                @if(isset($ctaPhoneItem))
                <a href="{{ $phoneLink }}" title="Call us" class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-xl shadow-green-500/60 hover:shadow-green-500/80 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 mr-2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <span class="font-bold text-sm whitespace-nowrap">{{ $phoneDisplay }}</span>
                </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Mobile menu, show/hide based on menu state -->
    <div id="mobile-menu" class="lg:hidden hidden absolute top-full left-0 w-full bg-slate-50/95 backdrop-blur-lg shadow-lg max-h-[calc(100vh-5rem)] overflow-y-auto">
        <div class="flex flex-col space-y-2 p-4">
            @foreach ($menuItems as $item)
            <a href="{{ $item->url }}" title="Go to {{ $item->label }}" class="px-4 py-3 text-base font-medium rounded-lg transition-colors duration-200 text-slate-700 hover:bg-slate-200">
                {{ $item->label }}
            </a>
            @endforeach
            
            @auth
            <a href="{{ route('customer.dashboard') }}" class="px-4 py-3 text-base font-medium rounded-lg transition-colors duration-200 {{ request()->routeIs('customer.dashboard') ? 'text-white bg-blue-600' : 'text-slate-700 hover:bg-slate-200' }}">
                Dashboard
            </a>
            <a href="{{ route('logout') }}" class="px-4 py-3 text-base font-medium rounded-lg transition-colors duration-200 text-slate-700 hover:bg-slate-200">
                Sign Out
            </a>
            @endauth
            
            @guest
            <a href="{{ route('customer.auth') }}" class="w-full inline-flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-xl shadow-red-500/60 hover:shadow-red-500/80 mt-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 mr-2">
                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line>
                </svg>
                <span class="font-bold">Login / Register</span>
            </a>
            @endguest
            
            <div class="border-t border-slate-200 mt-4 pt-4">
                @if(isset($ctaPhoneItem))
                <a href="{{ $phoneLink }}" title="Call us" class="w-full inline-flex items-center justify-center px-4 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-xl shadow-green-500/60 hover:shadow-green-500/80 mt-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5 mr-2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <span class="font-bold">{{ $phoneDisplay }}</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</nav>
