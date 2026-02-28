<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hospindex - Healthcare Discovery</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        .font-inter {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900 overflow-x-hidden">
    <div id="app">
        <nav class="sticky top-0 z-50 bg-white/70 backdrop-blur-xl border-b border-slate-200/60 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900 uppercase">Hosp<span class="text-indigo-600 italic">Index</span></span>
                </div>
                
                <div class="hidden md:flex items-center gap-8 font-semibold text-slate-600">
                    <a href="/" class="hover:text-indigo-600 transition-colors text-indigo-600 underline underline-offset-8 decoration-2">Discovery</a>
                    <a href="/favorites" class="hover:text-indigo-600 transition-colors">My Favorites</a>
                    <a href="/about" class="hover:text-indigo-600 transition-colors">About</a>
                </div>

                <div class="flex items-center gap-4">
                    <button class="px-5 py-2.5 rounded-xl font-bold bg-slate-900 text-white hover:bg-slate-800 transition-all shadow-md active:scale-95">Sign In</button>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
        
        <footer class="bg-white border-t border-slate-200 mt-20 py-12">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                <div class="flex items-center gap-3 grayscale opacity-60">
                    <div class="w-8 h-8 bg-slate-400 rounded-lg flex items-center justify-center">
                         <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-700">HospIndex</span>
                </div>
                <p class="text-slate-400 text-sm">© 2026 HospIndex. Built for Rwandans by dedicated professionals.</p>
                <div class="flex gap-6 text-slate-400 text-sm">
                    <a href="#" class="hover:text-slate-600">Terms</a>
                    <a href="#" class="hover:text-slate-600">Privacy</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
