@extends('layouts.app')
<!-- Tambahkan langsung sementara di home.blade.php -->
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&display=swap" rel="stylesheet">


@section('content')
<!-- Hero Slider -->
<!-- Hero Section -->
<section class="relative w-full h-[500px] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/produk1.jpg') }}'); height: 500px;">
  <!-- Overlay hitam -->
  <div class="absolute inset-0 bg-black bg-opacity-25"></div>

  <!-- Konten tengah -->
  <div class="relative z-10 flex flex-col items-center justify-center text-center h-full px-4">
<h1 class="text-4xl md:text-5xl text-white font-semibold tracking-wide drop-shadow-lg" style="font-family: 'Cinzel', serif;">
  Walet Abdillah Jabli
</h1>

<p class="mt-4 text-lg md:text-2xl text-gray-50 tracking-widest" style="font-family: 'Cinzel', serif;">
    Food Hygiene & Safety for Export Quality
</p>

    <a href="{{ route('tentang') }}" class="mt-6 inline-block border border-yellow-400 text-yellow-400 px-6 py-2 rounded-full hover:bg-yellow-400 hover:text-black transition">
      Tentang Kami
    </a>
  </div>
</section>

<!-- Tentang Section -->
<!-- Tentang Section -->
<section class="max-w-7xl mx-auto px-4 py-16">
  <div class="grid md:grid-cols-2 gap-10 items-center">
    
    <!-- Gambar -->
    <div>
      <img src="{{ asset('images/baru/produk1.jpg') }}" alt="Tentang Sarang Burung Walet" class="rounded-md w-full h-auto object-cover">
    </div>

    <!-- Konten -->
    <div>
      <h2 class="text-3xl md:text-5xl font-bold text-yellow-600 leading-tight mb-6">
        Kami Hadirkan Kebaikan Alami untuk Dunia
      </h2>
      <p class="text-gray-600 text-lg leading-relaxed mb-8">
        PT. Walet Abdillah Jabli merupakan perusahaan sarang burung walet yang produknya akan diekspor ke pasar Cina dan akan berkembang ke Amerika Serikat, Hong Kong, Vietnam, Singapura dan Malaysia. Kami menjaga cara alami dalam pengolahan produk agar tetap sehat, aman, dan berkualitas tinggi untuk konsumsi dunia.
      </p>
    </div>
  </div>
</section>


<div class="bg-gray-50">

    {{-- Tentang Singkat --}}
<section class="py-20 px-6 md:px-20 bg-white">
  <div class="max-w-4xl mx-auto text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-yellow-600 mb-4 tracking-wide">
      Tentang Kami
    </h2>
    <p class="text-lg md:text-xl text-gray-700 leading-relaxed">
      <span class="font-semibold text-gray-900">PT Walet Abdillah Jabli</span> adalah perusahaan multinasional yang 
      berfokus pada <span class="text-yellow-700 font-medium">pencucian</span> dan <span class="text-yellow-700 font-medium">perdagangan sarang burung walet</span>. 
      Dengan dedikasi terhadap <span class="italic">kualitas tinggi</span> dan <span class="italic">standar ekspor internasional</span>, 
      kami menghadirkan produk terbaik yang diproses secara profesional dan higienis.
    </p>

    <div class="mt-8">
      <p class="text-md text-gray-600">
        Komitmen kami adalah menyediakan <span class="font-semibold text-gray-800">produk bernilai tinggi</span> 
        melalui proses alami dan aman, untuk pasar lokal maupun global.
      </p>
    
    <a href="{{ route('tentang') }}"
      class="mt-8 inline-flex items-center gap-2 border border-yellow-500 text-yellow-500 px-5 py-2 rounded-full hover:bg-yellow-500 hover:text-white transition duration-300 shadow-sm">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
      </svg>
    </a>
    </div>
    
   
    
  </div>
