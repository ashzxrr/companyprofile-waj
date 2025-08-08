{{-- resources/views/pages/about.blade.php --}}

@extends('layouts.app')

@section('content')
<section class="relative w-full h-[500px] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/halaman.jpg') }}'); height: 500px;">
  <!-- Overlay hitam -->
  <div class="absolute inset-0 bg-black bg-opacity-10"></div>

  <!-- Konten tengah -->
  <div class="relative z-10 flex flex-col items-center justify-center text-center h-full px-4">
    <h1 class="text-4xl md:text-5xl text-white font-semibold tracking-wide drop-shadow-lg" style="font-family: 'Cinzel', serif;">
      Tentang Kami
    </h1>

    <p class="mt-4 text-lg md:text-2xl text-yellow-400 tracking-widest" style="font-family: 'Cinzel', serif;">
      Mewujudkan Standar Ekspor Sarang Burung Walet Berkualitas
    </p>
  </div>
</section>


<section class="bg-white py-20 px-6 md:px-24">
  <div class="max-w-5xl mx-auto text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-yellow-600 mb-6 tracking-wide">Tentang Kami</h2>

    <p class="text-lg md:text-xl text-gray-700 leading-relaxed mb-10">
      <span class="font-semibold text-gray-900">PT Walet Abdillah Jabli</span> adalah perusahaan multinasional yang bergerak dalam 
      <span class="text-yellow-700 font-medium">pencucian</span> dan 
      <span class="text-yellow-700 font-medium">perdagangan sarang burung walet</span>. 
      Produk kami telah dipasarkan ke <span class="font-medium text-gray-800">Cina</span> dan akan terus berkembang ke 
      <span class="italic">Amerika Serikat, Hong Kong, Vietnam, Singapura</span>, dan <span class="font-medium">Malaysia</span>.
    </p>

    <div class="grid md:grid-cols-2 gap-10 text-left">
      {{-- Tahun Berdiri --}}
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-2xl font-semibold text-yellow-700 mb-2">Tahun Berdiri</h3>
        <p class="text-gray-700">Mulai beroperasi secara profesional pada 
          <span class="font-medium text-gray-900">19 April 2024</span>.
        </p>
      </div>

      {{-- Visi --}}
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-2xl font-semibold text-yellow-700 mb-2">Visi</h3>
        <p class="text-gray-700 italic">“Menjadi market leader industri sarang burung walet.”</p>
      </div>

      {{-- Misi --}}
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-2xl font-semibold text-yellow-700 mb-2">Misi</h3>
        <ul class="list-disc list-inside text-gray-700 space-y-2 mt-2">
          <li>Beroperasi secara <strong>Profesional, Efisien, dan Efektif</strong>.</li>
          <li>Menghasilkan produk <strong>Berkualitas, Sehat, dan Aman</strong>.</li>
          <li>Menciptakan lingkungan kerja <strong>Nyaman dan Harmonis</strong>.</li>
        </ul>
      </div>

      {{-- Nilai Perusahaan --}}
      <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-2xl font-semibold text-yellow-700 mb-2">Nilai Perusahaan</h3>
        <ul class="list-disc list-inside text-gray-700 space-y-2 mt-2">
          <li>Mematuhi regulasi & standar keamanan pangan.</li>
          <li>Menjaga mutu produk dan efisiensi energi.</li>
          <li>Mengutamakan <strong>Kesehatan & Keselamatan Kerja (K3)</strong>.</li>
          <li>Ramah lingkungan dan hemat energi.</li>
          <li>Melibatkan karyawan dalam peningkatan sistem manajemen.</li>
        </ul>
      </div>
    </div>

    <!--<div class="mt-16 text-center">
      <p class="text-sm text-gray-500">Lamongan, Mei 2024</p>
      <p class="font-semibold text-gray-800">TOP MANAGEMENT</p>
    </div>-->
  </div>
</section>
<section class="bg-gray-100 py-20 px-6 md:px-24">
  <div class="max-w-5xl mx-auto text-center">
    <h2 class="text-3xl md:text-4xl font-bold text-yellow-600 mb-12 tracking-wide">Sertifikat Perusahaan</h2>

    <div class="grid md:grid-cols-2 gap-10">
      <!-- Sertifikat 1 -->
      <div class="bg-white rounded-lg shadow-lg p-4">
        <img src="{{ asset('images/certificates/CertificateHACCP.jpg') }}" alt="Sertifikat 1" class="w-full h-64 object-contain mb-4 rounded">
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Hazard Analysis and Critical Control Points (HACCP)</h3>
      </div>

      <!-- Sertifikat 2 -->
      <div class="bg-white rounded-lg shadow-lg p-4">
        <img src="{{ asset('images/certificates/NKVCertificate.jpg') }}" alt="Sertifikat 2" class="w-full h-64 object-contain mb-4 rounded">
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Nomor Kontrol Veteriner Usaha Pencucian Sarang Burung Walet</h3>
      </div>
    </div>
  </div>
</section>

    

@endsection
