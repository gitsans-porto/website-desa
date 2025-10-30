<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa - {{ $profile->village_name ?? 'Website Desa' }}</title>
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
                <li><a href="{{ route('profil') }}" class="block px-4 py-3 bg-green-700 font-semibold">Profil</a></li>
                <li><a href="{{ route('pemerintahan') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Pemerintahan</a></li>
                <li><a href="{{ route('berita.index') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <section class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Profil Desa</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Mengenal lebih dekat desa kami, visi, misi, dan sejarahnya.</p>
        </section>

        @if($profile)
            <!-- Visi & Misi -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-2xl font-semibold text-green-700 mb-4 flex items-center">
                        <i class="fas fa-eye mr-2"></i> Visi
                    </h3>
                    <p class="text-gray-700 leading-relaxed">{{ $profile->vision ?? 'Belum ada informasi visi.' }}</p>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-2xl font-semibold text-green-700 mb-4 flex items-center">
                        <i class="fas fa-bullseye mr-2"></i> Misi
                    </h3>
                    <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $profile->mission ?? 'Belum ada informasi misi.' }}</div>
                </div>
            </section>

            <!-- Sejarah -->
            <section class="bg-white rounded-lg shadow-md p-8 mb-12">
                <h3 class="text-2xl font-semibold text-green-700 mb-6 flex items-center">
                    <i class="fas fa-history mr-2"></i> Sejarah Desa
                </h3>
                <div class="prose max-w-none text-gray-700">
                    @if($profile->history)
                        <div class="whitespace-pre-line leading-relaxed">{{ $profile->history }}</div>
                    @else
                        <p class="text-gray-500 italic">Belum ada informasi sejarah desa.</p>
                    @endif
                </div>
            </section>

            <!-- Contact Information -->
            <section class="bg-white rounded-lg shadow-md p-8 mb-12">
                <h3 class="text-2xl font-semibold text-green-700 mb-6 flex items-center">
                    <i class="fas fa-address-card mr-2"></i> Informasi Kontak
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($profile->address)
                    <div class="flex items-start">
                        <i class="fas fa-map-marker-alt text-green-600 mt-1 mr-3 text-lg"></i>
                        <div>
                            <h4 class="font-semibold mb-1">Alamat</h4>
                            <p class="text-gray-700">{{ $profile->address }}</p>
                        </div>
                    </div>
                    @endif

                    @if($profile->phone)
                    <div class="flex items-start">
                        <i class="fas fa-phone text-green-600 mt-1 mr-3 text-lg"></i>
                        <div>
                            <h4 class="font-semibold mb-1">Telepon</h4>
                            <p class="text-gray-700">{{ $profile->phone }}</p>
                        </div>
                    </div>
                    @endif

                    @if($profile->email)
                    <div class="flex items-start">
                        <i class="fas fa-envelope text-green-600 mt-1 mr-3 text-lg"></i>
                        <div>
                            <h4 class="font-semibold mb-1">Email</h4>
                            <p class="text-gray-700">{{ $profile->email }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </section>

            <!-- Map -->
            @if($profile->map_embed_code)
            <section class="bg-white rounded-lg shadow-md p-8 mb-12">
                <h3 class="text-2xl font-semibold text-green-700 mb-6 flex items-center">
                    <i class="fas fa-map mr-2"></i> Lokasi Desa
                </h3>
                <div class="aspect-w-16 aspect-h-9">
                    <div class="w-full h-96 rounded-lg overflow-hidden">
                        {!! $profile->map_embed_code !!}
                    </div>
                </div>
            </section>
            @endif
        @else
            <!-- No Data Message -->
            <section class="text-center py-16">
                <i class="fas fa-info-circle text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">Belum Ada Data Profil</h3>
                <p class="text-gray-500">Data profil desa belum tersedia. Silakan hubungi administrator untuk mengisi informasi profil desa.</p>
            </section>
        @endif

        <!-- Call to Action -->
        <section class="text-center bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-8">
            <h3 class="text-2xl font-bold mb-4">Ingin Tahu Lebih Banyak?</h3>
            <p class="mb-6">Jelajahi informasi lainnya tentang desa kami.</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('pemerintahan') }}" class="bg-white text-green-600 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition duration-300">
                    <i class="fas fa-users mr-2"></i>Pemerintahan
                </a>
                <a href="{{ route('berita.index') }}" class="bg-white text-green-600 px-6 py-3 rounded-md font-medium hover:bg-gray-100 transition duration-300">
                    <i class="fas fa-newspaper mr-2"></i>Berita Terkini
                </a>
            </div>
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