</section>

    {{-- Logo Prinsip Perusahaan --}}
{{-- Prinsip Perusahaan --}}
<section class="py-16 px-6 md:px-20 bg-white">
  <h2 class="text-center text-3xl md:text-4xl font-bold text-yellow-600 mb-12 tracking-wide">
    Prinsip Perusahaan
  </h2>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
    {{-- 1. K3 --}}
    <div class="bg-white rounded-xl shadow-md p-4 flex flex-col items-center text-center">
      <img src="{{ asset('images/logo-k3.png') }}" alt="K3" class="w-24 h-24 object-contain mb-4">
      <h3 class="font-semibold text-gray-800 text-sm mb-2">Keselamatan & Kesehatan Kerja (K3)</h3>
      <p class="text-xs text-gray-600">Lingkungan kerja yang aman, nyaman dan bebas narkoba, mencegah kecelakaan dan penyakit akibat kerja.</p>
    </div>

    {{-- 2. Patuhi Hukum --}}
    <div class="bg-white rounded-xl shadow-md p-4 flex flex-col items-center text-center">
      <img src="{{ asset('images/logo-hukum.png') }}" alt="Peraturan" class="w-24 h-24 object-contain mb-4">
      <h3 class="font-semibold text-gray-800 text-sm mb-2">Kepatuhan Regulasi</h3>
      <p class="text-xs text-gray-600">Mematuhi seluruh hukum dan ketentuan yang berlaku di Indonesia secara konsisten.</p>
    </div>

    {{-- 3. Produk Berkualitas --}}
    <div class="bg-white rounded-xl shadow-md p-4 flex flex-col items-center text-center">
      <img src="{{ asset('images/logo-kualitas.png') }}" alt="Kualitas" class="w-24 h-24 object-contain mb-4">
      <h3 class="font-semibold text-gray-800 text-sm mb-2">Produk Berkualitas & Aman</h3>
      <p class="text-xs text-gray-600">Produk yang sehat, higienis, dan sesuai permintaan pasar ekspor.</p>
    </div>

    {{-- 4. Ramah Lingkungan --}}
    <div class="bg-white rounded-xl shadow-md p-4 flex flex-col items-center text-center">
      <img src="{{ asset('images/logo-lingkungan.png') }}" alt="Lingkungan" class="w-24 h-24 object-contain mb-4">
      <h3 class="font-semibold text-gray-800 text-sm mb-2">Ramah Lingkungan</h3>
      <p class="text-xs text-gray-600">Menghindari pencemaran, menghemat energi dan peduli terhadap alam sekitar.</p>
    </div>

    {{-- 5. SDM & Efisiensi --}}
    <div class="bg-white rounded-xl shadow-md p-4 flex flex-col items-center text-center">
      <img src="{{ asset('images/logo-sdm.png') }}" alt="Efisiensi SDM" class="w-24 h-24 object-contain mb-4">
      <h3 class="font-semibold text-gray-800 text-sm mb-2">Efisiensi & SDM Unggul</h3>
      <p class="text-xs text-gray-600">Produktivitas tinggi melalui sistem manajemen dan SDM yang berkualitas.</p>
    </div>
  </div>
</section>


    {{-- Produk Preview --}}
    <section class="py-16 px-6 md:px-20 bg-white">

    <h2 class=" text-center text-3xl md:text-4xl font-bold text-yellow-600 mb-4 tracking-wide">
      Produk Kami
    </h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-md transition">
                <img src="{{ asset('images/baru/produk3.jpg') }}" alt="Produk 1" class="rounded mb-4 w-full h-40 object-cover">
            </div>
            <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-md transition">
                <img src="{{ asset('images/baru/produk2.jpg') }}" alt="Produk 2" class="rounded mb-4 w-full h-40 object-cover">
            </div>
            <div class="bg-gray-100 p-6 rounded-lg shadow hover:shadow-md transition">
                <img src="{{ asset('images/produk2.jpg') }}" alt="Produk 3" class="rounded mb-4 w-full h-40 object-cover">
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 px-6 md:px-20 bg-blue-50 text-center">
        <h2 class="text-2xl font-semibold text-gray-800">Berminat Bergabung?</h2>
        <p class="mt-2 text-gray-600">Lihat informasi lowongan kerja terbaru kami.</p>
        <a href="{{ route('lowongan') }}" class="mt-4 inline-block bg-yellow-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition">
            Lihat Lowongan
        </a>
    </section>

</div>
<script>
  const swiper = new Swiper(".mySwiper", {
    loop: true,
    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },
    speed: 1000,
    effect: "fade",
  });
</script>

@endsection


