<nav class="bg-white border-b border-gray-200 px-4 py-2 flex justify-between items-center">
    <div class="flex items-center space-x-2">
        <img src="/logo.png" alt="Logo" class="h-8 w-8 rounded">
        <span class="font-bold text-lg">Batik Jatim</span>
    </div>
    <div class="space-x-4">
        <a href="/" class="text-gray-700 hover:text-blue-600">Beranda</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Tentang</a>
        <a href="#" class="text-gray-700 hover:text-blue-600">Produk</a>
        @guest
            <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Login</a>
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold">Register</a>
        @else
            <a href="{{ route('dashboard') }}" class="text-blue-600 font-semibold">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-red-500 font-semibold ml-2">Logout</button>
            </form>
        @endguest
    </div>
</nav>
