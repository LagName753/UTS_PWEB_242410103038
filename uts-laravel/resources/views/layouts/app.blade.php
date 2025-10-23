<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title') - Toko Madura</title>
    
    <link rel="icon" href="{{ asset('img/icon-madura.png') }}" type="image/png"> 
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-light">

    @include('components.navbar')

    <main class="my-5">
        @yield('content')
    </main>
    
    @include('components.footer')

    {{-- KODE MODAL LOGOUT SUDAH DIHAPUS DARI SINI --}}

</body>
</html>