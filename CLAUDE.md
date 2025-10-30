1.  **Halaman Publik:** Yang dilihat oleh pengunjung (warga desa, masyarakat umum). Menampilkan informasi profil desa, berita, pemerintahan desa, dll.
2.  **Halaman Admin:** Area tersembunyi yang hanya bisa diakses oleh admin untuk mengelola semua konten di halaman publik.

Kita akan membangunnya dari nol dengan fitur-fitur modern.

---

### **Rencana Pembangunan Website**

*   **Backend:** Laravel 10
*   **Frontend:** Blade Template + Tailwind CSS (untuk styling yang modern dan cepat)
*   **Autentikasi:** Laravel Breeze (untuk sistem login admin yang simpel dan aman)
*   **Database:** MySQL

### **Langkah 2

Buka file `.env` di root proyek dan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=website-desa
DB_USERNAME=root
DB_PASSWORD=
```

---

### **Langkah 3: Instalasi Autentikasi dengan Laravel Breeze**

Laravel Breeze akan memberikan kita sistem login, registrasi, dan dashboard admin dengan cepat.

1.  **Install Breeze:**
    ```bash
    composer require laravel/breeze --dev
    ```

2.  **Install Breeze dengan Blade dan Tailwind:**
    ```bash
    php artisan breeze:install blade
    ```

3.  **Kompilasi Aset Frontend:**
    ```bash
    npm install
    npm run dev
    ```

4.  **Jalankan Migrasi Database:**
    Perintah ini akan membuat tabel-tabel yang diperlukan, termasuk tabel `users` untuk login.
    ```bash
    php artisan migrate
    ```

Sekarang, jalankan server development:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8001` di browser. Anda akan melihat halaman utama Laravel. Buka `http://127.0.0.1:8000/register` untuk membuat akun admin pertama Anda.

---

### **Langkah 4: Membuat Struktur Database untuk Konten Desa**

Kita perlu beberapa tabel untuk menyimpan data profil desa. Mari kita buat model dan migrasinya.

#### **A. Profil Desa (Statis)**

Kita akan buat satu tabel untuk menyimpan informasi umum desa yang bisa diedit.

```bash
php artisan make:model VillageProfile -m
```

Buka file migrasi yang baru dibuat di `database/migrations/xxxx_xx_xx_xxxxxx_create_village_profiles_table.php` dan edit isinya:

```php
// ... di dalam fungsi up()
Schema::create('village_profiles', function (Blueprint $table) {
    $table->id();
    $table->string('village_name');
    $table->text('vision')->nullable();
    $table->text('mission')->nullable();
    $table->longText('history')->nullable();
    $table->string('address')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->nullable();
    $table->string('map_embed_code')->nullable(); // Untuk menyimpan kode embed Google Maps
    $table->timestamps();
});
```

#### **B. Berita/Artikel**

```bash
php artisan make:model Post -m
```

Edit file migrasi `database/migrations/xxxx_xx_xx_xxxxxx_create_posts_table.php`:

```php
// ... di dalam fungsi up()
Schema::create('posts', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->string('slug')->unique(); // URL yang ramah SEO
    $table->longText('content');
    $table->string('image')->nullable(); // Path ke gambar
    $table->boolean('is_published')->default(false);
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang membuat berita
    $table->timestamps();
});
```

#### **C. Aparatur Desa**

```bash
php artisan make:model Apparatus -m
```

Edit file migrasi `database/migrations/xxxx_xx_xx_xxxxxx_create_apparatuses_table.php`:

```php
// ... di dalam fungsi up()
Schema::create('apparatuses', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('position'); // Jabatan, e.g., Kepala Desa
    $table->string('photo')->nullable();
    $table->integer('order')->default(0); // Untuk mengurutkan tampilan
    $table->timestamps();
});
```

#### **D. Jalankan Migrasi Baru**

Setelah semua file migrasi diedit, jalankan perintah berikut untuk membuat tabel-tabel tersebut di database:

```bash
php artisan migrate
```

---

### **Langkah 5: Membangun Halaman Admin**

Sekarang kita akan membuat rute, controller, dan view untuk halaman admin.

#### **A. Membuat Controller Admin**

```bash
php artisan make:controller Admin/VillageProfileController --resource
php artisan make:controller Admin/PostController --resource
php artisan make:controller Admin/ApparatusController --resource
```

