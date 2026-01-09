<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') - Bakha Net</title>
    
    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    
    <!-- Page Specific CSS -->
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    @include('admin.layouts.sidebar')
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        @include('admin.layouts.topbar')
        
        <!-- Page Content -->
        @yield('content')
        
        <!-- Footer -->
        @include('admin.layouts.footer')
    </main>
    
    <!-- Admin JS -->
    <script src="{{ asset('js/admin.js') }}"></script>
    
    <!-- Page Specific JS -->
    @yield('scripts')
</body>
</html>
