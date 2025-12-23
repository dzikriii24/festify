<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- JUDUL HALAMAN --}}
    <title>Festify - @yield('title', 'Events')</title>
    
    {{-- FAVICON --}}
    <link rel="icon" type="image/png" href="{{ asset('icons/icon-512x512.png') }}">

    {{-- PWA MANIFEST --}}
    @include('layouts.pwa')
    <meta name="theme-color" content="#FF2A6D" />
    
    {{-- CDN Styles --}}
    <link href="https://cdn.jsdelivr.net/npm/daisyui@4.7.2/dist/full.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- FONT: Plus Jakarta Sans (Lebih Modern & Clean dibanding Lato) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #F8FAFC;
            background-image: radial-gradient(at 0% 0%, hsla(341,40%,88%,0.2) 0, transparent 50%), 
                              radial-gradient(at 100% 100%, hsla(210,100%,90%,0.2) 0, transparent 50%);
            background-attachment: fixed;
        }
        
        /* Custom Scrollbar yang lebih tipis dan elegan */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #FF2A6D; }

        /* Smooth Glass Effect Class */
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.4);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col antialiased text-slate-800">

    {{-- NAVBAR --}}
    {{-- Menggunakan sticky agar tetap terlihat tapi tidak mengganggu layout content --}}
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 px-4 md:px-8 py-3">
        <div class="glass-nav max-w-7xl mx-auto rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] px-4 md:px-6 py-2.5">
            <div class="navbar min-h-0 p-0">
                
                {{-- LOGO AREA --}}
                <div class="flex-1">
                    <a href="/" class="group flex items-center gap-2.5 hover:opacity-80 transition-opacity">
                        {{-- Container Logo --}}
                        <div class="relative w-9 h-9 flex items-center justify-center bg-[#FF2A6D]/10 rounded-xl group-hover:bg-[#FF2A6D]/20 transition-colors">
                            <img src="{{ asset('icons/icon-512x512.png') }}" alt="Festify" class="h-5 w-auto object-contain">
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">
                            Festify<span class="text-[#FF2A6D]">.</span>
                        </span>
                    </a>
                </div>

                <div class="flex-none gap-4 items-center">
                    {{-- SEARCH BAR (Desktop) --}}
                    <div class="hidden md:block relative group">
                        <form action="{{ route('welcome') }}" method="GET">
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                    </svg>
                                </span>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..." 
                                    class="input input-sm w-48 lg:w-64 pl-10 bg-slate-50 border-slate-200 text-slate-600 placeholder:text-slate-400 focus:bg-white focus:border-[#FF2A6D] focus:ring-1 focus:ring-[#FF2A6D] rounded-xl transition-all h-10 text-sm font-medium" />
                            </div>
                        </form>
                    </div>

                    {{-- USER MENU --}}
                    @auth
                        <div class="dropdown dropdown-end ml-1">
                            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar border border-slate-100 hover:border-[#FF2A6D] hover:bg-slate-50 transition-all duration-300 p-0.5 shadow-sm">
                                <div class="w-9 rounded-full ring-2 ring-white">
                                    <div class="bg-gradient-to-br from-[#FF2A6D] to-[#ff8fa3] w-full h-full flex items-center justify-center text-white font-bold text-sm">
                                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Dropdown Content --}}
                            <ul tabindex="-1" class="menu menu-sm dropdown-content mt-4 z-[1] p-2 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] bg-white rounded-2xl w-60 border border-slate-100">
                                <li class="px-4 py-3 border-b border-slate-50 mb-2">
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-0.5">Signed in as</p>
                                    <p class="font-bold text-slate-800 truncate">{{ Auth::user()->name }}</p>
                                </li>
                                
                                <li>
                                    <a href="{{ route('user.profile') }}" class="py-2.5 px-4 text-slate-600 font-medium hover:bg-slate-50 hover:text-[#FF2A6D] rounded-xl active:bg-[#FF2A6D]/10">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                        My Profile
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.history') }}" class="py-2.5 px-4 text-slate-600 font-medium hover:bg-slate-50 hover:text-[#FF2A6D] rounded-xl active:bg-[#FF2A6D]/10">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                                        My Tickets
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('user.saved') }}" class="py-2.5 px-4 text-slate-600 font-medium hover:bg-slate-50 hover:text-[#FF2A6D] rounded-xl active:bg-[#FF2A6D]/10">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                        Wishlist
                                    </a>
                                </li>
                                
                                <li class="mt-2 pt-2 border-t border-slate-50">
                                    <a href="{{ route('logout') }}" class="py-2.5 px-4 text-rose-500 font-semibold hover:bg-rose-50 rounded-xl">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                        Sign Out
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @else
                        {{-- BUTTONS BELUM LOGIN --}}
                        <div class="flex items-center gap-2 md:gap-3">
                            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm h-10 min-h-0 text-slate-600 font-semibold hover:bg-slate-100 rounded-xl px-4 md:px-5">Log In</a>
                            <a href="{{ route('register') }}" class="btn btn-sm h-10 min-h-0 bg-[#FF2A6D] hover:bg-[#ff1f66] text-white border-none rounded-xl px-5 md:px-6 shadow-[0_4px_14px_0_rgba(255,42,109,0.39)] hover:shadow-[0_6px_20px_rgba(255,42,109,0.23)] hover:-translate-y-0.5 transition-all duration-300 font-bold tracking-wide">
                                Get Started
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    {{-- Menambahkan max-w-7xl agar konten tidak terlalu lebar di layar besar --}}
    <main class="flex-grow pt-28 pb-12 px-4 md:px-8 w-full max-w-7xl mx-auto">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    {{-- Footer dibuat floating curve agar lebih dinamis --}}
    <footer class="relative mt-auto">
        <div class="absolute top-0 left-0 right-0 h-16 bg-gradient-to-b from-[#F8FAFC] to-transparent pointer-events-none"></div>
        
        <div class="bg-[#FF2A6D] text-white rounded-t-[2.5rem] md:rounded-t-[4rem] relative overflow-hidden shadow-[0_-10px_40px_-10px_rgba(255,42,109,0.3)]">
            
            {{-- Background Pattern Subtle --}}
            <div class="absolute inset-0 opacity-[0.07]" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            
            {{-- Blur Decoration --}}
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-purple-500 opacity-20 rounded-full blur-3xl"></div>

            <div class="relative max-w-7xl mx-auto px-6 md:px-12 py-16 flex flex-col items-center text-center">
                
                <div class="mb-6 bg-white/10 p-4 rounded-3xl backdrop-blur-sm border border-white/10 shadow-lg">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('icons/icon-512x512.png') }}" alt="Festify Logo" class="h-10 w-auto brightness-0 invert">
                        <span class="text-3xl font-extrabold tracking-tighter italic">Festify.</span>
                    </div>
                </div>

                <h3 class="font-bold text-2xl md:text-3xl mb-3 leading-tight">Connecting People Through Experiences</h3>
                <p class="text-white/80 max-w-lg text-lg mb-8 font-medium">
                    Your gateway to the best concerts, exhibitions, and events around the city.
                </p>

                <div class="w-full h-px bg-gradient-to-r from-transparent via-white/30 to-transparent mb-8"></div>

                <div class="flex flex-col md:flex-row justify-between items-center w-full gap-4 text-sm font-medium text-white/60">
                    <p>&copy; {{ date('Y') }} Festify Inc. All rights reserved.</p>
                    <div class="flex gap-6">
                        <a href="#" class="hover:text-white transition-colors">Privacy</a>
                        <a href="#" class="hover:text-white transition-colors">Terms</a>
                        <a href="#" class="hover:text-white transition-colors">Support</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- SCRIPT PWA --}}
    <script src="{{ asset('sw.js') }}"></script>
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js').then(function(registration) {
                console.log('SW Registered');
            }).catch(function(err) {
                console.log('SW Failed', err);
            });
        }
    </script>

</body>
</html>