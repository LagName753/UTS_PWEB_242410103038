@extends('layouts.app')

@section('title', 'Penyimpanan Barang')

@section('content')
<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="heading-font mb-0">@yield('title')</h1>
        <button class="btn btn-merah-madura" disabled>
            + Tambah Barang Baru
        </button>
    </div>

    <x-widget>
        <x-slot name="header">Filter & Cari Barang</x-slot>
        <form>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="search" class="form-label">Cari Nama Barang</label>
                    <input type="text" class="form-control" id="search" placeholder="ex. Indomie Goreng..." disabled>
                </div>
                <div class="col-md-4">
                    <label for="kategori" class="form-label">Filter Kategori</label>
                    <select id="kategori" class="form-select" disabled>
                        <option selected>Semua Kategori</option>
                        <option>Makanan</option>
                        <option>Sembako</option>
                    </select>
                </div>
            </div>
        </form>
    </x-widget>

    <hr class="my-4">

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        
        @foreach ($listBarang as $barang)
        <div class="col">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title heading-font">{{ $barang['nama'] }}</h5>
                    <p class="card-text mb-0">ID Barang: {{ $barang['id'] }}</p>
                    <p class="card-text">Stok Tersisa: <strong>{{ $barang['stok'] }}</strong></p>
                </div>
                <div class="card-footer bg-white border-0">
                    <small class="text-muted">Status: Tersedia</small>
                </div>
            </div>
        </div>
        @endforeach

    </div>
    
    <nav aria-label="Page navigation" class="mt-5 d-flex justify-content-center">
        <ul class="pagination">
            <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <li class="page-item active"><a class="page-link" href="#">1</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">2</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">3</a></li>
            <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
        </ul>
    </nav>

</div>
@endsection