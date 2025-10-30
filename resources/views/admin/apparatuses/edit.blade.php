@extends('layouts.app')

@section('title', 'Edit Aparatur')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Edit Aparatur: {{ $apparatus->name }}</h4>
                    <a href="{{ route('admin.apparatuses.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.apparatuses.update', $apparatus) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Nama -->
                        <div class="row mb-3">
                            <label for="name" class="col-md-3 col-form-label">Nama Lengkap</label>
                            <div class="col-md-9">
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $apparatus->name) }}" required autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Jabatan -->
                        <div class="row mb-3">
                            <label for="position" class="col-md-3 col-form-label">Jabatan</label>
                            <div class="col-md-9">
                                <input id="position" type="text" class="form-control @error('position') is-invalid @enderror" name="position" value="{{ old('position', $apparatus->position) }}" required>
                                @error('position')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Foto Lama -->
                        @if($apparatus->photo)
                        <div class="row mb-3">
                            <label class="col-md-3 col-form-label">Foto Saat Ini</label>
                            <div class="col-md-9">
                                <img src="{{ Storage::url($apparatus->photo) }}" alt="{{ $apparatus->name }}" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                        </div>
                        @endif

                        <!-- Foto Baru -->
                        <div class="row mb-3">
                            <label for="photo" class="col-md-3 col-form-label">Ganti Foto</label>
                            <div class="col-md-9">
                                <input id="photo" type="file" class="form-control @error('photo') is-invalid @enderror" name="photo" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto. Format: JPEG, PNG, JPG, GIF. Maks: 2MB.</small>
                                @error('photo')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Urutan -->
                        <div class="row mb-3">
                            <label for="order" class="col-md-3 col-form-label">Urutan</label>
                            <div class="col-md-9">
                                <input id="order" type="number" class="form-control @error('order') is-invalid @enderror" name="order" value="{{ old('order', $apparatus->order) }}" min="0">
                                <small class="text-muted">Angka kecil akan tampil lebih atas</small>
                                @error('order')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('admin.apparatuses.index') }}" class="btn btn-secondary">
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