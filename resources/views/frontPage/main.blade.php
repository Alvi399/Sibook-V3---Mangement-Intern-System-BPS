<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Magistra - Bergabunglah dengan Tim Kami</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" />
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#2563EB",
                        secondary: "#F0F9FF",
                        accent: "#FB923C",
                        success: "#22C55E",
                    },
                    borderRadius: {
                        none: "0px",
                        sm: "4px",
                        DEFAULT: "8px",
                        md: "12px",
                        lg: "16px",
                        xl: "20px",
                        "2xl": "24px",
                        "3xl": "32px",
                        full: "9999px",
                        button: "8px",
                    },
                },
            },
        };
    </script>
</head>

<body class="bg-white">
    <!-- Header -->
    <header class="relative overflow-hidden h-[100] md:h-[90vh]">
        <img src="{{ asset('images/hero.jpg') }}" alt="Program Magang" class="w-full h-full object-cover object-top" />
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>

        <!-- Logo kiri -->
        <div class="absolute top-4 left-4">
            <div class="text-white font-['Pacifico'] text-xl">MAGISTRA</div>
        </div>

        <!-- Login/Register atau Dashboard kanan -->
        <div class="absolute top-4 right-4 flex space-x-3 z-30">
            @guest
                <a href="/login"
                    class="px-4 py-2 bg-white text-black rounded-lg text-sm font-semibold hover:bg-gray-200 transition">
                    Login
                </a>
                <a href="/register"
                    class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                    Register
                </a>
            @endguest

            @auth
                <a href="/home"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition">
                    Dashboard
                </a>
            @endauth
        </div>

        <!-- Hero Text Tengah -->
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="text-center text-white">
                <h1 class="lg:text-4xl sm:text-2xl font-bold mb-2">MAGISTRA BPS Kota Surabaya</h1>
                <p class="lg:text-lg sm:text-sm opacity-90">Wujudkan Karir Impianmu Bersama Kami</p>
            </div>
        </div>
    </header>
    <!-- Testimoni -->
    {{-- <section class="px-4 py-8">
        <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">
            Testimoni Peserta
        </h2>
        <div class="overflow-x-auto pb-4" id="testimonial-container">
            <div class="flex space-x-4 w-max">
                <div class="bg-white rounded-lg p-4 shadow-sm border w-72 flex-shrink-0">
                    <div class="flex items-center mb-3">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20young%20Indonesian%20female%20university%20student%2C%20friendly%20smile%2C%20business%20casual%20attire%2C%20clean%20studio%20lighting%2C%20corporate%20intern%20portrait%20style%2C%20high%20quality%20photography&width=48&height=48&seq=student1&orientation=squarish"
                            alt="Sari Dewi" class="w-12 h-12 rounded-full object-cover mr-3" />
                        <div>
                            <h3 class="font-medium text-sm">Sari Dewi Lestari</h3>
                            <p class="text-xs text-gray-600">Universitas Indonesia</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mb-3">
                        "Program magang di sini memberikan pengalaman yang sangat
                        berharga. Tim yang supportif dan project yang challenging membuat
                        saya berkembang pesat."
                    </p>
                    <div class="flex text-yellow-400">
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-sm border w-72 flex-shrink-0">
                    <div class="flex items-center mb-3">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20young%20Indonesian%20male%20university%20student%2C%20confident%20expression%2C%20smart%20casual%20shirt%2C%20modern%20office%20background%2C%20corporate%20intern%20portrait%20style%2C%20natural%20lighting&width=48&height=48&seq=student2&orientation=squarish"
                            alt="Ahmad Rizki" class="w-12 h-12 rounded-full object-cover mr-3" />
                        <div>
                            <h3 class="font-medium text-sm">Ahmad Rizki Pratama</h3>
                            <p class="text-xs text-gray-600">Institut Teknologi Bandung</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mb-3">
                        "Selama 6 bulan magang, saya mendapat exposure ke berbagai
                        teknologi terbaru. Mentor yang berpengalaman selalu siap
                        membantu."
                    </p>
                    <div class="flex text-yellow-400">
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-sm border w-72 flex-shrink-0">
                    <div class="flex items-center mb-3">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20young%20Indonesian%20female%20university%20student%2C%20warm%20smile%2C%20professional%20blouse%2C%20clean%20background%2C%20corporate%20intern%20portrait%20style%2C%20soft%20lighting&width=48&height=48&seq=student3&orientation=squarish"
                            alt="Maya Sari" class="w-12 h-12 rounded-full object-cover mr-3" />
                        <div>
                            <h3 class="font-medium text-sm">Maya Sari Indah</h3>
                            <p class="text-xs text-gray-600">Universitas Gadjah Mada</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mb-3">
                        "Lingkungan kerja yang dinamis dan kolaboratif. Saya belajar
                        banyak tentang industri dan networking dengan profesional
                        berpengalaman."
                    </p>
                    <div class="flex text-yellow-400">
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-line text-sm"></i>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-4 shadow-sm border w-72 flex-shrink-0">
                    <div class="flex items-center mb-3">
                        <img src="https://readdy.ai/api/search-image?query=Professional%20headshot%20of%20young%20Indonesian%20male%20university%20student%2C%20friendly%20demeanor%2C%20casual%20button%20shirt%2C%20modern%20office%20setting%2C%20corporate%20intern%20portrait%20style%2C%20professional%20lighting&width=48&height=48&seq=student4&orientation=squarish"
                            alt="Budi Santoso" class="w-12 h-12 rounded-full object-cover mr-3" />
                        <div>
                            <h3 class="font-medium text-sm">Budi Santoso</h3>
                            <p class="text-xs text-gray-600">Universitas Bina Nusantara</p>
                        </div>
                    </div>
                    <p class="text-sm text-gray-700 mb-3">
                        "Program magang terbaik yang pernah saya ikuti. Real project
                        experience dan mentorship yang berkualitas membuat skill saya
                        meningkat drastis."
                    </p>
                    <div class="flex text-yellow-400">
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                        <i class="ri-star-fill text-sm"></i>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Kegiatan Magang -->
    <section class="px-4 py-8 bg-white">
        <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">
            Kegiatan Magang
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Perencanaan -->
            <div class="bg-secondary rounded-lg p-4 hover:shadow-lg transition-all cursor-pointer"
                onclick="showActivityDetail('collection')">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-primary/10 rounded-full">
                        <i class="ri-database-2-line text-primary text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-sm mb-1">Perencanaan</h3>
                        <p class="text-xs text-gray-600">
                            Menyusun rencana dan desain
                        </p>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden mt-3 activity-detail" id="collection-detail">
                    <div class="bg-white rounded p-3 text-xs space-y-2 mb-3">
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Identifikasi kebutuhan data pengguna
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Menyusun metodologi dan instrumen
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Menetapkan jadwal serta sumber daya
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <img src="https://source.unsplash.com/300x200/?teamwork,office" alt="Perencanaan 1" class="rounded object-cover w-full h-28" />
                        <img src="https://source.unsplash.com/300x200/?meeting,office" alt="Perencanaan 2" class="rounded object-cover w-full h-28" />
                    </div>
                </div>
            </div>
            <!-- Pengumpulan -->
            <div class="bg-secondary rounded-lg p-4 hover:shadow-lg transition-all cursor-pointer"
                onclick="showActivityDetail('processing')">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-accent/10 rounded-full">
                        <i class="ri-settings-3-line text-accent text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-sm mb-1">Pengumpulan</h3>
                        <p class="text-xs text-gray-600">
                            Mengumpulkan data dari sumber
                        </p>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden mt-3 activity-detail" id="processing-detail">
                    <div class="bg-white rounded p-3 text-xs space-y-2 mb-3">
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Pembelajaran teknik web scraping modern
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Pengalaman survei lapangan langsung
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Validasi dan verifikasi data
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <img src="https://source.unsplash.com/300x200/?survey,data" alt="Pengumpulan 1" class="rounded object-cover w-full h-28" />
                        <img src="https://source.unsplash.com/300x200/?fieldwork,collect" alt="Pengumpulan 2" class="rounded object-cover w-full h-28" />
                    </div>
                </div>
            </div>
            <!-- Proses -->
            <div class="bg-secondary rounded-lg p-4 hover:shadow-lg transition-all cursor-pointer"
                onclick="showActivityDetail('evaluation')">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-success/10 rounded-full">
                        <i class="ri-line-chart-line text-success text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-sm mb-1">Proses</h3>
                        <p class="text-xs text-gray-600">
                            Mengolah, membersihkan, validasi data
                        </p>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden mt-3 activity-detail" id="evaluation-detail">
                    <div class="bg-white rounded p-3 text-xs space-y-2 mb-3">
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Pembersihan dan pengolahan data mentah
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Transformasi ke format analisis
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Pengecekan kualitas serta konsistensi
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <img src="https://source.unsplash.com/300x200/?data,analysis" alt="Proses 1" class="rounded object-cover w-full h-28" />
                        <img src="https://source.unsplash.com/300x200/?computer,cleaning" alt="Proses 2" class="rounded object-cover w-full h-28" />
                    </div>
                </div>
            </div>
            <!-- Penyebarluasan -->
            <div class="bg-secondary rounded-lg p-4 hover:shadow-lg transition-all cursor-pointer"
                onclick="showActivityDetail('dissemination')">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-primary/10 rounded-full">
                        <i class="ri-broadcast-line text-primary text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-sm mb-1">Penyebarluasan</h3>
                        <p class="text-xs text-gray-600">
                            Mempublikasikan hasil ke masyarakat
                        </p>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden mt-3 activity-detail" id="dissemination-detail">
                    <div class="bg-white rounded p-3 text-xs space-y-2 mb-3">
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Penyusunan laporan dan visualisasi
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Publikasi melalui media resmi
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Penyampaian hasil ke pemangku kepentingan
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <img src="https://source.unsplash.com/300x200/?presentation,report" alt="Penyebarluasan 1" class="rounded object-cover w-full h-28" />
                        <img src="https://source.unsplash.com/300x200/?public,media" alt="Penyebarluasan 2" class="rounded object-cover w-full h-28" />
                    </div>
                </div>
            </div>
        </div>
        <!-- Kegiatan Lainnya -->
        <div class="mt-6">
            <div class="bg-secondary rounded-lg p-4 hover:shadow-lg transition-all cursor-pointer"
                onclick="showActivityDetail('others')">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 flex items-center justify-center bg-primary/10 rounded-full">
                        <i class="ri-archive-line text-primary text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-medium text-sm mb-1">Kegiatan Lainnya</h3>
                        <p class="text-xs text-gray-600">
                            Kegiatan mahasiswa magang yang lain
                        </p>
                    </div>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden mt-3 activity-detail" id="others-detail">
                    <div class="bg-white rounded p-3 text-xs space-y-2 mb-3">
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Pembuatan infografis dan videografis
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Kegiatan `One Week, One Juz Al-Quran` bagi yang beragama Islam
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Apel pagi setiap hari senin
                        </p>
                        <p class="flex items-center">
                            <i class="ri-checkbox-circle-line text-success mr-2"></i>Senam bersama setiap hari jumat
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <img src="https://source.unsplash.com/300x200/?infographic,design" alt="Kegiatan Lainnya 1" class="rounded object-cover w-full h-28" />
                        <img src="https://source.unsplash.com/300x200/?team,activity" alt="Kegiatan Lainnya 2" class="rounded object-cover w-full h-28" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 py-8 bg-secondary">
        <div class="text-center mb-6">
            <h2 class="text-xl font-bold text-gray-800 mb-2">
                Partner Instansi
            </h2>
        </div>
        <div class="relative overflow-hidden">
            <div id="partner-slider" class="flex gap-4 animate-partner-slide">
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/ub.png') }}" alt="UB"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Brawijaya</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/its.png') }}" alt="ITS"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Institut Teknologi Sepuluh November</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/unair.png') }}" alt="UNAIR"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Airlangga</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/unesa.png') }}" alt="UNESA"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Negeri Surabaya</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/untag.png') }}" alt="untag"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas 17 Agustus 1945</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/stis.png') }}" alt="STIS"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Politeknik Statistika STIS</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/polije.png') }}" alt="Polije"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Politeknik Negeri Jember</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/upn.png') }}" alt="UPNVJT"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Pembangunan Negeri "Veteran" Jawa Timur</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/telkom.png') }}" alt="telkom"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Telkom</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/uinsa.png') }}" alt="uinsa"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Islam Negeri Sunan Ampel Surabaya</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/ubhaya.png') }}" alt="ubhaya"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Bhayangkara Surabaya</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/truno.png') }}" alt="trunojoyo"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Trunojoyo Madura</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/smkktt.png') }}" alt="smkktt"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">SMK Ketintang Negeri Surabaya</p>
                </div>
                <!-- Duplicate for infinite effect -->
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/ub.png') }}" alt="UB"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Brawijaya</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/its.png') }}" alt="ITS"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Institut Teknologi Sepuluh November</p>
                </div>
                <div class="bg-white rounded-lg p-4 text-center shadow-sm w-40 flex-shrink-0">
                    <img src="{{ asset('images/unair.png') }}" alt="UNAIR"
                        class="w-12 h-12 mx-auto mb-2 rounded object-cover" />
                    <p class="text-xs font-medium">Universitas Airlangga</p>
                </div>
                <!-- ...repeat as needed for smooth loop -->
            </div>
        </div>
        <style>
        @keyframes partner-slide {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-partner-slide {
            animation: partner-slide 30s linear infinite;
            width: max-content;
        }
        </style>
    </section>
    <!-- Footer -->
    <footer class="px-4 py-8 bg-gray-50">
        <div class="text-center mb-6">
            <p class="text-sm text-gray-600 mb-4">Punya pertanyaan? Hubungi kami</p>
            <div class="flex justify-center space-x-6 mb-4">
                <a href="https://www.instagram.com/bpskotasurabaya/" class="cursor-pointer">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <i class="ri-instagram-line text-gray-600 text-xl"></i>
                    </div>
                </a>
                <a href="#" class="cursor-pointer">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <i class="ri-whatsapp-line text-gray-600 text-xl"></i>
                    </div>
                </a>
                <a href="#" class="cursor-pointer">
                    <div class="w-10 h-10 flex items-center justify-center">
                        <i class="ri-mail-line text-gray-600 text-xl"></i>
                    </div>
                </a>
            </div>
            <div class="text-xs text-gray-500 space-y-1">
                <p>Alamat: Jl. Ahmad Yani No.152E, Gayungan, Kec. Gayungan, Surabaya, Jawa Timur 60235</p>
                <p>Telepon: 0318296692</p>
                <p>© {{ date('Y') }} Badan Pusat Statistik Kota Surabaya. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script id="counter-animation">
        document.addEventListener("DOMContentLoaded", function() {
            const counter = document.getElementById("counter");
            const target = 523;
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.textContent = Math.floor(current);
            }, 20);
        });
    </script>
    <script id="smooth-scroll">
        document.addEventListener("DOMContentLoaded", function() {
            const container = document.getElementById("testimonial-container");
            let isDown = false;
            let startX;
            let scrollLeft;
            container.addEventListener("mousedown", (e) => {
                isDown = true;
                startX = e.pageX - container.offsetLeft;
                scrollLeft = container.scrollLeft;
            });
            container.addEventListener("mouseleave", () => {
                isDown = false;
            });
            container.addEventListener("mouseup", () => {
                isDown = false;
            });
            container.addEventListener("mousemove", (e) => {
                if (!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const walk = (x - startX) * 2;
                container.scrollLeft = scrollLeft - walk;
            });
        });
    </script>
    <script id="activity-interactions">
        document.addEventListener("DOMContentLoaded", function() {
            let currentOpenDetail = null;
            window.showActivityDetail = function(id) {
                const detailElement = document.getElementById(`${id}-detail`);
                const arrowIcon =
                    detailElement.parentElement.parentElement.querySelector(
                        ".ri-arrow-down-s-line"
                    );
                if (currentOpenDetail && currentOpenDetail !== detailElement) {
                    currentOpenDetail.classList.add("hidden");
                    currentOpenDetail.parentElement.parentElement.querySelector(
                        ".ri-arrow-down-s-line"
                    ).style.transform = "rotate(0deg)";
                }
                if (detailElement.classList.contains("hidden")) {
                    detailElement.classList.remove("hidden");
                    arrowIcon.style.transform = "rotate(180deg)";
                    currentOpenDetail = detailElement;
                } else {
                    detailElement.classList.add("hidden");
                    arrowIcon.style.transform = "rotate(0deg)";
                    currentOpenDetail = null;
                }
            };
        });
    </script>
    <script id="button-interactions">
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll("button");
            buttons.forEach((button) => {
                button.addEventListener("click", function() {
                    if (
                        this.textContent.includes("Daftar") ||
                        this.textContent.includes("Apply")
                    ) {
                        const modal = document.createElement("div");
                        modal.className =
                            "fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50";
                        modal.innerHTML = `
<div class="bg-white rounded-lg p-6 m-4 max-w-sm w-full">
<div class="text-center">
<div class="w-12 h-12 flex items-center justify-center mx-auto mb-4">
<i class="ri-check-line text-green-500 text-2xl"></i>
</div>
<h3 class="text-lg font-bold mb-2">Terima Kasih!</h3>
<p class="text-sm text-gray-600 mb-4">Kami akan menghubungi Anda segera untuk proses selanjutnya.</p>
<button class="bg-primary text-white px-6 py-2 !rounded-button cursor-pointer" onclick="this.closest('.fixed').remove()">
Tutup
</button>
</div>
</div>
`;
                        document.body.appendChild(modal);
                    }
                });
            });
        });
    </script>
</body>

</html>
