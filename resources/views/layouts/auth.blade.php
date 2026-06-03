<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('sedu/images/favicon.ico') }}">

    <title>Koperasi - @yield('title', 'Login')</title>

    <!-- Vendors Style-->
    <link rel="stylesheet" href="{{ asset('sedu/css/vendors_css.css') }}">

    <!-- Style-->
    <link rel="stylesheet" href="{{ asset('sedu/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('sedu/css/skin_color.css') }}">

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <!-- Vite (Only JS to avoid Tailwind conflicts with template CSS) -->
    @vite(['resources/js/app.js'])
</head>

<body class="hold-transition theme-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh;">

    @yield('content')

    <!-- Vendor JS -->
    <script src="{{ asset('sedu/js/vendors.min.js') }}"></script>
    <script src="{{ asset('sedu/js/pages/chat-popup.js') }}"></script>

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert2 Flash Messages -->
    <script>
        @if(session('swal_success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session("swal_success") }}',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if(session('swal_error'))
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session("swal_error") }}',
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>
