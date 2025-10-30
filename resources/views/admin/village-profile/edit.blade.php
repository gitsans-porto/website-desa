@extends('layouts.app')

@section('title', 'Edit Profil Desa')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title">Edit Profil Desa</h4>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('admin.village-profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nama Desa -->
                        <div class="row mb-3">
                            <label for="village_name" class="col-md-3 col-form-label">Nama Desa</label>
                            <div class="col-md-9">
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
                            <label for="vision" class="col-md-3 col-form-label">Visi</label>
                            <div class="col-md-9">
                                <textarea id="vision" class="form-control @error('vision') is-invalid @enderror" name="vision" rows="4">{{ old('vision', $profile->vision) }}</textarea>
                                @error('vision')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Misi -->
                        <div class="row mb-3">
                            <label for="mission" class="col-md-3 col-form-label">Misi</label>
                            <div class="col-md-9">
                                <textarea id="mission" class="form-control @error('mission') is-invalid @enderror" name="mission" rows="4">{{ old('mission', $profile->mission) }}</textarea>
                                @error('mission')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Sejarah -->
                        <div class="row mb-3">
                            <label for="history" class="col-md-3 col-form-label">Sejarah Desa</label>
                            <div class="col-md-9">
                                <textarea id="history" class="form-control @error('history') is-invalid @enderror" name="history" rows="6">{{ old('history', $profile->history) }}</textarea>
                                @error('history')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Alamat -->
                        <div class="row mb-3">
                            <label for="address" class="col-md-3 col-form-label">Alamat</label>
                            <div class="col-md-9">
                                <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $profile->address) }}">
                                @error('address')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Telepon -->
                        <div class="row mb-3">
                            <label for="phone" class="col-md-3 col-form-label">Telepon</label>
                            <div class="col-md-9">
                                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $profile->phone) }}">
                                @error('phone')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-3 col-form-label">Email</label>
                            <div class="col-md-9">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $profile->email) }}">
                                @error('email')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Map Embed Code -->
                        <div class="row mb-3">
                            <label for="map_embed_code" class="col-md-3 col-form-label">Kode Embed Google Maps</label>
                            <div class="col-md-9">
                                <textarea id="map_embed_code" class="form-control @error('map_embed_code') is-invalid @enderror" name="map_embed_code" rows="4" placeholder="Tempelkan kode embed dari Google Maps">{{ old('map_embed_code', $profile->map_embed_code) }}</textarea>
                                @error('map_embed_code')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-9 offset-md-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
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