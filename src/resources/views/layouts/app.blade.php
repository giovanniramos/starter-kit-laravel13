<!DOCTYPE html>
<html lang="pt-BR" data-theme="nordic-frost">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Projeto Integrador'))</title>

    <!-- Prevenção de Flash de Tema (FOUC) antes da renderização -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('pi_app_theme');
                if (saved) {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')

    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 450, 'GRAD' 0, 'opsz' 24;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>
<body class="rn-app-body min-h-screen antialiased pb-12 selection:bg-sky-500 selection:text-white">

    <!-- Top App Bar -->
    @include('layouts.partials.topbar')

    <!-- Main Mobile/Super-App Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-12">
        @yield('content')
    </main>

    <!-- Modals & Bottom Sheets Stack -->
    @stack('modals')

    <!-- React Native Style Toast / Snackbar -->
    <div id="snackbar"
         class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 hidden items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl text-sm font-medium border border-[var(--accent-border)] bg-[var(--bg-card)] text-[var(--text-primary)]">
        <span class="material-symbols-outlined text-[20px] text-[var(--accent-primary)]">check_circle</span>
        <span id="snackbarTexto"></span>
    </div>

    {{-- Bottom Tab Navigation (Inativo no momento) --}}
    {{-- @include('layouts.partials.bottom-nav') --}}

</body>
</html>
