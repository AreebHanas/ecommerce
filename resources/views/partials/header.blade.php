<!-- Start Main Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" id="templatemo_main_nav">
    <div class="container">
        <!-- Brand / Logo -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/apple-icon.png') }}" alt="Logo" style="height:40px;" class="me-2">
            <span class="fw-bold h3 mb-0" style="color:#59ab6e;">Zay Shop</span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" aria-controls="main_nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="main_nav">
            <!-- Centered Menu -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fa fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}"><i class="fa fa-store me-1"></i> Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}"><i class="fa fa-info-circle me-1"></i> About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}"><i class="fa fa-envelope me-1"></i> Contact</a></li>
            </ul>

            <!-- Right Side (User / Cart / Admin) -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="fa fa-shopping-cart"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </li>

                @guest
                    <!-- Guest Options -->
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fa fa-sign-in-alt me-1"></i> Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="fa fa-user-plus me-1"></i> Register</a></li>
                @endguest

                @auth
                    <!-- Profile -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile.edit') }}">
                            <i class="fa fa-user-circle me-1"></i> Profile
                        </a>
                    </li>

                    <!-- Admin (only if admin) -->
                    @if(Auth::user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link fw-bold" href="{{ route('admin.dashboard') }}">
                                <i class="fa fa-tools me-1"></i> Admin
                            </a>
                        </li>
                    @endif

                    <!-- Logout -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-danger fw-bold">
                                <i class="fa fa-sign-out-alt me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
<!-- End Main Navigation -->

<style>
    /* Hover effects for nav */
    .navbar .nav-link {
        transition: all 0.3s ease;
    }
    .navbar .nav-link:hover {
        color: #59ab6e !important;
        transform: translateY(-2px);
    }
    .navbar .nav-link i {
        color: #59ab6e;
    }
    .navbar .btn-link {
        text-decoration: none !important;
    }
</style>
