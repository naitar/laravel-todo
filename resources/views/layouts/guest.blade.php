<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Authentication' }} | Lara Todo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="min-h-screen flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-xl">
            <div class="overflow-hidden rounded-[2rem] border border-slate-800/80 bg-slate-900/90 shadow-2xl shadow-black/30 backdrop-blur">
                <div class="bg-slate-950/80 px-8 py-8 sm:px-10 sm:py-10">
                    <div class="mb-8 text-center">
                        <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-3 text-lg font-semibold tracking-tight text-sky-300 transition hover:text-sky-200">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-sky-500/15 text-sky-300">LT</span>
                            <span>Lara Todo</span>
                        </a>
                        <p class="mt-3 text-sm text-slate-400">Secure access to your task manager with a modern login and registration experience.</p>
                    </div>

                    @yield('content')
                </div>
            </div>
        </div>
    </div>
</body>
</html>
