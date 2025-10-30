<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Desa - Website Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-700 text-white shadow-lg">
        <div class="container mx-auto px-4 py-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Website Desa</h1>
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
                <li><a href="{{ route('berita.index') }}" class="block px-4 py-3 bg-green-700 font-semibold">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Page Header -->
        <section class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Berita Desa</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Dapatkan informasi terkini seputar kegiatan dan pengumuman desa kami.</p>
        </section>

        @if($posts->count() > 0)
            <!-- News Grid -->
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($posts as $post)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    @if($post->image)
                        <div class="relative h-48 overflow-hidden">
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $post->created_at->format('d M Y') }}
                            </div>
                        </div>
                    @else
                        <div class="relative h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-5xl opacity-50"></i>
                            <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $post->created_at->format('d M Y') }}
                            </div>
                        </div>
                    @endif

                    <div class="p-6">
                        <h3 class="font-bold text-xl mb-3 text-gray-800 hover:text-green-600 transition duration-300">
                            <a href="{{ route('berita.show', $post) }}">{{ $post->title }}</a>
                        </h3>
                        <div class="flex items-center text-sm text-gray-500 mb-3">
                            <i class="fas fa-user mr-1"></i>
                            <span>{{ $post->user->name }}</span>
                            <span class="mx-2">•</span>
                            <i class="fas fa-clock mr-1"></i>
                            <span>{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ \Illuminate\Support\Str::limit(strip_tags($post->content), 150) }}</p>
                        <div class="flex justify-between items-center">
                            <a href="{{ route('berita.show', $post) }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium transition duration-300">
                                Baca Selengkapnya
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                            <div class="flex space-x-2 text-gray-400">
                                <button class="hover:text-red-500 transition duration-300">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="hover:text-blue-500 transition duration-300">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
                @endforeach
            </section>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $posts->links() }}
            </div>
        @else
            <!-- No Data Message -->
            <section class="text-center py-16">
                <i class="fas fa-newspaper text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-600 mb-2">Belum Ada Berita</h3>
                <p class="text-gray-500">Belum ada berita tersedia saat ini. Silakan kembali lagi nanti untuk informasi terkini.</p>
                <a href="/" class="inline-block mt-6 bg-green-600 text-white px-6 py-3 rounded-md font-medium hover:bg-green-700 transition duration-300">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
            </section>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Contact Info -->
                <div>
                    <h5 class="text-lg font-semibold mb-4">Kontak Kami</h5>
                    <p class="mb-2"><i class="fas fa-map-marker-alt mr-2"></i>Alamat Desa</p>
                    <p class="mb-2"><i class="fas fa-phone mr-2"></i>Telepon: (021) 1234-5678</p>
                    <p class="mb-2"><i class="fas fa-envelope mr-2"></i>Email: info@desa.example.com</p>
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
                <p>&copy; {{ date('Y') }} Website Desa. All Rights Reserved.</p>
                <p class="text-sm text-gray-400 mt-2">Dikembangkan dengan Laravel & Tailwind CSS</p>
            </div>
        </div>
    </footer>
</body>
</html>