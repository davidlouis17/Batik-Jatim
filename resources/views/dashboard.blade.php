<x-app-layout>
    <x-navbar />
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>
        <div class="bg-white shadow rounded p-6">
            Selamat datang, {{ Auth::user()->name }}!
            <br>
            Ini adalah dashboard Batik Jatim.
        </div>
    </div>
    <x-footer />
</x-app-layout>
