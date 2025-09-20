<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Batik Jatim - Warisan Budaya Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'batik-gold': '#D4AF37',
                        'batik-red': '#B22222',
                        'batik-blue': '#1E3A8A',
                        'batik-green': '#059669',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-batik-red">Batik Jatim</h1>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="#home" class="text-gray-900 hover:text-batik-red px-3 py-2 rounded-md text-sm font-medium">Beranda</a>
                        <a href="/batik" class="text-gray-700 hover:text-batik-red px-3 py-2 rounded-md text-sm font-medium">Produk</a>
                        <a href="#about" class="text-gray-700 hover:text-batik-red px-3 py-2 rounded-md text-sm font-medium">Tentang</a>
                        <a href="#contact" class="text-gray-700 hover:text-batik-red px-3 py-2 rounded-md text-sm font-medium">Kontak</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative bg-gradient-to-r from-batik-red to-batik-gold text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Warisan Budaya <span class="text-batik-gold">Batik Jatim</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                    Temukan keindahan dan filosofi mendalam dari batik-batik asli Jawa Timur yang telah diwariskan turun-temurun
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/batik" class="bg-white text-batik-red px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                        Jelajahi Produk
                    </a>
                    <a href="#about" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-batik-red transition duration-300">
                        Pelajari Sejarah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Mengapa Memilih Batik Jatim?</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Setiap motif batik memiliki makna filosofis yang mendalam dan dibuat dengan teknik tradisional yang telah diwariskan selama berabad-abad
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-batik-red text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Autentik & Tradisional</h3>
                    <p class="text-gray-600">Batik asli dengan teknik tradisional yang telah diwariskan turun-temurun</p>
                </div>
                <div class="text-center">
                    <div class="bg-batik-gold text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Filosofi Mendalam</h3>
                    <p class="text-gray-600">Setiap motif memiliki makna filosofis yang mencerminkan nilai-nilai budaya</p>
                </div>
                <div class="text-center">
                    <div class="bg-batik-blue text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Kualitas Premium</h3>
                    <p class="text-gray-600">Bahan berkualitas tinggi dengan proses pembuatan yang teliti</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Koleksi Batik Jatim</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Jelajahi berbagai motif batik dari berbagai daerah di Jawa Timur
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Sample Product Cards -->
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="h-64 bg-gradient-to-br from-batik-red to-batik-gold flex items-center justify-center">
                        <div class="text-white text-center">
                            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" />
                                </svg>
                            </div>
                            <p class="text-sm">Gambar Batik</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Batik Madura</h3>
                        <p class="text-gray-600 mb-4">Motif tegas dengan warna kontras yang khas dari Pulau Madura</p>
                        <div class="flex justify-between items-center">
                            <span class="text-batik-red font-semibold">Mulai dari Rp 150.000</span>
                            <button class="bg-batik-red text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="h-64 bg-gradient-to-br from-batik-blue to-batik-green flex items-center justify-center">
                        <div class="text-white text-center">
                            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" />
                                </svg>
                            </div>
                            <p class="text-sm">Gambar Batik</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Batik Banyuwangi</h3>
                        <p class="text-gray-600 mb-4">Motif Gajah Oling yang melambangkan kebesaran dan keuletan</p>
                        <div class="flex justify-between items-center">
                            <span class="text-batik-red font-semibold">Mulai dari Rp 200.000</span>
                            <button class="bg-batik-red text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                    <div class="h-64 bg-gradient-to-br from-batik-green to-batik-gold flex items-center justify-center">
                        <div class="text-white text-center">
                            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full mx-auto mb-4 flex items-center justify-center">
                                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" />
                                </svg>
                            </div>
                            <p class="text-sm">Gambar Batik</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2">Batik Sidoarjo</h3>
                        <p class="text-gray-600 mb-4">Motif udang dan bandeng yang khas dari daerah pesisir</p>
                        <div class="flex justify-between items-center">
                            <span class="text-batik-red font-semibold">Mulai dari Rp 180.000</span>
                            <button class="bg-batik-red text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300">
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Tentang Batik Jatim</h2>
                    <p class="text-lg text-gray-600 mb-6">
                        Batik Jawa Timur memiliki karakteristik yang unik dengan motif-motif yang mencerminkan kekayaan budaya dan filosofi hidup masyarakat setempat. Setiap daerah memiliki ciri khas tersendiri yang membedakannya dari daerah lain.
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        Dari Madura dengan motif tegas dan warna kontras, hingga Banyuwangi dengan motif Gajah Oling yang penuh makna, setiap batik menceritakan kisah dan nilai-nilai yang diwariskan turun-temurun.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button class="bg-batik-red text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition duration-300">
                            Pelajari Lebih Lanjut
                        </button>
                        <button class="border-2 border-batik-red text-batik-red px-6 py-3 rounded-lg font-semibold hover:bg-batik-red hover:text-white transition duration-300">
                            Lihat Galeri
                        </button>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-batik-red to-batik-gold rounded-lg p-8 text-white">
                    <h3 class="text-2xl font-bold mb-4">Filosofi Batik</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-white rounded-full mt-2 mr-3"></div>
                            <p>Setiap motif memiliki makna filosofis yang mendalam</p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-white rounded-full mt-2 mr-3"></div>
                            <p>Mencerminkan nilai-nilai budaya dan tradisi masyarakat</p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-white rounded-full mt-2 mr-3"></div>
                            <p>Dibuat dengan teknik tradisional yang telah diwariskan</p>
                        </div>
                        <div class="flex items-start">
                            <div class="w-2 h-2 bg-white rounded-full mt-2 mr-3"></div>
                            <p>Menjadi warisan budaya yang harus dilestarikan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Hubungi Kami</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Tertarik dengan koleksi batik kami? Jangan ragu untuk menghubungi kami
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-batik-red text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Telepon</h3>
                    <p class="text-gray-600">+62 123 456 7890</p>
                </div>
                <div class="text-center">
                    <div class="bg-batik-gold text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Email</h3>
                    <p class="text-gray-600">info@batikjatim.com</p>
                </div>
                <div class="text-center">
                    <div class="bg-batik-blue text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Alamat</h3>
                    <p class="text-gray-600">Surabaya, Jawa Timur</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Batik Jatim</h3>
                    <p class="text-gray-400">
                        Melestarikan warisan budaya batik Jawa Timur dengan kualitas terbaik dan filosofi yang mendalam.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Produk</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition duration-300">Batik Madura</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Batik Banyuwangi</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Batik Sidoarjo</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Batik Tuban</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Informasi</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition duration-300">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Sejarah Batik</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">Cara Pembelian</a></li>
                        <li><a href="#" class="hover:text-white transition duration-300">FAQ</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.174-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.402.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.357-.629-2.746-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24.009 12.017 24.009c6.624 0 11.99-5.367 11.99-11.988C24.007 5.367 18.641.001.012.001z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Batik Jatim. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
