@extends('layouts.master')

@section('title', 'My Wishlist')

@section('content')

    {{-- LOGIKA PHP (Tidak Diubah) --}}
    @php
        $user = auth()->user() ?? session('user');
        $nama = $user['name'] ?? 'Guest';
        $initial = strtoupper(substr($nama, 0, 1));
        $joinYear = isset($user['created_at']) ? \Carbon\Carbon::parse($user['created_at'])->format('Y') : date('Y');
    @endphp

    {{-- BACKGROUND HEADER --}}
    <div class="relative w-full h-80 bg-slate-900 overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
            <div class="absolute -top-[50%] -left-[10%] w-[800px] h-[800px] bg-rose-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute -bottom-[50%] -right-[10%] w-[600px] h-[600px] bg-indigo-600/20 rounded-full blur-[120px]"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-5"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-6 h-full flex flex-col justify-center pb-12">
            <h1 class="text-4xl font-black text-white tracking-tight">Wishlist</h1>
            <p class="text-slate-400 mt-2 text-lg">Curated collection of events you love.</p>
        </div>
    </div>

    {{-- MAIN CONTAINER --}}
    <div class="container mx-auto px-4 md:px-6 pb-20 -mt-24 relative z-20">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- === SIDEBAR (KONSISTEN) === --}}
            <aside class="w-full lg:w-3/12 flex flex-col gap-6">
                
                {{-- User Mini Profile --}}
                <div class="bg-white rounded-3xl p-6 shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-slate-100 flex items-center gap-4 relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-1 h-full bg-[#FF2A6D]"></div>
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 p-1 shadow-md shrink-0">
                        <div class="w-full h-full rounded-full bg-slate-900 flex items-center justify-center text-xl font-black text-white">
                            {{ $initial }}
                        </div>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-bold text-slate-800 truncate">{{ $nama }}</h3>
                        <p class="text-xs text-slate-400">Member since {{ $joinYear }}</p>
                    </div>
                </div>

                {{-- Navigation Menu --}}
                <div class="bg-white rounded-3xl shadow-[0_20px_40px_-15px_rgba(0,0,0,0.05)] border border-slate-100 overflow-hidden">
                    <nav class="flex flex-col p-2">
                        <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Personal Info
                        </a>
                        <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ticket History
                        </a>
                        <a href="{{ route('user.saved') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 text-slate-900 font-bold border-l-4 border-[#FF2A6D] transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Wishlist
                        </a>
                        <a href="{{ route('user.calendar') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Event Calendar
                        </a>
                    </nav>
                </div>
            </aside>

            {{-- === MAIN CONTENT === --}}
            <main class="w-full lg:w-9/12">
                
                {{-- Header Section --}}
                <div class="flex justify-between items-end mb-6">
                    <div>
                        <h2 class="text-2xl font-black text-white">Saved Events <span class="text-[#FF2A6D] text-lg align-top">{{ $savedEvents->count() }}</span></h2>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($savedEvents as $saved)
                        @php
                            // Image Logic
                            $imgSrc = $saved->event->image ?? ''; 
                            if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                                $imgSrc = asset('uploads/' . $imgSrc);
                            }
                            if (empty($imgSrc)) {
                                $imgSrc = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
                            }
                            // Date
                            $eventDate = $saved->event->tanggal_event ?? now();
                            // ID Link
                            $eventId = $saved->event->id ?? 0;
                        @endphp

                        {{-- POSTER CARD DESIGN --}}
                        <div class="group relative aspect-[4/5] rounded-3xl overflow-hidden shadow-lg border border-slate-100 hover:shadow-2xl transition-all duration-500">
                            
                            {{-- Background Image --}}
                            <img src="{{ $imgSrc }}" class="absolute inset-0 w-full h-full object-cover transition duration-700 group-hover:scale-110" alt="event">
                            
                            {{-- Gradient Overlay --}}
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>

                            {{-- Floating Top Elements --}}
                            <div class="absolute top-4 left-4 right-4 flex justify-between items-start z-10">
                                {{-- Date Badge (Glass) --}}
                                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-2 text-center min-w-[50px] shadow-lg">
                                    <span class="block text-[10px] font-bold text-white/70 uppercase leading-none mb-0.5">{{ date('M', strtotime($eventDate)) }}</span>
                                    <span class="block text-xl font-black text-white leading-none">{{ date('d', strtotime($eventDate)) }}</span>
                                </div>

                                {{-- Remove Button --}}
                                <a href="{{ route('user.saved.remove', $saved->id) }}" 
                                   onclick="return confirm('Remove this event from wishlist?')"
                                   class="w-10 h-10 rounded-full bg-black/20 backdrop-blur-md border border-white/10 flex items-center justify-center text-white/70 hover:bg-rose-500 hover:text-white hover:scale-110 transition-all shadow-lg"
                                   title="Remove from Wishlist">
                                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </div>

                            {{-- Bottom Content --}}
                            <div class="absolute bottom-0 left-0 w-full p-6 z-10 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                {{-- Category (Optional if exists) --}}
                                <span class="text-[#FF2A6D] font-bold text-xs uppercase tracking-widest mb-1 block">Event</span>
                                
                                {{-- Title --}}
                                <h3 class="text-xl font-black text-white leading-tight mb-2 line-clamp-2 drop-shadow-md">
                                    {{ $saved->event->nama_event ?? 'Event Name' }}
                                </h3>
                                
                                {{-- Location --}}
                                <div class="flex items-center gap-2 text-slate-300 text-xs font-medium mb-4">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="truncate">{{ $saved->event->lokasi ?? 'Location TBA' }}</span>
                                </div>

                                {{-- Action Button --}}
                                <a href="{{ route('events.show', $eventId) }}" class="flex items-center justify-center w-full py-3 bg-white text-slate-900 rounded-xl font-bold text-sm hover:bg-[#FF2A6D] hover:text-white transition-colors shadow-lg">
                                    View Details
                                </a>
                            </div>
                        </div>

                    @empty
                        {{-- Empty State --}}
                        <div class="col-span-full py-20 text-center bg-white rounded-[2.5rem] border border-dashed border-slate-200 flex flex-col items-center justify-center">
                            <div class="w-24 h-24 bg-rose-50 rounded-full flex items-center justify-center mb-6 animate-bounce">
                                <span class="text-5xl drop-shadow-md">❤️</span>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900">Your wishlist is empty</h3>
                            <p class="text-slate-500 mt-2 mb-8 max-w-sm">Events you save will appear here. Start exploring to find your next experience!</p>
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl px-8 py-3 shadow-lg hover:-translate-y-1 transition-all">
                                 Explore Events
                            </a>
                        </div>
                    @endforelse
                </div>

            </main>
        </div>
    </div>

@endsection