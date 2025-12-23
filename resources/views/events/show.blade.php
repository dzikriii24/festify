@extends('layouts.master')

@section('title', $event->nama_event)

@section('content')

    {{-- LOGIKA PHP: Data Preparation --}}
    @php
        // 1. Handle Gambar
        $imgSrc = $event->image ?? '';
        if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
            $imgSrc = asset('uploads/' . $imgSrc);
        }
        if (empty($imgSrc)) {
            $imgSrc = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
        }

        // 2. Handle Tanggal & Harga
        $eventDate = $event->tanggal_event ?? now();
        $hargaText = ($event->harga ?? 0) == 0 ? 'FREE' : 'Rp ' . number_format($event->harga, 0, ',', '.');
        $kuota = $event->kuota ?? 0;
        $isSoldOut = $kuota < 1;

        // 3. Cek Status Wishlist (Apakah User sudah like event ini?)
        $isSaved = false;
        if(auth()->check()){
            $isSaved = \App\Models\SavedEvent::where('user_id', auth()->id())
                        ->where('event_id', $event->id)
                        ->exists();
        }
    @endphp

    {{-- === 1. IMMERSIVE HERO BACKGROUND === --}}
    <div class="relative w-full h-[50vh] min-h-[400px] bg-slate-900 overflow-hidden">
        {{-- Blurry Background Image --}}
        <div class="absolute inset-0 bg-cover bg-center blur-3xl opacity-50 scale-110" style="background-image: url('{{ $imgSrc }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-slate-900/40 to-[#F8FAFC]"></div>
        
        {{-- Back Button (Floating) --}}
        <div class="absolute top-28 left-4 md:left-10 z-20">
            <button onclick="history.back()" class="group flex items-center gap-2 px-5 py-2.5 bg-white/10 backdrop-blur-md border border-white/20 text-white rounded-full hover:bg-white hover:text-slate-900 transition-all duration-300 shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-bold text-sm">Back</span>
            </button>
        </div>
    </div>

    {{-- === 2. MAIN CONTENT CONTAINER === --}}
    <div class="container mx-auto px-4 md:px-6 pb-20 -mt-64 relative z-10">
        
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12">

            {{-- KIRI: DETAIL EVENT --}}
            <div class="w-full lg:w-7/12 xl:w-2/3">
                
                {{-- Main Image Card --}}
                <div class="rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white relative group mb-8">
                    <img src="{{ $imgSrc }}" alt="{{ $event->nama_event }}" class="w-full h-auto object-cover aspect-video group-hover:scale-105 transition duration-700">
                    
                    {{-- Category Badge --}}
                    <div class="absolute top-6 left-6">
                        <span class="px-4 py-2 bg-slate-900/80 backdrop-blur text-white text-xs font-bold uppercase tracking-widest rounded-xl shadow-lg border border-white/10">
                            {{ $event->kategori ?? 'Event' }}
                        </span>
                    </div>
                </div>

                {{-- Title & Host --}}
                <div class="mb-8">
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight mb-4 tracking-tight">
                        {{ $event->nama_event }}
                    </h1>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#FF2A6D] to-[#ff8fa3] flex items-center justify-center text-white font-bold shadow-md">
                            F
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Organized by</p>
                            <p class="text-slate-800 font-bold">Festify Official</p>
                        </div>
                    </div>
                </div>

                {{-- Tabs / Info Sections --}}
                <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm mb-8">
                    <h3 class="text-xl font-black text-slate-800 mb-4 flex items-center gap-2">
                        <span class="text-2xl">📝</span> Description
                    </h3>
                    <div class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed">
                        <p>{{ $event->deskripsi }}</p>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum. Eum, voluptatum. Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                    </div>

                    {{-- Highlights --}}
                    <h4 class="font-bold text-slate-800 mt-8 mb-4">Event Highlights</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="bg-slate-50 p-3 rounded-xl text-center border border-slate-100">
                            <span class="block text-2xl mb-1">🎵</span>
                            <span class="text-xs font-bold text-slate-600">Live Music</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl text-center border border-slate-100">
                            <span class="block text-2xl mb-1">📸</span>
                            <span class="text-xs font-bold text-slate-600">Photo Booth</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl text-center border border-slate-100">
                            <span class="block text-2xl mb-1">🍟</span>
                            <span class="text-xs font-bold text-slate-600">F&B Area</span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl text-center border border-slate-100">
                            <span class="block text-2xl mb-1">🎁</span>
                            <span class="text-xs font-bold text-slate-600">Merchandise</span>
                        </div>
                    </div>
                </div>

                {{-- Location Map (Placeholder) --}}
                <div class="bg-white rounded-3xl p-2 border border-slate-100 shadow-sm">
                    <div class="bg-slate-100 rounded-[1.2rem] h-64 w-full flex flex-col items-center justify-center text-slate-400 gap-2 overflow-hidden relative group">
                        <div class="absolute inset-0 bg-[url('https://maps.googleapis.com/maps/api/staticmap?center={{ $event->lokasi }}&zoom=14&size=600x300&sensor=false')] bg-cover bg-center opacity-50 grayscale group-hover:grayscale-0 transition duration-500"></div>
                        <span class="text-4xl z-10 drop-shadow-md">📍</span>
                        <p class="font-bold z-10 drop-shadow-md text-slate-600">{{ $event->lokasi }}</p>
                        <a href="https://maps.google.com/?q={{ $event->lokasi }}" target="_blank" class="z-10 mt-2 btn btn-xs btn-neutral rounded-full opacity-0 group-hover:opacity-100 transition-opacity">Open in Maps</a>
                    </div>
                </div>

            </div>

            {{-- KANAN: STICKY BOOKING CARD --}}
            <div class="w-full lg:w-5/12 xl:w-1/3">
                <div class="sticky top-24">
                    <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/50 border border-slate-100 p-8 relative overflow-hidden">
                        
                        {{-- Top Pattern --}}
                        <div class="absolute top-0 right-0 w-32 h-32 bg-[#FF2A6D] rounded-full blur-[60px] opacity-10 pointer-events-none"></div>

                        <div class="flex justify-between items-start mb-6 border-b border-dashed border-slate-100 pb-6">
                            <div>
                                <p class="text-sm text-slate-400 font-bold uppercase mb-1">Ticket Price</p>
                                <h2 class="text-3xl font-black text-[#FF2A6D]">{{ $hargaText }}</h2>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-slate-400 font-bold uppercase mb-1">Availability</p>
                                @if($isSoldOut)
                                    <span class="inline-block px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-xs font-bold">Sold Out</span>
                                @else
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-600 rounded-lg text-xs font-bold flex items-center gap-1">
                                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> {{ $kuota }} Seats
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Date & Time Info --}}
                        <div class="space-y-4 mb-8">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                                    📅
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase">Date</p>
                                    <p class="font-bold text-slate-800">{{ date('l, d F Y', strtotime($eventDate)) }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                                    ⏰
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase">Time</p>
                                    <p class="font-bold text-slate-800">{{ date('H:i', strtotime($eventDate)) }} WIB</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-sm">
                                    📍
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-400 uppercase">Location</p>
                                    <p class="font-bold text-slate-800 line-clamp-1">{{ $event->lokasi }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="flex flex-col gap-3">
                            @if($isSoldOut)
                                <button class="w-full py-4 bg-slate-200 text-slate-400 rounded-2xl font-bold cursor-not-allowed">
                                    Tickets Sold Out
                                </button>
                            @else
                                <a href="{{ route('events.buy', $event->id) }}" class="w-full py-4 bg-gradient-to-r from-[#FF2A6D] to-[#ff5e91] hover:shadow-lg hover:shadow-rose-500/30 text-white rounded-2xl font-bold text-lg shadow-md transition-all hover:-translate-y-1 flex items-center justify-center gap-2">
                                    Buy Ticket Now 🎟️
                                </a>
                            @endif

                            {{-- TOMBOL WISHLIST (SMART) --}}
                            <form action="{{ route('event.toggle-save', $event->id) }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-4 border-2 border-slate-100 rounded-2xl font-bold text-slate-600 hover:bg-slate-50 transition flex items-center justify-center gap-2 group
                                        {{ $isSaved ? 'bg-rose-50 border-rose-200 text-rose-500' : 'bg-white' }}">
                                    
                                    {{-- Ikon Love berubah sesuai status --}}
                                    @if($isSaved)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-rose-500 fill-current" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span>Saved to Wishlist</span>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-400 group-hover:text-rose-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                        <span class="group-hover:text-rose-500 transition-colors">Add to Wishlist</span>
                                    @endif
                                </button>
                            </form>
                        </div>

                        <p class="text-center text-xs text-slate-400 mt-4">
                            100% Secure Payment • Instant E-Ticket
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- RELATED EVENTS --}}
        @if(isset($allEvents) && count($allEvents) > 0)
            <div class="mt-20">
                <h3 class="text-3xl font-black text-slate-900 mb-8 pl-4 border-l-8 border-[#FF2A6D]">You Might Also Like</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($allEvents->take(4) as $rel)
                        @php
                            $relImg = $rel->image ?? '';
                            if ($relImg && !str_starts_with($relImg, 'http')) $relImg = asset('uploads/' . $relImg);
                            if (empty($relImg)) $relImg = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
                        @endphp
                        
                        <a href="{{ route('events.show', $rel->id) }}" class="group block bg-white rounded-3xl overflow-hidden shadow-lg border border-slate-100 hover:-translate-y-2 transition-all duration-300">
                            <div class="h-40 overflow-hidden relative">
                                <img src="{{ $relImg }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                                <span class="absolute bottom-3 left-3 text-white font-bold text-sm">{{ $rel->lokasi }}</span>
                            </div>
                            <div class="p-4">
                                <p class="text-xs text-[#FF2A6D] font-bold uppercase mb-1">{{ date('d M Y', strtotime($rel->tanggal_event)) }}</p>
                                <h4 class="font-bold text-slate-800 line-clamp-2 group-hover:text-[#FF2A6D] transition">{{ $rel->nama_event }}</h4>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

@endsection