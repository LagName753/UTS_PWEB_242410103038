@extends('layouts.app')
@section('content')

    <div class="container-fluid bg-white shadow-sm mb-5 border-bottom">
        <div class="container py-5 text-center">
            <h1 class="heading-font display-4">Aplikasi Inventaris Toko Madura</h1>
            <p class="lead text-muted col-lg-8 mx-auto">Aplikasi ini dibuat sebagai pengerjaan Ujian Tengah Semester PWEB (B). BTW Kenapa banyak banget batasan buat tugas ini :(</p>
            <p class="mt-3">Selamat datang, <strong class="heading-font">{{ $username }}</strong>!</p>
        </div>
    </div>

    <div class="container">
        <h2 class="heading-font text-center mb-4">Fitur Aplikasi</h2>
        <div class="row g-4 justify-content-center">
            
            <div class="col-lg-4 d-flex align-items-stretch"> 
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title heading-font mt-3">Dashboard</h5>
                        <p class="card-text flex-grow-1">Halaman utama yang saat ini sedang ditampilkan.</p>
                        <a href="{{ route('dashboard', ['username' => request()->query('username', 'Guest')]) }}" class="btn btn-sm btn-outline-secondary mt-auto">Lihat Dashboard</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title heading-font mt-3">Penyimpanan Barang</h5>
                        <p class="card-text flex-grow-1">Halaman daftar semua barang toko yang disimpan.</p>
                        <a href="{{ route('inventory', ['username' => request()->query('username', 'Guest')]) }}" class="btn btn-sm btn-merah-madura mt-auto">Mulai Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-flex align-items-stretch">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title heading-font mt-3">Profile Pengguna</h5>
                        <p class="card-text flex-grow-1">Halaman profil sederhana yang kekurangan waktu jadinya nggak lengkap :(</p>
                        <a href="{{ route('profile', ['username' => request()->query('username', 'Guest')]) }}" class="btn btn-sm btn-outline-secondary mt-auto">Lihat Profile</a>
                    </div>
                </div>
            </div>

        </div> </div>
{{-- AKHIR @section('content') --}}
@endsection