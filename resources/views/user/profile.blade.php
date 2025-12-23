@extends('layouts.master')

@section('title', 'My Profile')

@section('content')

    {{-- LOGIKA DATA (TIDAK DIUBAH) --}}
    @php
        $user = auth()->user() ?? session('user');
        $nama  = $user['name'] ?? $user['nama'] ?? 'User';
        $email = $user['email'] ?? '-';
        $nohp  = $user['nohp'] ?? '-';
        
        $rawDate = $user['created_at'] ?? now();
        $joinDate = \Carbon\Carbon::parse($rawDate)->format('d F Y');
        $joinSince = \Carbon\Carbon::parse($rawDate)->diffForHumans();
        
        $initial = strtoupper(substr($nama, 0, 1));
    @endphp

    {{-- BACKGROUND HEADER CURVE --}}
    <div class="relative w-full h-80 bg-slate-900 overflow-hidden">
        {{-- Abstract Shapes --}}
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
            <div class="absolute -top-[50%] -left-[10%] w-[800px] h-[800px] bg-rose-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[50%] -right-[10%] w-[600px] h-[600px] bg-indigo-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-5"></div>
        </div>
        
        {{-- Header Content --}}
        <div class="relative z-10 container mx-auto px-6 h-full flex flex-col justify-center pb-12">
            <h1 class="text-4xl font-black text-white tracking-tight">My Profile</h1>
            <p class="text-slate-400 mt-2 text-lg">Manage your personal information and preferences.</p>
        </div>
    </div>

    {{-- MAIN CONTAINER (Floating Up) --}}
    <div class="container mx-auto px-4 md:px-6 pb-20 -mt-24 relative z-20">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- === LEFT COLUMN: PROFILE CARD & MENU === --}}
            <aside class="w-full lg:w-3/12 flex flex-col gap-6">
                
                {{-- Profile Summary Card --}}
                <div class="bg-white rounded-3xl p-8 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-100 text-center relative overflow-hidden group">
                    {{-- Hover Effect Background --}}
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#FF2A6D] to-indigo-600 transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>

                    <div class="relative inline-block mb-4">
                        <div class="w-28 h-28 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 p-1 shadow-lg">
                            <div class="w-full h-full rounded-full bg-slate-900 flex items-center justify-center text-4xl font-black text-white overflow-hidden relative">
                                {{-- Jika ada foto profil, gunakan img tag disini --}}
                                <span class="relative z-10">{{ $initial }}</span>
                                {{-- Dekorasi dalam avatar --}}
                                <div class="absolute top-0 right-0 w-full h-full bg-gradient-to-br from-[#FF2A6D] to-indigo-600 opacity-20"></div>
                            </div>
                        </div>
                        {{-- Edit Badge --}}
                        <button class="absolute bottom-1 right-1 bg-white p-2 rounded-full shadow-md text-slate-600 hover:text-[#FF2A6D] transition border border-slate-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </button>
                    </div>

                    <h3 class="text-xl font-bold text-slate-800">{{ $nama }}</h3>
                    <p class="text-slate-500 text-sm mb-4">{{ $email }}</p>

                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-bold border border-green-100">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                        Active Member
                    </div>
                </div>

                {{-- Navigation Menu --}}
                <div class="bg-white rounded-3xl shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden">
                    <nav class="flex flex-col p-2">
                        <a href="/profile" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 text-slate-900 font-bold border-l-4 border-[#FF2A6D] transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Personal Info
                        </a>
                        <a href="/history" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ticket History
                        </a>
                        <a href="/saved" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Wishlist
                        </a>
                        <a href="{{ route('user.calendar') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Event Calendar
                        </a>
                        <div class="h-px bg-slate-100 my-2"></div>
                        <a href="{{ route('logout') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-rose-500 hover:bg-rose-50 font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Sign Out
                        </a>
                    </nav>
                </div>
            </aside>

            {{-- === RIGHT COLUMN: CONTENT DETAIL === --}}
            <main class="w-full lg:w-9/12">
                <div class="bg-white rounded-[2.5rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.1)] border border-slate-100 p-8 md:p-12 h-full">
                    
                    <div class="flex justify-between items-center mb-8 border-b border-slate-100 pb-6">
                        <div>
                            <h2 class="text-2xl font-black text-slate-800">Account Details</h2>
                            <p class="text-slate-400 text-sm mt-1">View and edit your personal information.</p>
                        </div>
                        <button class="btn btn-sm bg-slate-900 text-white hover:bg-slate-700 rounded-xl px-4 border-none shadow-lg shadow-slate-200">
                            Edit Details
                        </button>
                    </div>

                    {{-- Info Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        
                        {{-- Name Field --}}
                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider ml-1">Full Name</label>
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 group-hover:border-indigo-200 group-hover:bg-indigo-50/30 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-lg leading-tight">{{ $nama }}</p>
                                    <p class="text-[10px] text-slate-400">Display Name</p>
                                </div>
                            </div>
                        </div>

                        {{-- Email Field --}}
                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider ml-1">Email Address</label>
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 group-hover:border-rose-200 group-hover:bg-rose-50/30 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-lg leading-tight truncate">{{ $email }}</p>
                                    <p class="text-[10px] text-slate-400">Primary Email</p>
                                </div>
                            </div>
                        </div>

                        {{-- Phone Field --}}
                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider ml-1">Phone Number</label>
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 group-hover:border-emerald-200 group-hover:bg-emerald-50/30 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-lg leading-tight">{{ $nohp }}</p>
                                    <p class="text-[10px] text-slate-400">Mobile</p>
                                </div>
                            </div>
                        </div>

                        {{-- Join Date Field --}}
                        <div class="space-y-2 group">
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-wider ml-1">Member Since</label>
                            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 group-hover:border-blue-200 group-hover:bg-blue-50/30 transition-all duration-300">
                                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-lg leading-tight">{{ $joinDate }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $joinSince }}</p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Security / Extra Section --}}
                    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-[#FF2A6D] rounded-full blur-[60px] opacity-20"></div>
                        
                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm">
                                    <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">Password & Security</h4>
                                    <p class="text-slate-300 text-sm">Last updated 3 months ago</p>
                                </div>
                            </div>
                            <button class="px-5 py-2 bg-white text-slate-900 font-bold rounded-xl hover:bg-slate-200 transition">
                                Change Password
                            </button>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>

@endsection