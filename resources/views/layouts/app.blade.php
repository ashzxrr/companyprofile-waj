<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Walet Abdillah Jabli</title>

    <!-- TailwindCSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <!-- Navbar -->
    <header class="bg-gray-50 text-black shadow sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
    <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10"> 
            <span class="text-xl font-bold text-yellow-400">Walet Abdillah Jabli</span>
        </a>


            <!-- Desktop Menu -->
                <nav class="hidden md:flex space-x-6 items-center text-sm font-medium">
                    <a href="{{ route('home') }}" class="hover:text-yellow-400">Home</a>
                    <a href="{{ route('tentang') }}" class="hover:text-yellow-400">Tentang</a>
                    <a href="{{ route('produk') }}" class="hover:text-yellow-400">Produk</a>
                    <a href="{{ route('lowongan') }}" class="hover:text-yellow-400">Lowongan</a>
                    <a href="{{ route('kontak') }}" class="hover:text-yellow-400">Kontak</a>
                </nav>
                <div class="relative inline-block text-left">
  <!--<button id="langButton" type="button" class="inline-flex justify-center w-full rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">
    {{ strtoupper(app()->getLocale()) }}
    <svg class="-mr-1 ml-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
      <path d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.23 8.29a.75.75 0 01.02-1.08z" />
    </svg>
  </button>

  <div class="origin-top-right absolute right-0 mt-2 w-36 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden" id="langMenu">
    <div class="py-1">
      <a href="{{ route('locale', ['locale' => 'id'])}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">🇮🇩 Bahasa</a>
      <a href="{{ route('locale', ['locale' => 'en'])}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">🇬🇧 English</a>
      <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">🇨🇳 中文</a>
    </div>
  </div>-->

</div>

<script>
  const langButton = document.getElementById('langButton');
  const langMenu = document.getElementById('langMenu');

  langButton.addEventListener('click', () => {
    langMenu.classList.toggle('hidden');
  });

  window.addEventListener('click', function(e){
    if (!langButton.contains(e.target)){
      langMenu.classList.add('hidden');
    }
  });
</script>



            <!-- Mobile Button -->
            <div class="md:hidden">
                <button id="navToggle" class="text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden hidden px-4 pb-4 bg-yellow-500 text-white space-y-2">
           <a href="{{ route('home') }}" class="hover:text-white transition">{{ __('general.home') }}</a>
            <a href="{{ route('tentang') }}" class="hover:text-white transition border-l border-gray-300 pl-4">{{ __('general.about') }}</a>
            <a href="{{ route('produk') }}" class="hover:text-white transition border-l border-gray-300 pl-4">{{ __('general.products') }}</a>
            <a href="{{ route('lowongan') }}" class="hover:text-white transition border-l border-gray-300 pl-4">{{ __('general.jobs') }}</a>
            <a href="{{ route('kontak') }}" class="hover:text-white transition border-l border-gray-300 pl-4">{{ __('general.contact') }}</a>

            <hr class="border-white">
        <div class="relative inline-block text-left">
        <button class="text-sm font-medium text-white">🌐 {{ strtoupper(app()->getLocale()) }}</button>
        <div class="absolute right-0 mt-2 w-32 bg-white border rounded shadow-lg z-20">
            <a href="{{ url('lang/en') }}" class="block px-4 py-2 hover:bg-gray-100">English</a>
            <a href="{{ url('lang/id') }}" class="block px-4 py-2 hover:bg-gray-100">Bahasa</a>
            <a href="{{ url('lang/zh') }}" class="block px-4 py-2 hover:bg-gray-100">中文</a>
        </div>
        </div>
        </div>

        <!-- Scripts -->
        <script>
            document.getElementById('navToggle').addEventListener('click', () => {
                document.getElementById('mobileMenu').classList.toggle('hidden');
            });

            document.getElementById('langToggle').addEventListener('click', () => {
                document.getElementById('langMenu').classList.toggle('hidden');
            });

            // Optional: Close language menu if clicked outside
            document.addEventListener('click', function(event) {
                const langBtn = document.getElementById('langToggle');
                const langMenu = document.getElementById('langMenu');
                if (!langBtn.contains(event.target) && !langMenu.contains(event.target)) {
                    langMenu.classList.add('hidden');
                }
            });
        </script>
    </header>

    {{-- Konten --}}
    <main class="py-0 px-0">
        @yield('content')
    </main>

    {{-- Footer --}}
<footer class="bg-gray-900 text-white py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">
    <!-- Company Info -->
    <div>
      <img src="{{ asset('images/logo.png') }}" style="center" alt="Logo" class="h-10"> 
      <h2 class="text-2xl font-semibold">Walet Abdillah Jabli</h2>
      <p class="mt-2 text-sm text-gray-400">
        PT Walet Abdillah Jabli adalah perusahaan yang bergerak di bidang produksi dan distribusi sarang burung walet berkualitas tinggi.
      </p>
    </div>

    <!-- Address -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Alamat</h3>
      <p class="text-sm text-gray-400">
        Jl. Kedungpring - Mantup No.56, RW.01, Area Sawah/Kebun<br>
         Desa Sukobendu, Kecamatan Mantup, Kabupaten Lamongan<br>
        Provinsi Jawa Timur 62283
      </p>
    </div>


    <!-- Contact -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Kontak</h3>
      <p class="text-sm text-gray-400">Telepon: +62 823 3654 1259</p>
      <p class="text-sm text-gray-400">Email: pt.walet.abdillah.jabli@gmail.com</p>
    </div>

    <!-- Navigation / Links -->
    <div>
      <h3 class="text-lg font-semibold mb-2">Navigasi</h3>
      <ul class="text-sm text-gray-400 space-y-1">
        <li><a href="/" class="hover:text-white">Beranda</a></li>
        <li><a href="/tentang" class="hover:text-white">Tentang Kami</a></li>
        <li><a href="/produk" class="hover:text-white">Produk</a></li>
        <li><a href="/karir" class="hover:text-white">Karir</a></li>
        <li><a href="/kontak" class="hover:text-white">Kontak</a></li>
      </ul>
    </div>
  </div>

  <!-- Bottom Footer -->
  <div class="mt-10 border-t border-gray-700 pt-6 text-center text-sm text-gray-500">
    <p>&copy; {{ date('Y') }} CP-WAJ. All rights reserved.</p>
    <div class="mt-2 flex justify-center space-x-4">
      <!-- Replace with actual social links -->
      <a href="#" class="hover:text-white">🌐</a>
      <a href="#" class="hover:text-white">📘</a>
      <a href="#" class="hover:text-white">📸</a>
    </div>
  </div>
</footer>

</body>
</html>
