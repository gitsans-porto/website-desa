<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Website Desa</title>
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
                <li><a href="{{ route('berita.index') }}" class="block px-4 py-3 hover:bg-green-700 transition duration-300 rounded-t-lg">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="/" class="text-gray-500 hover:text-green-600 transition duration-300"><i class="fas fa-home"></i></a></li>
                <li class="text-gray-400">/</li>
                <li><a href="{{ route('berita.index') }}" class="text-gray-500 hover:text-green-600 transition duration-300">Berita</a></li>
                <li class="text-gray-400">/</li>
                <li class="text-gray-700 font-medium">{{ $post->title }}</li>
            </ol>
        </nav>

        <!-- Article Header -->
        <article class="bg-white rounded-lg shadow-lg overflow-hidden">
            @if($post->image)
                <div class="relative h-96 overflow-hidden">
                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                        <div class="container mx-auto">
                            <span class="inline-block bg-green-600 px-3 py-1 rounded-full text-sm font-semibold mb-4">
                                {{ $post->created_at->format('d F Y') }}
                            </span>
                            <h1 class="text-4xl font-bold mb-2">{{ $post->title }}</h1>
                            <div class="flex items-center text-white/90">
                                <i class="fas fa-user mr-2"></i>
                                <span>{{ $post->user->name }}</span>
                                <span class="mx-3">•</span>
                                <i class="fas fa-clock mr-2"></i>
                                <span>{{ $post->created_at->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-gradient-to-r from-green-500 to-green-600 p-8 text-white">
                    <div class="container mx-auto">
                        <span class="inline-block bg-white text-green-600 px-3 py-1 rounded-full text-sm font-semibold mb-4">
                            {{ $post->created_at->format('d F Y') }}
                        </span>
                        <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>
                        <div class="flex items-center text-white/90">
                            <i class="fas fa-user mr-2"></i>
                            <span>{{ $post->user->name }}</span>
                            <span class="mx-3">•</span>
                            <i class="fas fa-clock mr-2"></i>
                            <span>{{ $post->created_at->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Article Content -->
            <div class="container mx-auto px-8 py-8">
                <div class="prose max-w-none">
                    <div class="text-gray-700 leading-relaxed text-lg">
                        {!! $post->content !!}
                    </div>
                </div>

                <!-- Article Actions -->
                <div class="border-t border-gray-200 mt-8 pt-6">
                    <div class="flex flex-wrap justify-between items-center">
                        <div class="flex space-x-4 mb-4 sm:mb-0">
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-red-500 transition duration-300">
                                <i class="far fa-heart"></i>
                                <span>Suka</span>
                            </button>
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-blue-500 transition duration-300">
                                <i class="fas fa-share-alt"></i>
                                <span>Bagikan</span>
                            </button>
                            <button class="flex items-center space-x-2 text-gray-600 hover:text-green-500 transition duration-300">
                                <i class="fas fa-print"></i>
                                <span>Cetak</span>
                            </button>
                        </div>
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-eye mr-1"></i>
                            <span>{{ rand(100, 999) }} kali dibaca</span>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Related Articles -->
        <section class="mt-12">
            <h3 class="text-2xl font-semibold text-gray-800 mb-6">Berita Lainnya</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Placeholder for related articles -->
                @php
                    $relatedPosts = \App\Models\Post::where('is_published', true)
                        ->where('id', '!=', $post->id)
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp

                @forelse($relatedPosts as $related)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300">
                    @if($related->image)
                        <img src="{{ Storage::url($related->image) }}" alt="{{ $related->title }}" class="w-full h-32 object-cover">
                    @else
                        <div class="w-full h-32 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-3xl opacity-50"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $related->title }}</h4>
                        <p class="text-sm text-gray-600 mb-2">{{ $related->created_at->format('d M Y') }}</p>
                        <a href="{{ route('berita.show', $related) }}" class="text-green-600 hover:text-green-800 text-sm font-medium">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @empty
                    <div class="col-span-3 text-center py-8">
                        <p class="text-gray-500">Belum ada berita lainnya.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Back to List -->
        <div class="text-center mt-8">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center bg-green-600 text-white px-6 py-3 rounded-md font-medium hover:bg-green-700 transition duration-300">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Daftar Berita
            </a>
        </div>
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