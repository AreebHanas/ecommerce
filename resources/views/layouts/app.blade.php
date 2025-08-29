<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $title ?? 'My Shop' }}</title>
  <link rel="apple-touch-icon" href="{{ asset('assets/img/apple-icon.png') }}">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/templatemo.css') }}">
  <!-- Removed custom.css: file does not exist -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
  <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
  @stack('head')
</head>
<body>
  @include('partials.topnav')
  @include('partials.header')

  @if(session('success'))
    <div class="container mt-3"><div class="alert alert-success">{{ session('success') }}</div></div>
  @endif
  @if(session('error'))
    <div class="container mt-3"><div class="alert alert-danger">{{ session('error') }}</div></div>
  @endif

  @yield('content')

  @include('partials.footer')
  <script src="{{ asset('assets/js/jquery-1.11.0.min.js') }}"></script>
  <script src="{{ asset('assets/js/jquery-migrate-1.2.1.min.js') }}"></script>
  <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/templatemo.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>
  @stack('scripts')
</body>
</html>
