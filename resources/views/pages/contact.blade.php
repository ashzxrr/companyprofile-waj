@extends('layouts.app')

@section('content')
    <section class="bg-white py-12">
        <div class=" max-w-7xl mx-auto px-6 lg:px-8">
            <h2 class=" text-4xl font-bold text-center text-gray-800 mb-12">
                Kontak & Lokasi                
            </h2>

            <div class="grid md:grid-cols-2 gap-12" >
            <!-- Info Kontak -->
            <div class="space-y-8 text-gray-700" >
                <div>
                    <h3 class=" text-2xl font-semibold mb-1 " >Alamat Perusahaan</h3>
                    <p class="text-lg leading-relaxed" >Jl. Kedungpring - Mantup No.56, RW.01, Area Sawah/Kebun<br>
                    Desa Sukobendu, Kecamatan Mantup, Kabupaten Lamongan <br> Provinsi Jawa Timur 62283
                    </p>
                </div>

                <div>
                    <h3 class=" text-2xl font-semibold mb-1 " > Email & Telepon </h3>
                    <p class=" text-lg "><strong>Email:</strong> pt.walet.abdillah.jabli@gmail.com </p>
                    <p class="text-lg" ><strong>Telepon:</strong> +62 823 3654 1259</p>
                </div>
                <div>
                    <h3 class=" text-2xl font-semibold mb-1 " >Jam Operasional</h3>
                    <p class="text-lg"> Senin - Sabtu : 07.30 - 16.30 <br> Minggu & Hari Libur : Tutup</p>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg border-1-4 border-orange-500 " >  
                    <p class="text-orange-700 font-medium " > Kami siap membantu Anda untuk segala kebutuhan informasi seputar sarang burung walet, produk atau peluang kerja sama. </p>
                </div>
            </div>
            
        


        <!--Google Maps Embed-->
        <div>
            <h3 class="text-2x1 font-semibold mb-4 tet-gray-800 " >Lokasi di Peta</h3>
            <div class=" rounded-lg overflow-hidden shadow-lg " >
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.191402547365!2d112.3178324!3d-7.218996100000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e781f003016ab55%3A0xfd1125a9b1ed6dc7!2sPT%20Walet%20Abdillah%20Jabli!5e0!3m2!1sid!2sid!4v1754551934708!5m2!1sid!2sid" 
                width="600" 
                height="450" 
                style="border:0;"
                 allowfullscreen="" 
                 loading="lazy" 
                 referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
        </div>
        </div>

    </section>
@endsection