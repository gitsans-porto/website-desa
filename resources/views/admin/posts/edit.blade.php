@extends('layouts.app')

@section('title', 'Edit Berita')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Edit Berita: {{ $post->title }}</h4>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Judul -->
                        <div class="row mb-3">
                            <label for="title" class="col-md-3 col-form-label">Judul Berita</label>
                            <div class="col-md-9">
                                <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $post->title) }}" required autofocus>
                                @error('title')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Gambar Lama -->
                        @if($post->image)
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Gambar Saat Ini</label>
                            <div class="col-md-9">
                                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        </div>
                        @endif

                        <!-- Gambar Baru -->
                        <div class="row mb-3">
                            <label for="image" class="col-md-3 col-form-label">Ganti Gambar</label>
                            <div class="col-md-9">
                                <input id="image" type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Format: JPEG, PNG, JPG, GIF. Maks: 2MB</small>
                                @error('image')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Konten -->
                        <div class="row mb-3">
                            <label for="content" class="col-md-3 col-form-label">Konten Berita</label>
                            <div class="col-md-9">
                                <textarea id="content" class="form-control @error('content') is-invalid @enderror" name="content" rows="10" required>{{ old('content', $post->content) }}</textarea>
                                @error('content')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status Publikasi -->
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Status Publikasi</label>
                            <div class="col-md-9">
                                <div class="form-check">
                                    <input class="form-check-input @error('is_published') is-invalid @enderror" type="checkbox" name="is_published" value="1" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_published">
                                        Terbitkan sekarang
                                    </label>
                                </div>
                                @error('is_published')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection