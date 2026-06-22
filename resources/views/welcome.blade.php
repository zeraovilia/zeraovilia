<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Kesehatan Koperasi Desa Merah Putih</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .bg-gradient-red {
            background: linear-gradient(135deg, #991b1b 0%, #450a0a 100%);
        }
        .text-gradient-red {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased overflow-x-hidden">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-red-700 rounded-xl flex items-center justify-center shadow-lg shadow-red-900/40">
                    <i class="fa-solid fa-heart-pulse text-white text-lg"></i>
                </div>
                <div>
                    <span class="font-bold text-lg tracking-tight block text-slate-950">MERAH PUTI<span class="text-red-500">H</span></span>
                    <span class="text-xs text-slate-600 font-medium -mt-1 block">Klinik Koperasi Desa</span>
                </div>
            </div>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-700">
                <a href="#home" class="hover:text-red-500 transition-colors">Beranda</a>
                <a href="#Tentang" class="hover:text-red-500 transition-colors">Tentang Kami</a>
                <a href="#layanan" class="hover:text-red-500 transition-colors">Layanan</a>
                <a href="#lokasi" class="hover:text-red-500 transition-colors">Lokasi</a>
            </div>
            <div>
                <a href="https://wa.me/6289646346279" target="_blank" class="px-5 py-2.5 bg-red-700 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-all duration-300 shadow-md shadow-red-900/20 inline-flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-base"></i> Kontak Darurat
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center pt-20 overflow-hidden">
        <!-- Aurora Background Effect -->
        <div class="absolute top-1/4 left-1/4 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-100 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-red-5 rounded-full blur-[100px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10 w-full py-12">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-red-100 border border-red-200 text-red-700 text-xs font-semibold uppercase tracking-wider">
                    <i class="fa-solid fa-shield-halved"></i> Desa Pusar, Ogan Komering Ulu
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight text-slate-950 leading-[1.15]">
                    Layanan Kesehatan <br>
                    <span class="text-gradient-red">Modern & Terpercaya</span>
                </h1>
                <p class="text-slate-700 text-base md:text-lg max-w-xl leading-relaxed">
                    Selamat datang di Kedai Klinik Kesehatan Koperasi Desa Merah Putih. Kami hadir membawa fasilitas kesehatan primer yang profesional, terjangkau, dan berbasis gotong royong untuk warga Kecamatan Baturaja Barat.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="#layanan" class="px-6 py-3.5 bg-red-700 hover:bg-red-600 text-white rounded-xl font-semibold transition-all shadow-lg shadow-red-900/30">
                        Jelajahi Layanan
                    </a>
                    <a href="#lokasi" class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-300 rounded-xl font-semibold transition-all">
                         Lihat Lokasi Klinik
                    </a>
                </div>
            </div>
            
            <!-- Hero Card Visual (Menggunakan foto.jpeg) -->
            <div class="lg:col-span-5 relative">
                <div class="relative mx-auto w-full max-w-[400px] aspect-[4/5] bg-gradient-red rounded-3xl p-1 shadow-2xl shadow-red-900/40 overflow-hidden group">
                    
                    <!-- Gambar Lokal Anda -->
                    <img src="foto.jpeg" alt="Fasilitas Klinik Merah Putih" class="absolute inset-0 w-full h-full object-cover rounded-[22px] z-0 transition-transform duration-700 group-hover:scale-105">
                    
                    <!-- Overlay gelap agar teks putih di atasnya tetap terbaca jelas -->
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-900/40 to-transparent rounded-[22px] z-10 pointer-events-none"></div>
                    
                    <!-- Konten Teks di Atas Foto -->
                    <div class="w-full h-full flex flex-col justify-between p-8 relative z-20">
                        <div class="flex justify-between items-start">
                            <i class="fa-solid fa-star-of-life text-red-500 text-3xl animate-pulse drop-shadow-md"></i>
                            <span class="text-xs bg-black/40 backdrop-blur-md px-3 py-1 rounded-full text-white border border-white/10 shadow-sm">Aktif 24 Jam Telpon</span>
                        </div>
                        <div class="space-y-2">
                            <p class="text-xs text-red-400 font-bold uppercase tracking-widest drop-shadow-md">Koperasi Desa</p>
                            <h3 class="text-xl font-bold text-white drop-shadow-lg">Mengabdi untuk Kesehatan Masyarakat Pusar</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Stats Section -->
    <section class="border-y border-slate-200 bg-slate-50 backdrop-blur-sm">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-3xl font-extrabold text-slate-900">100%</p>
                <p class="text-xs text-slate-600 mt-1 uppercase tracking-wider">Milik Warga Desa</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-red-500">Praktis</p>
                <p class="text-xs text-slate-600 mt-1 uppercase tracking-wider">Tanpa Antrean Lama</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-slate-900">Baturaja</p>
                <p class="text-xs text-slate-600 mt-1 uppercase tracking-wider">Kec. Baturaja Barat</p>
            </div>
            <div>
                <p class="text-3xl font-extrabold text-red-500">BPJS / Umum</p>
                <p class="text-xs text-slate-600 mt-1 uppercase tracking-wider">Layanan Terintegrasi</p>
            </div>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <h2 class="text-xs font-bold text-red-500 uppercase tracking-widest">Pelayanan Prima</h2>
                <p class="text-3xl md:text-4xl font-bold text-slate-950">Fasilitas Kesehatan Kedai Klinik</p>
                <p class="text-slate-700 text-sm">Menyediakan berbagai macam layanan pemeriksaan medis dasar dengan standar tinggi demi kesejahteraan anggota koperasi dan masyarakat umum.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-8 bg-slate-50 border border-slate-200 rounded-2xl hover:border-red-300 transition-all group duration-300 shadow-sm hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-red-100 border border-red-200 flex items-center justify-center text-red-700 mb-6 group-hover:bg-red-700 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-user-doctor text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Pemeriksaan Umum</h3>
                    <p class="text-slate-700 text-sm leading-relaxed">Konsultasi keluhan kesehatan, pemeriksaan fisik, dan diagnosis penyakit umum oleh tenaga medis berpengalaman.</p>
                </div>
                <!-- Card 2 -->
                <div class="p-8 bg-slate-50 border border-slate-200 rounded-2xl hover:border-red-300 transition-all group duration-300 shadow-sm hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-red-100 border border-red-200 flex items-center justify-center text-red-700 mb-6 group-hover:bg-red-700 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-capsules text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Apotek & Obat Desa</h3>
                    <p class="text-slate-700 text-sm leading-relaxed">Ketersediaan obat-obatan esensial yang aman, teruji, dengan harga subsidi khusus bagi anggota koperasi unit desa.</p>
                </div>
                <!-- Card 3 -->
                <div class="p-8 bg-slate-50 border border-slate-200 rounded-2xl hover:border-red-300 transition-all group duration-300 shadow-sm hover:shadow-lg">
                    <div class="w-12 h-12 rounded-xl bg-red-100 border border-red-200 flex items-center justify-center text-red-700 mb-6 group-hover:bg-red-700 group-hover:text-white transition-colors">
                        <i class="fa-solid fa-droplet text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Cek Darah & Gula Darah</h3>
                    <p class="text-slate-700 text-sm leading-relaxed">Layanan screening kesehatan berkala meliputi cek kadar gula darah, kolesterol, asam urat, dan tekanan darah.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Lokasi & Detail Alamat -->
    <section id="lokasi" class="py-24 bg-slate-100 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 space-y-6">
                <div class="w-12 h-12 rounded-xl bg-red-100 border border-red-200 flex items-center justify-center text-red-500">
                    <i class="fa-solid fa-location-dot text-xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-slate-950">Hubungi & Kunjungi Klinik Kami</h2>
                <p class="text-slate-700 text-sm leading-relaxed">
                    Kami berlokasi strategis di kawasan pedesaan yang asri agar mudah dijangkau oleh seluruh lapisan masyarakat se-Kecamatan Baturaja Barat.
                </p>
                
                <div class="space-y-4 pt-2">
                    <div class="flex gap-4">
                        <div class="text-red-500 mt-1"><i class="fa-solid fa-map-pinned"></i></div>
                        <div>
                            <h4 class="font-semibold text-slate-900 text-sm">Alamat Lengkap</h4>
                            <p class="text-slate-700 text-xs mt-1 leading-relaxed">
                                Desa Pusar, Kecamatan Baturaja Barat, Kabupaten Ogan Komering Ulu, Sumatera Selatan, Kode Pos: 32111.
                            </p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="text-red-500 mt-1"><i class="fa-solid fa-clock"></i></div>
                        <div>
                            <h4 class="font-semibold text-slate-900 text-sm">Jam Operasional</h4>
                            <p class="text-slate-700 text-xs mt-1">Senin - Sabtu: 08.00 WIB - 16.00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Google Maps Placeholder / Embed -->
            <div class="lg:col-span-7">
                <div class="w-full h-[350px] bg-slate-50 border border-slate-200 rounded-3xl overflow-hidden relative shadow-inner">
                    <!-- Silakan ganti tag 'src' iframe ini dengan link embed map resmi klinik Anda -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15923.447547164987!2d104.14000000000001!3d-4.130000000000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e399583ffffffbb%3A0xabcdef123456789!2sBaturaja%20Barat%2C%20Ogan%20Komering%20Ulu!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                        class="w-full h-full border-0 opacity-100" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-slate-100 py-8 text-center text-xs text-slate-600">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p>© 2026 Koperasi Desa Merah Putih. Semua Hak Dilindungi.</p>
            <p class="flex items-center gap-1">
                Made with <i class="fa-solid fa-heart text-red-700"></i> for Desa Pusar, OKU
            </p>
        </div>
    </footer>

</body>
</html>