#### **B. Membuat Rute Admin**

Buka file `routes/web.php` dan tambahkan rute untuk admin. Kita gunakan prefix `admin` dan middleware `auth` agar hanya yang sudah login yang bisa mengakses.

```php
// routes/web.php

use App\Http\Controllers\Admin\VillageProfileController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ApparatusController;

// ... rute auth dari breeze

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Village Profile (karena cuma satu, kita buat sederhana)
    Route::get('/village-profile', [VillageProfileController::class, 'edit'])->name('village-profile.edit');
    Route::put('/village-profile', [VillageProfileController::class, 'update'])->name('village-profile.update');

    // Posts (Berita)
    Route::resource('/posts', PostController::class);

    // Apparatuses (Aparatur)
    Route::resource('/apparatuses', ApparatusController::class);
});
```

#### **C. Mengisi Controller Admin**

**1. `VillageProfileController`**

Karena data profil desa hanya satu baris, kita akan buat logika untuk mengambil data pertama atau membuat baru jika belum ada.

```php
// app/Http/Controllers/Admin/VillageProfileController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class VillageProfileController extends Controller
{
    public function edit()
    {
        $profile = VillageProfile::firstOrNew();
        return view('admin.village-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = VillageProfile::firstOrCreate([]);
        $data = $request->validate([
            'village_name' => 'required|string|max:255',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'history' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'map_embed_code' => 'nullable|string',
        ]);

        $profile->update($data);
        return redirect()->route('admin.village-profile.edit')->with('success', 'Profil Desa berhasil diperbarui!');
    }
}
```

**2. `PostController` (untuk Berita)**

```php
// app/Http/Controllers/Admin/PostController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_published' => 'required|boolean',
        ]);

        $data['slug'] = Str::slug($request->title);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);
        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    // ... lanjutkan dengan method edit(), update(), dan destroy() ...
    // Logikanya mirip dengan create() dan store()
}
```

**3. `ApparatusController` (untuk Aparatur)**

Logikanya mirip dengan `PostController`, Anda bisa mengimplementasikan method `index`, `create`, `store`, `edit`, `update`, dan `destroy`.

#### **D. Membuat View Admin**

Buat folder baru di `resources/views/admin`. Di dalamnya, buat subfolder lagi: `village-profile`, `posts`, `apparatuses`.

**Contoh: `resources/views/admin/village-profile/edit.blade.php`**

```html
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Ubah Profil Desa</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.village-profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Nama Desa -->
                        <div class="row mb-3">
                            <label for="village_name" class="col-md-4 col-form-label text-md-end">Nama Desa</label>
                            <div class="col-md-6">
                                <input id="village_name" type="text" class="form-control @error('village_name') is-invalid @enderror" name="village_name" value="{{ old('village_name', $profile->village_name) }}" required autofocus>
                                @error('village_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Visi -->
                        <div class="row mb-3">
                            <label for="vision" class="col-md-4 col-form-label text-md-end">Visi</label>
                            <div class="col-md-6">
                                <textarea id="vision" class="form-control @error('vision') is-invalid @enderror" name="vision" rows="3">{{ old('vision', $profile->vision) }}</textarea>
                                @error('vision')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- ... tambahkan field lainnya seperti Misi, Sejarah, dll ... -->

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
```

Anda perlu membuat view serupa untuk `posts/index.blade.php`, `posts/create.blade.php`, dan lainnya.

---

### **Langkah 6: Membangun Halaman Publik (Website Profil Desa)**

Sekarang kita buat bagian yang dilihat oleh pengunjung.

#### **A. Membuat Controller Publik**

```bash
php artisan make:controller HomeController
php artisan make:controller PostController --invokable  // Kita butuh satu method untuk menampilkan detail
```

#### **B. Membuat Rute Publik**

Tambahkan rute berikut di `routes/web.php` (di luar grup middleware `auth`).

```php
// routes/web.php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController as PublicPostController;

// Halaman Utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Berita
Route::get('/berita', [HomeController::class, 'berita'])->name('berita.index');
Route::get('/berita/{post:slug}', [PublicPostController::class, '__invoke'])->name('berita.show');

// Halaman Profil (Visi Misi, Sejarah, dll)
Route::get('/profil', [HomeController::class, 'profil'])->name('profil');

// Halaman Pemerintahan
Route::get('/pemerintahan', [HomeController::class, 'pemerintahan'])->name('pemerintahan');
```

