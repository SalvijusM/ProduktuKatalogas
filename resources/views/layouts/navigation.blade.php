<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('products.index') }}" class="font-bold text-lg">
                    Produktų katalogas
                </a>
                <div class="ml-8 flex space-x-4">
                   @auth
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2">
                        Produktai
                    </a>
                    @endauth
                    @auth
                    <a href="{{ route('categories.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2">
                        Kategorijos
                    </a>
                    @endauth
                </div>
            </div>

            <div class="flex items-center">
                @auth
                    <span class="text-gray-700 mr-4">{{ Auth::user()->name }} |</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-700 hover:text-gray-900 ml-3">
                            Atsijungti
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2">
                        Prisijungti
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
