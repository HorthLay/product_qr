<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center py-4">

        <!-- Logo + Title -->
        <div class="flex items-center space-x-3">
            <div
                class="bg-gradient-to-br from-blue-500 to-blue-700 w-10 h-10 sm:w-12 sm:h-12 rounded-xl flex items-center justify-center shadow-md text-white font-bold text-xl">
                <img src="{{ asset('homes/image/logo.png') }}" alt="logo" class="w-7 h-7 sm:w-8 sm:h-8">
            </div>
            <div class="flex flex-col">
                <h1 class="text-lg sm:text-2xl font-bold text-gray-800 leading-tight">
                    មន្ទីរអធិការកិច្ចខេត្តព្រះសីហនុ
                </h1>
                <p class="text-xs sm:text-sm text-gray-500">ប្រព័ន្ធគ្រប់គ្រងទំនិញ</p>
            </div>
        </div>

        <!-- Desktop Auth User / Logout -->
        <div class="hidden sm:flex items-center space-x-4">
            @auth
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ Auth::user()->user_type }}</p>
                </div>
                <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-gray-300">
                    <img src="{{ filter_var(auth()->user()->profile_image, FILTER_VALIDATE_URL)
                        ? auth()->user()->profile_image
                        : asset(auth()->user()->profile_image ?? 'homes/images/icons/gray.png') }}"
                        alt="User Image" class="w-full h-full object-cover">
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center space-x-1 bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium shadow-md transition duration-200">
                        <span>ចាក់ចេញ</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition duration-200">
                    Login
                </a>
            @endauth
        </div>

        <!-- Mobile Hamburger -->
        <div class="sm:hidden">
            <button id="mobileMenuButton"
                class="p-2 rounded-md text-gray-600 hover:text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="sm:hidden hidden border-t border-gray-200 bg-white">
        <div class="px-4 py-3 space-y-3">
            @auth
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-gray-300">
                        <img src="{{ filter_var(auth()->user()->profile_image, FILTER_VALIDATE_URL)
                            ? auth()->user()->profile_image
                            : asset(auth()->user()->profile_image ?? 'homes/images/icons/gray.png') }}"
                            alt="User Image" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->user_type }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg font-medium shadow-md transition duration-200">
                        ចាក់ចេញ
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition duration-200">
                    Login
                </a>
            @endauth
        </div>
    </div>
</header>

<!-- Toggle Mobile Menu Script -->
<script>
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