#### **C. Mengisi Controller Publik**

**1. `HomeController`**

```php
// app/Http/Controllers/HomeController.php
namespace App\Http\Controllers;

use App\Models\VillageProfile;
use App\Models\Post;
use App\Models\Apparatus;

class HomeController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        $latestNews = Post::where('is_published', true)->latest()->take(3)->get();
        return view('home', compact('profile', 'latestNews'));
    }

    public function berita()
    {
        $posts = Post::where('is_published', true)->latest()->paginate(6);
        return view('berita.index', compact('posts'));
    }

    public function profil()
    {
        $profile = VillageProfile::first();
        return view('profil', compact('profile'));
    }

    public function pemerintahan()
    {
        $apparatuses = Apparatus::orderBy('order')->get();
        return view('pemerintahan', compact('apparatuses'));
    }
}
```

**2. `PostController` (Publik)**

```php
// app/Http/Controllers/PostController.php
namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    public function __invoke(Post $post)
    {
        // Pastikan post yang diakses sudah dipublikasi
        if (!$post->is_published) {
            abort(404);
        }
        return view('berita.show', compact('post'));
    }
}
```

#### **D. Membuat View Publik**

Buat file-file view baru di `resources/views/`.

**Contoh: `resources/views/home.blade.php`**

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profile->village_name ?? 'Website Desa' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-700 text-white shadow">
        <div class="container mx-auto px-4 py-4">
            <h1 class="text-2xl font-bold">{{ $profile->village_name ?? 'Nama Desa' }}</h1>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="bg-green-600 text-white">
        <div class="container mx-auto px-4">
            <ul class="flex space-x-6 py-3">
                <li><a href="/" class="hover:bg-green-700 px-3 py-1 rounded">Beranda</a></li>
                <li><a href="{{ route('profil') }}" class="hover:bg-green-700 px-3 py-1 rounded">Profil</a></li>
                <li><a href="{{ route('pemerintahan') }}" class="hover:bg-green-700 px-3 py-1 rounded">Pemerintahan</a></li>
                <li><a href="{{ route('berita.index') }}" class="hover:bg-green-700 px-3 py-1 rounded">Berita</a></li>
            </ul>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        @if($profile)
        <section class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-800 mb-4">Selamat Datang di Desa {{ $profile->village_name }}</h2>
            <p class="text-lg text-gray-600">{{ $profile->address }}</p>
        </section>
        @endif

        <!-- Berita Terkini -->
        <section>
            <h3 class="text-2xl font-semibold text-gray-800 mb-6">Berita Terkini</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($latestNews as $news)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    @if($news->image)
                        <img src="{{ Storage::url($news->image) }}" alt="{{ $news->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-4">
                        <h4 class="font-bold text-lg mb-2">{{ $news->title }}</h4>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit(strip_tags($news->content), 100) }}</p>
                        <a href="{{ route('berita.show', $news) }}" class="text-blue-600 hover:underline">Baca Selengkapnya &rarr;</a>
                    </div>
                </div>
                @empty
                    <p>Belum ada berita.</p>
                @endforelse
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-6">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} {{ $profile->village_name ?? 'Website Desa' }}. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
```

Anda perlu membuat view lainnya seperti `profil.blade.php`, `pemerintahan.blade.php`, `berita/index.blade.php`, dan `berita/show.blade.php` dengan mengambil data yang sudah disediakan oleh controller.

---

### **Langkah 7: Finishing dan Pengembangan Lebih Lanjut**

1.  **Link ke Admin:** Tambahkan link ke dashboard admin di bagian footer atau header, mungkin dengan icon kecil, yang hanya muncul jika user sudah login.
    ```html
    @auth
        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Admin Panel</a>
    @endauth
    ```

2.  **Upload Gambar:** Pastikan Anda membuat symbolic link dari `public/storage` ke `storage/app/public` agar gambar bisa diakses.
    ```bash
    php artisan storage:link
    ```

3.  **Styling:** Gunakan kreativitas Anda dengan Tailwind CSS untuk membuat tampilan yang lebih menarik dan sesuai dengan identitas desa.