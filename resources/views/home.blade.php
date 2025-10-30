<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->village_name ?? 'Website Desa' }}</title>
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
                <li><a href="{{ route('pemerintahan') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Pemerintahan</a></li>
                <li><a href="{{ route('berita.index') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        @if($profile)
        <section class="text-center mb-12 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-8 shadow-lg">
            <h2 class="text-4xl font-bold mb-4">Selamat Datang di Desa {{ $profile->village_name }}</h2>
            @if($profile->vision)
                <p class="text-lg max-w-3xl mx-auto italic">"{{ $profile->vision }}"</p>
            @endif
            @if($profile->address)
                <p class="mt-4"><i class="fas fa-map-marker-alt"></i> {{ $profile->address }}</p>
            @endif
        </section>
        @else
        <section class="text-center mb-12 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg p-8 shadow-lg">
            <h2 class="text-4xl font-bold mb-4">Selamat Datang di Website Desa</h2>
            <p class="text-lg max-w-3xl mx-auto">Situs informasi resmi Desa</p>
        </section>
        @endif

        <!-- Berita Terkini -->
        <section class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-newspaper text-green-600 mr-2"></i>
                    Berita Terkini
                </h3>
                <a href="{{ route('berita.index') }}" class="text-green-600 hover:text-green-800 font-medium">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($latestNews as $news)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    @if($news->image)
                        <img src="{{ Storage::url($news->image) }}" alt="{{ $news->title }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400 text-4xl"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <h4 class="font-bold text-lg mb-2 text-gray-800">{{ $news->title }}</h4>
                        <p class="text-gray-600 text-sm mb-4">{{ \Illuminate\Support\Str::limit(strip_tags($news->content), 100) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">
                                <i class="fas fa-calendar"></i> {{ $news->created_at->format('d M Y') }}
                            </span>
                            <a href="{{ route('berita.show', $news) }}" class="text-green-600 hover:text-green-800 font-medium text-sm">
                                Baca Selengkapnya <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                    <div class="col-span-3 text-center py-8">
                        <i class="fas fa-newspaper text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500">Belum ada berita tersedia</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Quick Links -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition duration-300 text-center">
                <i class="fas fa-info-circle text-green-600 text-4xl mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Profil Desa</h4>
                <p class="text-gray-600 mb-4">Informasi lengkap mengenai visi, misi, dan sejarah desa kami.</p>
                <a href="{{ route('profil') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300">
                    Selengkapnya
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition duration-300 text-center">
                <i class="fas fa-users text-green-600 text-4xl mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Pemerintahan</h4>
                <p class="text-gray-600 mb-4">Kenali aparatur desa yang melayani masyarakat.</p>
                <a href="{{ route('pemerintahan') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300">
                    Selengkapnya
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-xl transition duration-300 text-center">
                <i class="fas fa-newspaper text-green-600 text-4xl mb-4"></i>
                <h4 class="text-xl font-semibold mb-2">Berita Desa</h4>
                <p class="text-gray-600 mb-4">Dapatkan informasi terkini seputar kegiatan desa.</p>
                <a href="{{ route('berita.index') }}" class="inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition duration-300">
                    Selengkapnya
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