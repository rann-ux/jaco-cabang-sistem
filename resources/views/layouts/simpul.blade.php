<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMPUL')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/simpul.css') }}?v={{ time() }}">
    @stack('styles')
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
                    @if($errors->any())
                        <div style="background:#FEE2E2; border:1px solid #FECACA; color:#B91C1C; padding:10px 14px; border-radius:8px; margin-bottom:14px; font-weight:600; font-size:12.5px;">
                            <ul style="margin:0; padding-left:18px;">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
        @include('partials.modals')
    @endif
    <script src="{{ asset('js/simpul.js') }}?v={{ time() }}"></script>
    @stack('scripts')
</body>
</html>
