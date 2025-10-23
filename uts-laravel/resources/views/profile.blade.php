@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row justify-content-center g-4">
            
            <div class="col-md-8">
                <x-widget>
                    <x-slot name="header">
                        Profil Pengguna
                    </x-slot>

                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <img src="{{ asset('img/avatar.png') }}" class="img-fluid rounded-circle mb-3" alt="Avatar" style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                        <div class="col-md-8 d-flex flex-column justify-content-center">
                            <h1 class="heading-font">{{ $username }}</h1>
                            <p class="text-muted mb-0">'Admin' Toko Madura</p>
                            <hr>
                            <h5 class="heading-font">Bio</h5>
                            <p>Ini adalah halaman profil. Awalnya Foto Profil aman2 aja, cuma entah kenapa jadi error. Setelah check error 2 JAM (Well, ditinggal 1 dan 2 hal lain sih) ternyata lupa ngganti nama foto. Apalah...</p>
                        </div>
                    </div>
                </x-widget> 
            </div>

            <div class="col-md-8">
                <x-widget>
                    <x-slot name="header">
                        Ubah Password Akun
                    </x-slot>

                    <form>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="{{ strtolower($username) }}@tokomadura.com" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="pass_lama" class="form-label">Password Lama</label>
                            <input type="password" class="form-control" id="pass_lama" disabled>
                        </div>
                         <div class="mb-3">
                            <label for="pass_baru" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="pass_baru" disabled>
                        </div>
                        <button type="submit" class="btn btn-merah-madura" disabled>Simpan</button>
                    </form>
                </x-widget>
            </div>

        </div>
    </div>
@endsection