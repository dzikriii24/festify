@extends('layouts.master')

@section('title', 'Join Festify')

@section('content')

    {{-- WRAPPER UTAMA --}}
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        
        {{-- CARD CONTAINER --}}
        <div class="w-full max-w-6xl bg-white rounded-[2.5rem] shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col lg:flex-row border border-white/50 relative z-10">
            
            {{-- BAGIAN KIRI: VISUAL / BRANDING --}}
            <div class="hidden lg:flex lg:w-5/12 relative bg-slate-900 flex-col justify-between p-12 text-white overflow-hidden">
                {{-- Background Image --}}
                <img src="https://images.pexels.com/photos/1190297/pexels-photo-1190297.jpeg" 
                     alt="Event Vibes" 
                     class="absolute inset-0 w-full h-full object-cover opacity-50">
                
                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-b from-[#FF2A6D]/80 via-indigo-900/60 to-slate-900/90 mix-blend-multiply"></div>
                
                {{-- Content --}}
                <div class="relative z-10 mt-auto">
                    <h2 class="text-4xl font-black leading-tight mb-4">
                        Start Your <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-400 to-orange-300">Journey Here.</span>
                    </h2>
                    <p class="text-slate-200 text-sm font-medium opacity-80 leading-relaxed mb-8">
                        Join thousands of event enthusiasts. Create, explore, and experience the best moments of your life with Festify.
                    </p>
                    
                    {{-- Social Proof --}}
                    <div class="flex items-center gap-4 bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/10">
                        <div class="flex -space-x-3">
                            <img class="w-10 h-10 rounded-full border-2 border-indigo-900" src="https://i.pravatar.cc/100?img=5" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-indigo-900" src="https://i.pravatar.cc/100?img=8" alt="">
                            <img class="w-10 h-10 rounded-full border-2 border-indigo-900" src="https://i.pravatar.cc/100?img=12" alt="">
                        </div>
                        <div>
                            <p class="text-xs font-bold">Join the community</p>
                            <div class="flex text-yellow-400 text-xs">★★★★★</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BAGIAN KANAN: FORM REGISTER --}}
            <div class="w-full lg:w-7/12 bg-white p-8 md:p-12 lg:p-16">
                
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h2 class="text-3xl font-black text-slate-900">Create Account</h2>
                        <p class="text-slate-400 text-sm mt-1">Please fill in your details to register.</p>
                    </div>
                    {{-- Logo Mobile Only --}}
                    <div class="lg:hidden text-2xl font-black italic">
                        Festify<span class="text-[#FF2A6D]">.</span>
                    </div>
                </div>

                {{-- Alert Messages --}}
                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 text-rose-600 text-sm font-bold border border-rose-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 text-rose-600 text-sm border border-rose-100">
                        <ul class="list-disc list-inside font-medium">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- FORM START --}}
                <form action="{{ route('register') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    {{-- Full Name --}}
                    <div class="form-control">
                        <label class="label text-sm font-bold text-slate-600 mb-1">Full Name</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </span>
                            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="John Doe" 
                                class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Email --}}
                        <div class="form-control">
                            <label class="label text-sm font-bold text-slate-600 mb-1">Email Address</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <input type="email" name="email" value="{{ old('email') }}" placeholder="hello@example.com" 
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div class="form-control">
                            <label class="label text-sm font-bold text-slate-600 mb-1">Phone Number</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <input type="text" name="nohp" value="{{ old('nohp') }}" placeholder="0812..." 
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Password --}}
                        <div class="form-control">
                            <label class="label text-sm font-bold text-slate-600 mb-1">Password</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </span>
                                <input type="password" name="password" placeholder="••••••••" 
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            </div>
                        </div>

                        {{-- Confirm Password --}}
                        <div class="form-control">
                            <label class="label text-sm font-bold text-slate-600 mb-1">Confirm Password</label>
                            <div class="relative group">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </span>
                                <input type="password" name="password_confirmation" placeholder="••••••••" 
                                    class="w-full pl-12 pr-4 py-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 font-bold placeholder:font-normal placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all" required>
                            </div>
                        </div>
                    </div>

                    {{-- Terms Checkbox --}}
                    <div class="flex items-start gap-3 pt-2">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required class="w-5 h-5 rounded border-slate-300 text-[#FF2A6D] focus:ring-[#FF2A6D]">
                        </div>
                        <div class="text-sm">
                            <label for="terms" class="font-medium text-slate-500">I agree to the <a href="#" class="text-[#FF2A6D] hover:underline">Terms of Service</a> and <a href="#" class="text-[#FF2A6D] hover:underline">Privacy Policy</a></label>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="w-full bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold text-lg py-4 rounded-2xl shadow-lg shadow-rose-200 hover:shadow-rose-300 hover:-translate-y-1 transition-all duration-300 flex justify-center items-center gap-2 mt-4">
                        Create Account
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-slate-100"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-slate-400 font-medium">Or register with</span>
                    </div>
                </div>

                {{-- Google Login --}}
                <button type="button" class="w-full bg-white border border-slate-200 text-slate-700 font-bold py-3.5 rounded-2xl hover:bg-slate-50 hover:border-slate-300 transition flex items-center justify-center gap-3">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" class="w-5 h-5" alt="Google">
                    Register with Google
                </button>

                <p class="text-center mt-8 text-slate-500 font-medium">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="text-[#FF2A6D] font-bold hover:underline">Log In</a>
                </p>

            </div>
        </div>
    </div>

    {{-- Script Validasi Sederhana --}}
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const checkbox = document.getElementById('terms');
            if (!checkbox.checked) {
                e.preventDefault();
                alert('Please agree to the Terms & Conditions to proceed.');
            }
        });
    </script>

@endsection