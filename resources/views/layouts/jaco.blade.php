$layoutContent = @'
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMPUL — JACO Nusantara Mandiri')</title>
    <link rel="stylesheet" href="{{ asset('css/jaco.css') }}">
</head>
<body>
    <div id="toastContainer" class="toast-container"></div>
    @if(request()->routeIs('login') || request()->is('login'))
        @yield('content')
    @else
        <div class="app-shell">
            @include('partials.sidebar')
            <div class="main-col">
                @include('partials.header')
                <main class="content-wrap">
                    @if(session('sukses'))
                        <div style="background:#ECFDF5; border:1px solid #A7F3D0; color:#047857; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-weight:600; font-size:12.5px;">
                            {{ session('sukses') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div style="background:#FEE2E2; border:1px solid #FECACA; color:#B91C1C; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-weight:600; font-size:12.5px;">
                            {{ session('error') }}
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
        @include('partials.modals')
    @endif
    <script src="{{ asset('js/jaco.js') }}"></script>
</body>
</html>