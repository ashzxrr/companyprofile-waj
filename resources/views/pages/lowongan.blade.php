@extends('layouts.app')

@section('content')
<section class="bg-white py-20 px-6 md:px24">
   <div class="max-w-5xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-yellow-600 mb-12 tracking-wide">
            Lowongan Kerja
        </h2>

        <p class="text-gray-700 text-lg mb-10">
            Berikut adalah informasi lowongan kerja yang tersedia di PT Walet Abdillah Jabli. Silakan lihat brosur di bawah ini untuk detail lebih lanjut.
        </p>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="overflow-hidden rounded-xl shadow-lg">
                <img src="{{ asset('images/brosur1.jpg') }}" alt="Brosur Lowongan 1" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-300">
            </div>
            <div class="overflow-hidden rounded-xl shadow-lg">
                <img src="{{ asset('images/brosur2.jpg') }}" alt="Brosur Lowongan 2" class="w-full h-auto object-cover hover:scale-105 transition-transform duration-300">
            </div>
        </div>
</section>
@endsection