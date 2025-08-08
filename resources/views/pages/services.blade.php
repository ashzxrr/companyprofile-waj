{{-- resources/views/pages/about.blade.php --}}

@extends('layouts.app')

@section('content')
<section class="relative w-full h-[500px] bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/baru/burung.jpg') }}');height: 500px;">
  <div class="absolute inset-0 bg-black bg-opacity-20"></div>
  <div class="relative z-10 flex flex-col items-center justify-center text-center h-full px-4">
    <h1 class="text-4xl md:text-5xl text-white font-semibold tracking-wide drop-shadow-lg" style="font-family: 'Cinzel', serif;">
      Produk & Layanan
    </h1>
    <p class="mt-4 text-lg md:text-2xl text-yellow-400 tracking-widest" style="font-family: 'Cinzel', serif;">
      Menawarkan Produk Berkualitas dan Layanan Profesional
    </p>
  </div>
</section>
<section class="bg-white py-10">
  <div class="max-w-6xl mx-auto px-4">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Keunggulan Sarang Burung Walet</h2>
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div class="space-y-4 text-gray-700 text-justify">
        <p>
          Sarang burung walet dikenal sebagai “emas putih” dari Asia Tenggara. Kandungan glikoprotein, kolagen alami, dan berbagai mineral di dalamnya dipercaya mampu mendukung regenerasi sel, memperkuat sistem imun, serta membantu memperbaiki jaringan tubuh dari dalam. Oleh karena itu, produk ini menjadi incaran pasar premium, khususnya di kalangan konsumen yang sadar akan kesehatan dan kecantikan.
        </p>
        <p>
          Tidak hanya digunakan dalam bentuk minuman atau makanan kesehatan, sarang walet juga dimanfaatkan dalam industri kosmetik sebagai bahan alami untuk anti-aging. Ini menunjukkan nilai tambah yang luar biasa, menjadikan sarang burung walet sebagai investasi kesehatan dan kecantikan jangka panjang.
        </p>
        
        <p>Selain manfaat kesehatannya, proses panen sarang burung walet juga menjadi daya tarik tersendiri. Sarang ini dipanen langsung dari gua-gua alami atau bangunan yang didesain menyerupai habitat walet. Proses ini membutuhkan ketelitian dan kesabaran tinggi agar tidak merusak sarang atau mengganggu populasi burung walet itu sendiri. Oleh karena itu, keberlanjutan dan etika dalam budidaya menjadi fokus utama bagi para peternak profesional.</p>
        <p>
          Secara ekonomi, industri sarang burung walet berkontribusi besar terhadap ekspor nasional, terutama ke negara-negara seperti Tiongkok, Hong Kong, dan Singapura. Permintaan global yang terus meningkat menciptakan peluang bisnis yang menjanjikan bagi masyarakat Indonesia, terutama di daerah yang memiliki potensi habitat walet. Hal ini membuat sarang walet bukan hanya sekadar komoditas kesehatan, tetapi juga penggerak ekonomi daerah yang menjanjikan.
        </p>
      </div>
      <div>
        <img src="/images/produk3.jpg" alt="Sarang Burung Walet" class="rounded-xl shadow-lg">
      </div>
    </div>
  </div>
  <section class="bg-orange-50 py-10">
  <div class="max-w-6xl mx-auto px-4">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <img src="/images/baru/produk1.jpg" alt="Produk Sarang Walet" class="rounded-xl shadow-lg">
      </div>
      <div class="space-y-4 text-gray-700 text-justify">
        <h2 class="text-2xl font-bold text-gray-800">Proses Produksi yang Higienis & Berstandar</h2>
        <p>
          Produk kami dipanen secara bertanggung jawab dengan memperhatikan keberlanjutan ekosistem walet. Setiap tahap proses — mulai dari pemanenan, pencucian, hingga pengemasan — dilakukan dengan standar higienis tinggi serta pengawasan mutu ketat.
        </p>
        <p>
          Kami percaya bahwa kombinasi nilai tradisional dan teknologi modern adalah kunci utama dalam menjaga kualitas premium. Oleh karena itu, kami terus berinovasi dalam pengolahan produk demi menghadirkan sarang burung walet terbaik dari Indonesia untuk dunia.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="bg-white py-20 px-6 md:px-24">
  <div class="max-w-6xl mx-auto">

    <div class="grid md:grid-cols-2 gap-12 items-center mb-16">
      <!-- Text -->
      <div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Manfaat Sarang Burung Walet</h3>
        <ul class="list-disc list-inside text-gray-700 space-y-2 leading-relaxed">
          <li>Meningkatkan sistem kekebalan tubuh secara alami.</li>
          <li>Mengandung kolagen alami yang baik untuk kesehatan kulit dan regenerasi sel.</li>
          <li>Membantu mempercepat proses pemulihan tubuh pasca sakit.</li>
          <li>Baik untuk kesehatan paru-paru dan pernapasan.</li>
        </ul>
      </div>

      <!-- Gambar -->
      <div>
        <img src="{{ asset('images/baru/produk1.jpg') }}" alt="Sarang Burung Walet" class="rounded-lg shadow-md w-full object-cover h-72">
      </div>
    </div>

    <div class="grid md:grid-cols-2 gap-12 items-center">
      <!-- Gambar -->
      <div>
        <img src="{{ asset('images/baru/produk2.jpg') }}" alt="Produk Walet" class="rounded-lg shadow-md w-full object-cover h-72">
      </div>

      <!-- Text -->
      <div>
        <h3 class="text-2xl font-semibold text-gray-800 mb-4">Nilai dan Kegunaan Produk</h3>
        <p class="text-gray-700 leading-relaxed">
          Sarang burung walet merupakan produk eksklusif dengan nilai ekonomi tinggi. Kami memproses dan menyeleksi produk walet secara higienis untuk memenuhi standar ekspor.
          Produk kami digunakan dalam:
        </p>
        <ul class="list-disc list-inside text-gray-700 mt-4 space-y-2">
          <li>Industri kesehatan dan suplemen herbal alami.</li>
          <li>Industri kecantikan dan anti-aging premium.</li>
          <li>Produk makanan eksklusif di hotel bintang lima dan restoran mewah.</li>
          <li>Pasar ekspor di Cina, Hong Kong, Singapura, dan negara lainnya.</li>
        </ul>
      </div>
    </div>
  </div>
</section>
@endsection
