<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'DataCore') · DataCore</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
                        display: ['"Space Grotesk"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(15,23,42,.04), 0 8px 24px -12px rgba(15,23,42,.12)',
                        glow: '0 8px 28px -8px rgba(124,58,237,.5)',
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { -webkit-font-smoothing: antialiased; }
        .dc-spectrum { background-image: linear-gradient(135deg, #6366f1 0%, #8b5cf6 48%, #d946ef 100%); }
        .dc-text-spectrum { background: linear-gradient(135deg, #818cf8, #c084fc, #e879f9); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .dc-grain { background-image: radial-gradient(circle at 1px 1px, rgba(148,163,184,.12) 1px, transparent 0); background-size: 22px 22px; }
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; border: 3px solid transparent; background-clip: content-box; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; background-clip: content-box; }
    </style>
</head>
<body class="h-full bg-slate-50 font-sans text-slate-900">
    <div x-data="{ sidebar: false }" class="min-h-full">
        <div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

        <div :class="sidebar ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-72 transform transition-transform duration-200 lg:translate-x-0">
            @include('partials.sidebar')
        </div>

        <div class="lg:pl-72">
            @include('partials.topbar')

            <main class="dc-grain min-h-[calc(100vh-4rem)]">
                <div class="mx-auto max-w-7xl px-5 py-8 sm:px-8">
                    @include('partials.flash')
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        const renderIcons = () => window.lucide && window.lucide.createIcons();
        document.addEventListener('DOMContentLoaded', renderIcons);
        document.addEventListener('alpine:initialized', renderIcons);
    </script>
    @stack('scripts')
</body>
</html>
