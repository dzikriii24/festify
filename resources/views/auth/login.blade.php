@extends('layouts.master')

@section('title', 'Login to Festify')

@section('content')

    {{-- WRAPPER UTAMA (Pusat Tengah) --}}
    <div class="flex items-center justify-center min-h-[80vh] py-10">
        
        {{-- CARD CONTAINER --}}
        <div class="w-full max-w-5xl bg-white rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col lg:flex-row border border-white/50 relative z-10">
            
            {{-- BAGIAN KIRI: VISUAL (GAMBAR) --}}
            <div class="hidden lg:block lg:w-1/2 relative overflow-hidden bg-slate-900">
                {{-- Background Image --}}
                <img src="https://images.unsplash.com/photo-1493225255756-d9584f8606e9?q=80&w=2070" 
                     alt="Concert Crowd" 
                     class="absolute inset-0 w-full h-full object-cover opacity-60">
                
                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-[#FF2A6D]/90 via-indigo-900/50 to-slate-900/20 mix-blend-multiply"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-slate-900/90"></div>

                {{-- Content Text --}}
                <div class="relative z-10 h-full flex flex-col justify-end p-12 text-white">
                    <div class="mb-6">
                        <span class="px-3 py-1 bg-white/20 backdrop-blur-md border border-white/30 rounded-lg text-xs font-bold uppercase tracking-widest mb-4 inline-block">
                            Welcome Back
                        </span>
                        <h2 class="text-4xl font-black leading-tight mb-4">
                            Discover the <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF2A6D] to-[#ff8fa3]">Rhythm of Life.</span>
                        </h2>
                        <p class="text-slate-200 text-sm font-medium opacity-80 leading-relaxed max-w-sm">
                            Access your tickets, manage your wishlist, and get ready for your next unforgettable experience with Festify.
                        </p>
                    </div>
                    
                    {{-- Testimonial / Decor --}}
                    <div class="flex items-center gap-3 pt-6 border-t border-white/10">
                        <div class="flex -space-x-2">
                            <img class="w-8 h-8 rounded-full border-2 border-slate-900" src="https://i.pravatar.cc/100?img=1" alt="">
                            <img class="w-8 h-8 rounded-full border-2 border-slate-900" src="https://i.pravatar.cc/100?img=2" alt="">
                            <img class="w-8 h-8 rounded-full border-2 border-slate-900" src="https://i.pravatar.cc/100?img=3" alt="">
                        </div>
                        <p class="text-xs font-bold text-slate-300">Join 10k+ music lovers</p>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN: FORM LOGIN --}}
            <div class="w-full lg:w-1/2 bg-white p-8 md:p-12 lg:p-16 flex flex-col justify-center">
                
                {{-- Header Mobile Only (Logo) --}}
                <div class="lg:hidden mb-8 text-center">
                    <h1 class="text-3xl font-black italic">Festify<span class="text-[#FF2A6D]">.</span></h1>
                </div>

                <div class="mb-8">
                    <h2 class="text-3xl font-black text-slate-900">Sign In</h2>
                    <p class="text-slate-400 mt-2">Welcome back! Please enter your details.</p>
                </div>

                {{-- Alert Messages --}}
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-green-50 text-green-600 text-sm font-bold border border-green-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 text-rose-600 text-sm font-bold border border-rose-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- FORM START --}}
                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    {{-- Email Input --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold text-slate-600">Email Address</span>
                        </label>
                        <div class="relative">
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="hello@example.com" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Password Input --}}
                    <div class="form-control">
                        <label class="label">
                            <span class="label-text font-bold text-slate-600">Password</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="passwordInput" placeholder="••••••••" 
                                class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            
                            {{-- Toggle Show Password --}}
                            <button type="button" id="togglePassword" class="absolute inset-y-0 right-4 flex items-center text-slate-400 hover:text-[#FF2A6D] transition cursor-pointer">
                                {{-- Eye Icon --}}
                                <svg id="eyeIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                {{-- Eye Off Icon (Hidden by default) --}}
                                <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                            </button>
                        </div>
                        <div class="flex justify-end mt-2">
                            <a href="#" class="text-xs font-bold text-[#FF2A6D] hover:underline">Forgot Password?</a>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold text-lg py-4 rounded-2xl shadow-lg shadow-rose-200 hover:shadow-rose-300 hover:-translate-y-1 transition-all duration-300 flex justify-center items-center gap-2">
                        Sign In
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-100"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-slate-400 font-medium">Or continue with</span>
                    </div>
                </div>

                {{-- Google Login --}}
                <button type="button" class="w-full bg-white border border-slate-200 text-slate-700 font-bold py-3.5 rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition flex items-center justify-center gap-3">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5" alt="Google">
                    Sign in with Google
                </button>

                {{-- Register Link --}}
                <p class="text-center mt-8 text-slate-500 font-medium">
                    Don't have an account? 
                    <a href="{{ route('register') }}" class="text-[#FF2A6D] font-bold hover:underline">Create an account</a>
                </p>

            </div>
        </div>
    </div>

    {{-- SCRIPT TOGGLE PASSWORD --}}
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#passwordInput');
        const eyeIcon = document.querySelector('#eyeIcon');
        const eyeOffIcon = document.querySelector('#eyeOffIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            eyeIcon.classList.toggle('hidden');
            eyeOffIcon.classList.toggle('hidden');
        });
    </script>

@endsection