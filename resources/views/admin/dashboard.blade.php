@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Admin Dashboard</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted">Selamat datang di Admin Panel Website Desa</p>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Profil Desa</h5>
                                    <p class="card-text">Kelola informasi profil desa</p>
                                    <a href="{{ route('admin.village-profile.edit') }}" class="btn btn-light btn-sm">Edit Profil</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Berita</h5>
                                    <p class="card-text">Kelola berita dan artikel desa</p>
                                    <a href="{{ route('admin.posts.index') }}" class="btn btn-light btn-sm">Kelola Berita</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">Aparatur Desa</h5>
                                    <p class="card-text">Kelola data aparatur desa</p>
                                    <a href="{{ route('admin.apparatuses.index') }}" class="btn btn-light btn-sm">Kelola Aparatur</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection