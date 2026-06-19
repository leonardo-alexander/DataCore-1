<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Welcome') · DataCore</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { sans: ['Inter', 'sans-serif'], display: ['"Space Grotesk"', 'sans-serif'], mono: ['"JetBrains Mono"', 'monospace'] },
                boxShadow: { glow: '0 8px 28px -8px rgba(124,58,237,.5)' },
            } },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .dc-spectrum { background-image: linear-gradient(135deg, #6366f1 0%, #8b5cf6 48%, #d946ef 100%); }
    </style>
</head>
<body class="h-full bg-white font-sans text-slate-900">
    <div class="flex min-h-full">
        <div class="relative hidden w-1/2 overflow-hidden bg-[#0b0f1c] lg:block">
            <div class="absolute -left-20 top-10 h-96 w-96 rounded-full bg-violet-600/25 blur-3xl"></div>
            <div class="absolute bottom-0 right-0 h-80 w-80 rounded-full bg-indigo-600/20 blur-3xl"></div>
            <div class="relative flex h-full flex-col justify-between p-12">
                <div class="flex items-center gap-3">
                    <div class="dc-spectrum flex h-10 w-10 items-center justify-center rounded-xl shadow-glow">
                        <i data-lucide="hexagon" class="h-5 w-5 text-white"></i>
                    </div>
                    <span class="font-display text-lg font-semibold text-white">DataCore</span>
                </div>

                <div class="max-w-md">
                    <p class="font-mono text-xs uppercase tracking-[0.2em] text-violet-300">Raw data, refined</p>
                    <h1 class="mt-4 font-display text-4xl font-semibold leading-tight text-white">The marketplace for data worth trusting.</h1>
                    <p class="mt-4 text-slate-400">Collect entries, refine them through our cleaning pipeline, and sell market-ready datasets. Clean 1 is free. Clean 2 is premium.</p>

                    <div class="mt-8 space-y-4">
                        @foreach ([
                            ['icon' => 'sparkles', 'text' => 'Automated PII stripping and quality scoring'],
                            ['icon' => 'shield-check', 'text' => 'Verified sellers and trusted datasets'],
                            ['icon' => 'download', 'text' => 'Export clean CSV in one click'],
                        ] as $point)
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-violet-200">
                                    <i data-lucide="{{ $point['icon'] }}" class="h-4 w-4"></i>
                                </span>
                                <span class="text-sm text-slate-300">{{ $point['text'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <p class="font-mono text-xs text-slate-600">© {{ date('Y') }} DataCore</p>
            </div>
        </div>

        <div class="flex w-full items-center justify-center px-6 py-12 lg:w-1/2">
            <div class="w-full max-w-md">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        const renderIcons = () => window.lucide && window.lucide.createIcons();
        document.addEventListener('DOMContentLoaded', renderIcons);
        document.addEventListener('alpine:initialized', renderIcons);
    </script>
</body>
</html>
