<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemerintahan Desa - {{ $profile->village_name ?? 'Website Desa' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-700 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">{{ $profile->village_name ?? 'Website Desa' }}</h1>
                    @if($profile && $profile->address)
                        <p class="text-green-100 mt-1">{{ $profile->address }}</p>
                    @endif
                </div>
                @auth
                    <div class="flex items-center space-x-4">
                        <span class="text-sm">{{ Auth::user()->name }}</span>
                        <a href="{{ route('admin.dashboard') }}" class="bg-green-600 hover:bg-green-800 px-4 py-2 rounded-md text-sm transition duration-300">
                            <i class="fas fa-cog"></i> Admin
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-green-600 text-white sticky top-0 z-50 shadow">
        <div class="container mx-auto px-4">
            <ul class="flex space-x-1 py-0">
                <li><a href="/" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Beranda</a></li>
                <li><a href="{{ route('profil') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Profil</a></li>
                <li><a href="{{ route('pemerintahan') }}" class="block px-4 py-3 bg-green-700 font-semibold">Pemerintahan</a></li>
                <li><a href="{{ route('berita.index') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <section class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Pemerintahan Desa</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Kenali aparatur desa yang siap melayani masyarakat dengan sepenuh hati.</p>
        </section>

        @if($apparatuses->count() > 0)
            <!-- Aparatus Grid -->
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-12">
                @foreach($apparatuses as $apparatus)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-32 flex items-center justify-center">
                        @if($apparatus->photo)
                            <img src="{{ Storage::url($apparatus->photo) }}" alt="{{ $apparatus->name }}" class="w-24 h-24 rounded-full border-4 border-white object-cover">
                        @else
                            <div class="w-24 h-24 rounded-full border-4 border-white bg-green-100 flex items-center justify-center">
                                <i class="fas fa-user text-green-600 text-3xl"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 text-center">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $apparatus->name }}</h3>
                        <p class="text-green-600 font-medium mb-2">{{ $apparatus->position }}</p>
                        <div class="w-16 h-1 bg-green-600 mx-auto mb-2"></div>
                        <div class="flex justify-center space-x-2 text-gray-500 text-sm">
                            <span class="flex items-center">
                                <i class="fas fa-sort-numeric-up mr-1"></i>
                                {{ $apparatus->order }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </section>
        @else
            <!-- No Data Message -->
            <section class="text-center py-16">
                <i class="fas fa-users text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">Belum Ada Data Aparatur</h3>
                <p class="text-gray-500">Data aparatur desa belum tersedia. Silakan hubungi administrator untuk mengisi informasi aparatur desa.</p>
            </section>
        @endif

        <!-- Struktur Organisasi Info -->
        <section class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-8 mb-12">
            <h3 class="text-2xl font-bold mb-4 text-center">Struktur Organisasi</h3>
            <p class="text-center mb-6">Aparatur desa tersusun secara hierarkis untuk memberikan pelayanan terbaik kepada masyarakat.</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <i class="fas fa-user-tie text-4xl mb-3"></i>
                    <h4 class="font-semibold mb-2">Kepala Desa</h4>
                    <p class="text-sm opacity-90">Memimpin dan mengkoordinasikan seluruh kegiatan pemerintahan desa</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-users-cog text-4xl mb-3"></i>
                    <h4 class="font-semibold mb-2">Perangkat Desa</h4>
                    <p class="text-sm opacity-90">Membantu tugas kepala desa dalam melaksanakan pemerintahan</p>
                </div>
                <div class="text-center">
                    <i class="fas fa-hands-helping text-4xl mb-3"></i>
                    <h4 class="font-semibold mb-2">Pelayanan Masyarakat</h4>
                    <p class="text-sm opacity-90">Memberikan pelayanan administrasi dan kebutuhan warga</p>
                </div>
            </div>
        </section>

        <!-- Contact Information -->
        <section class="bg-white rounded-lg shadow-md p-8">
            <h3 class="text-2xl font-semibold text-green-700 mb-6 flex items-center">
                <i class="fas fa-clock mr-2"></i> Jam Layanan
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold mb-3">Senin - Kamis</h4>
                    <p class="text-gray-700">08:00 - 15:00 WIB</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Jumat</h4>
                    <p class="text-gray-700">08:00 - 14:00 WIB</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Sabtu</h4>
                    <p class="text-gray-700">08:00 - 12:00 WIB</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-3">Minggu & Libur</h4>
                    <p class="text-gray-700">Tutup</p>
                </div>
            </div>

            @if($profile && ($profile->phone || $profile->email))
            <div class="mt-8 pt-8 border-t border-gray-200">
                <h4 class="font-semibold mb-3">Hubungi Kami</h4>
                <div class="flex flex-wrap gap-4">
                    @if($profile->phone)
                    <div class="flex items-center">
                        <i class="fas fa-phone text-green-600 mr-2"></i>
                        <span>{{ $profile->phone }}</span>
                    </div>
                    @endif
                    @if($profile->email)
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-green-600 mr-2"></i>
                        <span>{{ $profile->email }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Contact Info -->
                <div>
                    <h5 class="text-lg font-semibold mb-4">Kontak Kami</h5>
                    @if($profile)
                        @if($profile->address)
                            <p class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i>{{ $profile->address }}</p>
                        @endif
                        @if($profile->phone)
                            <p class="mb-2"><i class="fas fa-phone mr-2"></i>{{ $profile->phone }}</p>
                        @endif
                        @if($profile->email)
                            <p class="mb-2"><i class="fas fa-envelope mr-2"></i>{{ $profile->email }}</p>
                        @endif
                    @endif
                </div>

                <!-- Quick Links -->
                <div>
                    <h5 class="text-lg font-semibold mb-4">Link Cepat</h5>
                    <ul class="space-y-2">
                        <li><a href="/" class="hover:text-green-400 transition duration-300"><i class="fas fa-home mr-2"></i>Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="hover:text-green-400 transition duration-300"><i class="fas fa-info-circle mr-2"></i>Profil</a></li>
                        <li><a href="{{ route('pemerintahan') }}" class="hover:text-green-400 transition duration-300"><i class="fas fa-users mr-2"></i>Pemerintahan</a></li>
                        <li><a href="{{ route('berita.index') }}" class="hover:text-green-400 transition duration-300"><i class="fas fa-newspaper mr-2"></i>Berita</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div>
                    <h5 class="text-lg font-semibold mb-4">Ikuti Kami</h5>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-facebook text-2xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-twitter text-2xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-instagram text-2xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                            <i class="fab fa-youtube text-2xl"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center">
                <p>&copy; {{ date('Y') }} {{ $profile->village_name ?? 'Website Desa' }}. All Rights Reserved.</p>
                <p class="text-sm text-gray-400 mt-2">Dikembangkan dengan Laravel & Tailwind CSS</p>
            </div>
        </div>
    </footer>
</body>
</html>