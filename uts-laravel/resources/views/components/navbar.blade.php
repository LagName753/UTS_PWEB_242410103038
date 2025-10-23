<nav class="navbar navbar-expand-lg navbar-dark bg-merah-madura shadow-sm sticky-top">
    <div class="container">
        
        <a class="navbar-brand logo-font" 
           href="{{ route('dashboard', ['username' => request()->query('username', 'Guest')]) }}">
            🛒 Inventaris Toko Madura
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('dashboard') ? 'active' : '' }}" 
                       href="{{ route('dashboard', ['username' => request()->query('username', 'Guest')]) }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('inventory') ? 'active' : '' }}" 
                       href="{{ route('inventory', ['username' => request()->query('username', 'Guest')]) }}">Inventory</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('profile') ? 'active' : '' }}" 
                       href="{{ route('profile', ['username' => request()->query('username', 'Guest')]) }}">Profile</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" 
                       href="{{ route('login') }}" 
                       onclick="return confirm('Apakah Anda yakin ingin logout?');">
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>