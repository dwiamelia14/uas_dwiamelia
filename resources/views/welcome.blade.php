<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Klinik Kesehatan Koperasi Desa - Merah Putih</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="bg-[#FBFBFA] text-[#2C3333]">

    <nav class="fixed top-0 left-0 w-full bg-[#FBFBFA]/95 backdrop-blur-sm z-50 border-b border-[#EAEAE6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#9E4733] rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-md shadow-[#9E4733]/20">
                        <i class="fa-solid fa-house-medical"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-lg tracking-tight block text-[#12372A]">KEDAI KLINIK</span>
                        <span class="text-xs font-semibold text-[#9E4733] tracking-widest uppercase block -mt-1">Merah Putih</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center gap-8 font-medium text-sm text-[#43534C]">
                    <a href="#home" class="hover:text-[#9E4733] transition-colors">Home</a>
                    <a href="#about" class="hover:text-[#9E4733] transition-colors">Tentang Kami</a>
                    <a href="#layanan" class="hover:text-[#9E4733] transition-colors">Layanan & Kedai</a>
                    <a href="#jadwal" class="hover:text-[#9E4733] transition-colors">Jadwal</a>
                    <a href="#kontak" class="bg-[#12372A] text-[#FBFBFA] px-5 py-2.5 rounded-xl hover:bg-[#1c4d3c] transition-all shadow-sm">Hubungi Kami</a>
                </div>
                <div class="md:hidden">
                    <button id="menu-btn" class="text-[#12372A] focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden md:hidden bg-[#FBFBFA] border-b border-[#EAEAE6] px-4 pt-2 pb-4 space-y-3">
            <a href="#home" class="block font-medium text-[#43534C] hover:text-[#9E4733]">Home</a>
            <a href="#about" class="block font-medium text-[#43534C] hover:text-[#9E4733]">Tentang Kami</a>
            <a href="#layanan" class="block font-medium text-[#43534C] hover:text-[#9E4733]">Layanan & Kedai</a>
            <a href="#jadwal" class="block font-medium text-[#43534C] hover:text-[#9E4733]">Jadwal</a>
            <a href="#kontak" class="block text-center bg-[#12372A] text-[#FBFBFA] px-4 py-2 rounded-xl">Hubungi Kami</a>
        </div>
    </nav>

    <section id="home" class="pt-32 pb-20 lg:pt-40 lg:pb-32 overflow-hidden position-relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 z-10">
                    <div class="inline-flex items-center gap-2 bg-[#EEE7DE] text-[#9E4733] px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-6">
                        <i class="fa-solid fa-users-gear"></i> Koperasi Desa Kelurahan Merah Putih
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#12372A] leading-[1.15] mb-6">
                        Layanan Kesehatan Dekat, Belanja Sehat <span class="text-[#9E4733]">Lebih Hemat.</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#43534C] mb-8 max-w-xl leading-relaxed">
                        Integrasi pusat kesehatan warga dan kedai obat kelurahan. Melayani warga Desa Tanjung Karang, Kecamatan Baturaja dengan prinsip kekeluargaan khas koperasi gotong royong.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="#layanan" class="bg-[#12372A] text-[#FBFBFA] px-8 py-4 rounded-2xl font-semibold shadow-lg shadow-[#12372A]/20 hover:bg-[#1c4d3c] transition-all transform hover:-translate-y-0.5">
                            Lihat Layanan & Produk
                        </a>
                        <a href="#jadwal" class="bg-white border-2 border-[#EAEAE6] text-[#12372A] px-8 py-4 rounded-2xl font-semibold hover:bg-[#EEE7DE]/30 transition-all">
                            Jadwal Praktik
                        </a>
                    </div>
                </div>
                <div class="lg:col-span-5 relative flex justify-center">
                    <img src="https://images.unsplash.com/photo-1616391182219-e080b4d1043a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MTF8fG51cnNlJTIwYWxtb3N0fGVufDB8fHx8MTY4NTU5MjI5Ng&ixlib=rb-4.0.3&q=80&w=1080" alt="Petugas Kesehatan Desa Menghubungi Pasien" class="w-80 h-80 sm:w-96 sm:h-96 object-cover rounded-[60px] rotate-12 absolute -z-10 opacity-30 shadow-2xl">
                    <div class="w-80 h-80 sm:w-96 sm:h-96 bg-[#9E4733] rounded-[60px] -rotate-6 absolute -z-10 opacity-10"></div>
                    <div class="bg-white p-8 rounded-[32px] shadow-xl border border-[#EAEAE6] max-w-sm relative">
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MTF8fGZyaWVuZGx5JTIwZG9jdG9yJTIwcGF0aWVudHxlbnwwfHx8fDE2ODU1OTI2MjU&ixlib=rb-4.0.3&q=80&w=1080" alt="Konsultasi Pasien Lansia" class="w-20 h-20 rounded-full border-4 border-white absolute -top-10 -left-10 shadow-lg object-cover">
                        <div class="flex justify-between items-start mb-6">
                            <span class="bg-[#12372A]/10 text-[#12372A] px-3 py-1 rounded-lg text-xs font-bold">Info Terkini</span>
                            <i class="fa-solid fa-heart-pulse text-[#9E4733] text-2xl animate-pulse"></i>
                        </div>
                        <h4 class="font-bold text-[#12372A] text-lg mb-2">Pemeriksaan Gratis</h4>
                        <p class="text-sm text-[#43534C] mb-4">Khusus anggota koperasi aktif Kelurahan Merah Putih setiap hari Jumat Legi.</p>
                        <hr class="border-[#EAEAE6] mb-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#EEE7DE] flex items-center justify-center text-[#9E4733]">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <p class="text-xs font-medium text-[#43534C]">Tanjung Karang, Kec. Baturaja</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#12372A] text-[#FBFBFA] py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <i class="fa-solid fa-handshake-angle text-[#ADBC9E] text-2xl mb-2"></i>
                    <p class="text-3xl sm:text-4xl font-extrabold text-[#ADBC9E]">100%</p>
                    <p class="text-xs sm:text-sm text-[#FBFBFA]/80 mt-1">Dikelola Koperasi Desa</p>
                </div>
                <div>
                    <i class="fa-solid fa-doctor text-[#ADBC9E] text-2xl mb-2"></i>
                    <p class="text-3xl sm:text-4xl font-extrabold text-[#ADBC9E]">5+</p>
                    <p class="text-xs sm:text-sm text-[#FBFBFA]/80 mt-1">Tenaga Medis Desa</p>
                </div>
                <div>
                    <i class="fa-solid fa-chart-line text-[#ADBC9E] text-2xl mb-2"></i>
                    <p class="text-3xl sm:text-4xl font-extrabold text-[#ADBC9E]">1.2k+</p>
                    <p class="text-xs sm:text-sm text-[#FBFBFA]/80 mt-1">Warga Terlayani</p>
                </div>
                <div>
                    <i class="fa-solid fa-tag text-[#ADBC9E] text-2xl mb-2"></i>
                    <p class="text-3xl sm:text-4xl font-extrabold text-[#ADBC9E]">Rp 0</p>
                    <p class="text-xs sm:text-sm text-[#FBFBFA]/80 mt-1">Biaya Anggota Baru</p>
                </div>
            </div>
        </div>
    </section>

    <section id="about" class="py-20 lg:py-32 bg-[#F3F3EE]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="space-y-6">
                    <div class="w-12 h-12 bg-[#ADBC9E]/30 rounded-xl flex items-center justify-center text-[#12372A]">
                        <i class="fa-solid fa-handshake-angle text-xl"></i>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-bold text-[#12372A] tracking-tight">
                        Tentang Kedai Klinik Koperasi Merah Putih
                    </h2>
                    <p class="text-[#43534C] leading-relaxed">
                        Didirikan atas inisiatif gotong royong warga Kelurahan Merah Putih, Desa Tanjung Karang, kami hadir memutus jarak akses kesehatan bergengsi. Kami bukan sekadar klinik biasa, melainkan unit usaha Koperasi Desa yang keuntungan usahanya dikembalikan lagi untuk subsidi berobat warga Baturaja.
                    </p>
                    <blockquote class="border-l-4 border-[#9E4733] pl-4 italic text-[#43534C]/90 font-medium">
                        "Dari Warga, Oleh Warga, Untuk Kesehatan Desa Tanjung Karang."
                    </blockquote>
                    <div class="pt-4">
                        <h4 class="font-bold text-[#12372A] mb-3">Keunggulan Kami:</h4>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-[#43534C]">
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-[#9E4733]"></i> Harga Obat Bersubsidi Koperasi</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-[#9E4733]"></i> Penanganan Medis Ramah Warga</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-[#9E4733]"></i> Terintegrasi Ambulans Desa</li>
                            <li class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-[#9E4733]"></i> Bagi Hasil SHU Sektor Sehat</li>
                        </ul>
                    </div>
                </div>
                <div class="md:col-span-1">
    <div class="bg-gray-100 rounded-3xl p-6 shadow-md border border-gray-100 relative">

        <img src="{{ asset('foto.jpeg') }}" alt="Foto Dwi Amelia" class="w-full h-auto object-cover rounded-xl shadow-lg mb-4">
        <h4 class="font-semibold text-gray-900 text-lg">Pemeriksaan Gratis</h4>
        <p class="text-sm text-gray-700">Khusus anggota koperasi aktif Kelurahan Merah Putih setiap hari Jumat Legi.</p>
    </div>
</div>
                    <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-[#9E4733] rounded-full opacity-20 z-0"></div>
                    <div class="bg-[#12372A] text-white p-8 rounded-2xl space-y-6 shadow-xl relative z-10 -mt-16 mr-8">
                        <h3 class="text-2xl font-bold text-[#ADBC9E]">Visi & Misi Kami</h3>
                        <div class="space-y-4 text-sm text-[#FBFBFA]/90">
                            <div>
                                <h5 class="font-bold text-white uppercase tracking-wider text-xs mb-1">Visi</h5>
                                <p>Menjadi role model Koperasi Kesehatan Mandiri tingkat desa terbaik di Kecamatan Baturaja pada tahun 2028.</p>
                            </div>
                            <hr class="border-[#FBFBFA]/20">
                            <div>
                                <h5 class="font-bold text-white uppercase tracking-wider text-xs mb-1">Misi</h5>
                                <ul class="list-disc pl-4 space-y-1">
                                    <li>Menyediakan obat bermutu harga terjangkau.</li>
                                    <li>Menyelenggarakan fungsi preventif berkala ke rumah warga.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl sm:text-4xl font-bold text-[#12372A] tracking-tight mb-4">Layanan Medis & Kedai Sehat</h2>
                <p class="text-[#43534C]">Kami memisahkan pelayanan ke dalam dua pilar utama demi kenyamanan pemenuhan kebutuhan logistik kesehatan Anda.</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-12">
                <div class="bg-[#F3F3EE] p-8 rounded-[2rem] border border-[#EAEAE6] relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MTJ8fGZyaWVuZGx5JTIwZG9jdG9yJTIwY2hlY2t1cHxlbnwwfHx8fDE2ODU1OTI4MTU&ixlib=rb-4.0.3&q=80&w=1080" alt="" class="absolute -right-20 -bottom-20 w-80 h-80 object-cover rounded-full opacity-10">
                    <div class="flex items-center gap-4 mb-6 relative z-10">
                        <div class="w-12 h-12 bg-[#12372A] rounded-2xl flex items-center justify-center text-3xl">
                            🩺
                        </div>
                        <div>
                            <h3 class="font-bold text-xl text-[#12372A]">Unit Klinik Kesehatan</h3>
                            <p class="text-xs text-[#43534C]">Pemeriksaan & Konsultasi Medis</p>
                        </div>
                    </div>
                    <div class="space-y-4 relative z-10">
                        <div class="bg-white p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Pemeriksaan Umum</h5>
                                <p class="text-xs text-[#43534C]">Konsultasi keluhan umum & resep obat.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#ADBC9E]/20 text-[#12372A] px-3 py-1 rounded-full">Rp 25.000</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Cek Darah Lengkap (Gula, Asam Urat)</h5>
                                <p class="text-xs text-[#43534C]">Hasil instan dalam waktu 5 menit.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#ADBC9E]/20 text-[#12372A] px-3 py-1 rounded-full">Rp 45.000</span>
                        </div>
                        <div class="bg-white p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Home Care (Kunjungan Rumah)</h5>
                                <p class="text-xs text-[#43534C]">Khusus lansia di area Tanjung Karang.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#9E4733]/10 text-[#9E4733] px-3 py-1 rounded-full">Subsidi Koperasi</span>
                        </div>
                    </div>
                </div>

                <div class="bg-[#FBFBFA] p-8 rounded-[2rem] border-2 border-[#EAEAE6] relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1598048145816-4318c5447192?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MTF8fGhlcmJhbCUyMG1lZGljaW5lfGVufDB8fHx8MTY4NTU5Mjg4Nw&ixlib=rb-4.0.3&q=80&w=1080" alt="" class="absolute -left-20 -bottom-20 w-80 h-80 object-cover rounded-full opacity-10">
                    <div class="flex items-center gap-4 mb-6 relative z-10">
                        <div class="w-12 h-12 bg-[#9E4733] rounded-2xl flex items-center justify-center text-3xl">
                            🛒
                        </div>
                        <div>
                            <h3 class="font-bold text-xl text-[#12372A]">Unit Kedai Koperasi</h3>
                            <p class="text-xs text-[#43534C]">Produk Herbal, Obat, & Nutrisi</p>
                        </div>
                    </div>
                    <div class="space-y-4 relative z-10">
                        <div class="bg-[#F3F3EE] p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Herbal Tradisional Baturaja</h5>
                                <p class="text-xs text-[#43534C]">Sediaan jamu instan higienis binaan desa.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#9E4733] text-white px-3 py-1 rounded-full">Mulai Rp 10k</span>
                        </div>
                        <div class="bg-[#F3F3EE] p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Madu Hutan Asli Kelurahan</h5>
                                <p class="text-xs text-[#43534C]">Suplemen imunitas murni tanpa pemanis.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#9E4733] text-white px-3 py-1 rounded-full">Rp 65.000</span>
                        </div>
                        <div class="bg-[#F3F3EE] p-4 rounded-xl flex justify-between items-center shadow-sm">
                            <div>
                                <h5 class="font-bold text-[#12372A] text-sm sm:text-base">Paket Sembako Sehat Pangan</h5>
                                <p class="text-xs text-[#43534C]">Beras merah pangan sehat kelurahan.</p>
                            </div>
                            <span class="text-xs font-bold bg-[#9E4733] text-white px-3 py-1 rounded-full">Rp 80.000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="jadwal" class="py-20 bg-[#12372A] text-white rounded-t-[3rem]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5">
                    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight mb-4 text-[#ADBC9E]">Jam Operasional & Praktik</h2>
                    <p class="text-[#FBFBFA]/80 text-sm sm:text-base leading-relaxed">
                        Kami mengutamakan fleksibilitas waktu pelayanan untuk menyesuaikan ritme kerja masyarakat tani dan buruh di Kecamatan Baturaja.
                    </p>
                    <div class="mt-6 p-4 bg-[#F3F3EE]/10 rounded-xl inline-flex items-center gap-3 text-xs sm:text-sm text-[#ADBC9E]">
                        <i class="fa-solid fa-circle-exclamation text-[#9E4733] text-lg"></i>
                        <span>Gawat Darurat 24 Jam via Kontak Ambulans Kelurahan.</span>
                    </div>
                </div>
                <div class="lg:col-span-7 grid sm:grid-cols-2 gap-4">
                    <div class="bg-[#FBFBFA] p-6 rounded-2xl text-[#12372A]">
                        <h4 class="font-bold text-lg border-b border-[#EAEAE6] pb-2 mb-3 text-[#9E4733]">Senin - Kamis</h4>
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-[#12372A]"><i class="fa-regular fa-clock mr-1"></i> 07:30 - 15:30 WIB</p>
                            <p class="text-xs text-[#43534C]">Sesi Pagi - Siang (Pemeriksaan Dokter & Kedai)</p>
                        </div>
                    </div>
                    <div class="bg-[#FBFBFA] p-6 rounded-2xl text-[#12372A]">
                        <h4 class="font-bold text-lg border-b border-[#EAEAE6] pb-2 mb-3 text-[#9E4733]">Jumat</h4>
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-[#12372A]"><i class="fa-regular fa-clock mr-1"></i> 07:30 - 11:30 WIB</p>
                            <p class="text-xs text-[#43534C]">Senam Lansia dilanjutkan Konsultasi Gizi Gratis</p>
                        </div>
                    </div>
                    <div class="bg-[#FBFBFA] p-6 rounded-2xl text-[#12372A]">
                        <h4 class="font-bold text-lg border-b border-[#EAEAE6] pb-2 mb-3 text-[#9E4733]">Sabtu</h4>
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-[#12372A]"><i class="fa-regular fa-clock mr-1"></i> 08:00 - 13:00 WIB</p>
                            <p class="text-xs text-[#43534C]">Pemeriksaan Tumbuh Kembang Anak & Posyandu</p>
                        </div>
                    </div>
                    <div class="bg-[#9E4733] p-6 rounded-2xl text-white">
                        <h4 class="font-bold text-lg border-b border-white/20 pb-2 mb-3 text-[#EEE7DE]">Minggu & Hari Libur</h4>
                        <div class="space-y-1 text-sm">
                            <p class="font-semibold text-[#FBFBFA]"><i class="fa-solid fa-lock mr-1"></i> TUTUP (Hanya Unit Gawat Darurat)</p>
                            <p class="text-xs text-[#FBFBFA]/80">Kedai libur fisik, order WA tetap diproses.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-20 lg:py-32 bg-[#FBFBFA] relative overflow-hidden">
        <img src="https://images.unsplash.com/photo-1520694478166-daaaa53e1a06?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxMjA3fDB8MXxzZWFyY2h8MTR8fGNsaW5pYyUyMGJ1aWxkaW5nJTIwZXh0ZXJpb3J8ZW58MHx8fHwxNjg1NTkyOTA5&ixlib=rb-4.0.3&q=80&w=1080" alt="" class="absolute inset-0 w-full h-full object-cover opacity-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-12 gap-12">
                <div class="lg:col-span-5 space-y-6">
                    <h2 class="text-3xl font-bold text-[#12372A] tracking-tight">Hubungi & Kunjungi Lokasi Kami</h2>
                    <p class="text-[#43534C]">
                        Ada pertanyaan mengenai ketersediaan stok obat di kedai, pendaftaran anggota koperasi, atau keluhan kesehatan mendadak? Kontak tim admin kami sekarang.
                    </p>
                    <div class="space-y-4 text-sm text-[#43534C]">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#EEE7DE] flex items-center justify-center text-[#9E4733] shrink-0">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#12372A]">Alamat Utama</h5>
                                <p>Jl. Lintas Sumatera Km.12 RT 001 Dusun I, Desa Tanjung Karang, Kecamatan Baturaja, Ogan Komering Ulu.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#EEE7DE] flex items-center justify-center text-[#9E4733] shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#12372A]">Nomor Telepon / WA</h5>
                                <p class="text-[#9E4733] font-bold">+62 882-7665-4276 (Layanan Warga)</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#EEE7DE] flex items-center justify-center text-[#9E4733] shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-[#12372A]">Email Resmi</h5>
                                <p>klinik.merahputih@tanjungkarang.desa.id</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white/90backdrop-blur-sm p-8 rounded-3xl border border-[#EAEAE6] shadow-xl">
                    <h4 class="font-bold text-xl text-[#12372A] mb-6">Kirim Pesan Cepat</h4>
                    <form action="#" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#43534C] mb-2">Nama Lengkap</label>
                                <input type="text" required class="w-full bg-[#F3F3EE]/60 backdrop-blur-sm border border-[#EAEAE6] rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#12372A]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#43534C] mb-2">Dusun / RT Kelurahan</label>
                                <input type="text" required placeholder="Contoh: Dusun II RT 03" class="w-full bg-[#F3F3EE]/60 backdrop-blur-sm border border-[#EAEAE6] rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#12372A]">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#43534C] mb-2">Nomor WhatsApp Aktif</label>
                            <input type="tel" required class="w-full bg-[#F3F3EE]/60 backdrop-blur-sm border border-[#EAEAE6] rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#12372A]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#43534C] mb-2">Pesan Anda</label>
                            <textarea rows="4" required placeholder="Tuliskan keluhan atau tanyakan stok..." class="w-full bg-[#F3F3EE]/60 backdrop-blur-sm border border-[#EAEAE6] rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#12372A]"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-[#9E4733] text-white py-4 rounded-xl font-bold tracking-wide shadow-md shadow-[#9E4733]/20 hover:bg-[#863b2a] transition-all">
                            Kirim Formulir Masukan Warga
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-[#12372A] text-[#FBFBFA]/60 text-sm py-8 border-t border-[#FBFBFA]/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center sm:flex sm:justify-between sm:items-center">
            <p>&copy; 2026 Kedai Klinik Kesehatan Koperasi Merah Putih Tanjung Karang. Hak Cipta Dilindungi.</p>
            <p class="mt-2 sm:mt-0 text-xs text-[#ADBC9E]/70 font-mono">Baturaja Sehat, Koperasi Kuat.</p>
        </div>
    </footer>

    <script>
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        const navLinks = mobileMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });
    </script>
</body>
</html>