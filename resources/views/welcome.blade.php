@extends('layouts.master')

@section('title', 'Explore Events')

@section('content')

    {{-- === LOGIKA PHP (TIDAK DIUBAH, HANYA DIPINDAHKAN KE ATAS AGAR RAPI) === --}}
    @php
        // Logic Banner Image
        $bannerImage = 'https://images.unsplash.com/photo-1459749411177-2a296581dca1?q=80&w=2070'; // Default yang lebih moody
        if(count($events) > 0) {
            $firstImg = $events[0]->image ?? null;
            if ($firstImg && !str_starts_with($firstImg, 'http')) {
                $bannerImage = asset('uploads/' . $firstImg);
            } elseif ($firstImg) {
                $bannerImage = $firstImg;
            }
        }
    @endphp

    {{-- === BAGIAN 1: HERO SECTION === --}}
    <div class="relative w-full -mt-28 mb-20"> {{-- Background Image Wrapper with Curved Bottom --}}
        <div class="relative w-full h-[85vh] md:h-[75vh] overflow-hidden rounded-b-[3rem] md:rounded-b-[5rem] shadow-2xl">
            
            {{-- Image --}}
            <img src="https://images.pexels.com/photos/1190298/pexels-photo-1190298.jpeg" class="absolute inset-0 w-full h-full object-cover" alt="Hero Banner">
            
            {{-- Gradient Overlays --}}
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/60 via-slate-900/40 to-slate-900/90"></div>
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150"></div> {{-- Hero Content --}}
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center px-4 pt-20">
                <span class="inline-block py-1 px-3 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white/90 text-xs font-bold tracking-widest uppercase mb-6 animate-fade-in-up">
                    Don't Miss Out
                </span>
                
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white leading-tight tracking-tighter mb-6 drop-shadow-lg">
                    Unforgettable <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF2A6D] to-[#ff8fa3]">Moments.</span>
                </h1>
                
                <p class="text-lg md:text-xl text-slate-200 max-w-2xl font-medium leading-relaxed opacity-90 mb-10">
                    Discover the most happening concerts, workshops, and exhibitions in your city.
                </p>
            </div>
        </div>

        {{-- === FLOATING SEARCH BAR === --}}
        {{-- Dibuat melayang menimpa batas bawah Hero --}}
        <div class="container mx-auto px-4 relative -mt-16 z-30">
            <form action="{{ route('welcome') }}" method="GET">
                <div class="max-w-5xl mx-auto bg-white rounded-3xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] p-3 md:p-4 flex flex-col md:flex-row gap-2 md:gap-4 border border-slate-100 ring-4 ring-black/5">
                    
                    {{-- Input Search --}}
                    <div class="flex-1 relative group">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search event, artist, or venue..." 
                            class="w-full h-12 md:h-14 pl-12 pr-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-slate-200 focus:ring-2 focus:ring-[#FF2A6D]/20 text-slate-800 font-semibold placeholder:font-normal placeholder:text-slate-400 transition-all outline-none" />
                    </div>

                    {{-- Select Location --}}
                    <div class="md:w-1/4 relative group">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400 group-focus-within:text-[#FF2A6D] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <select name="location" class="w-full h-12 md:h-14 pl-12 pr-10 appearance-none rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-slate-200 focus:ring-2 focus:ring-[#FF2A6D]/20 text-slate-800 font-semibold cursor-pointer outline-none transition-all">
                            <option value="">All Cities</option>
                            @foreach($locations ?? [] as $loc)
                                @if(!empty($loc))
                                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ Str::limit($loc, 15) }}</option>
                                @endif
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    {{-- Date Picker --}}
                    <div class="md:w-1/5 relative">
                        <input type="date" name="date" value="{{ request('date') }}"
                            class="w-full h-12 md:h-14 px-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-slate-200 focus:ring-2 focus:ring-[#FF2A6D]/20 text-slate-800 font-semibold cursor-pointer outline-none transition-all" />
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" class="h-12 md:h-14 px-8 rounded-2xl bg-[#FF2A6D] hover:bg-[#eb2562] text-white font-bold text-lg shadow-[0_4px_14px_0_rgba(255,42,109,0.39)] hover:shadow-[0_6px_20px_rgba(255,42,109,0.23)] hover:-translate-y-0.5 transition-all duration-300">
                        Explore
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- === BAGIAN 2: MAIN CONTENT === --}}
    <div class="container mx-auto px-4 md:px-8 pb-24">
        
        {{-- Categories --}}
        <div class="flex flex-wrap justify-center gap-3 md:gap-6 mb-16">
            @foreach(['Music', 'Tech', 'Arts', 'Sports'] as $cat)
            <a href="{{ route('welcome', ['search' => $cat]) }}" class="group relative overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-100 hover:border-[#FF2A6D]/30 hover:shadow-lg transition-all duration-300 w-36 md:w-48 p-4 flex flex-col items-center justify-center cursor-pointer">
                <div class="w-12 h-12 rounded-full bg-slate-50 text-2xl flex items-center justify-center mb-3 group-hover:scale-110 group-hover:bg-[#FF2A6D] group-hover:text-white transition-all duration-300">
                    @if($cat == 'Music') 🎵 @elseif($cat == 'Tech') 💻 @elseif($cat == 'Arts') 🎨 @else ⚽ @endif
                </div>
                <span class="font-bold text-slate-700 group-hover:text-[#FF2A6D] transition-colors">{{ $cat }}</span>
            </a>
            @endforeach
        </div>

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 border-b border-slate-200 pb-4">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">
                    @if(request('search'))
                        Results for "<span class="text-[#FF2A6D]">{{ request('search') }}</span>"
                    @else
                        Upcoming <span class="text-[#FF2A6D]">Events</span>
                    @endif
                </h2>
                <p class="text-slate-500 font-medium mt-2">Book your tickets before they run out!</p>
            </div>

            <div class="flex flex-wrap gap-3">
                @if(auth()->check())
                    <a href="{{ route('events.create') }}" class="btn h-11 min-h-0 bg-slate-900 hover:bg-slate-800 text-white rounded-xl border-none shadow-lg shadow-slate-200">
                        + Create Event
                    </a>
                @endif
                @if(request()->anyFilled(['search', 'location', 'date']))
                    <a href="{{ route('welcome') }}" class="btn h-11 min-h-0 btn-ghost text-slate-500 hover:text-[#FF2A6D] bg-slate-100 hover:bg-rose-50 rounded-xl">
                        Clear Filters
                    </a>
                @endif
            </div>
        </div>

        {{-- === EVENT LIST LOOP === --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($events as $event)
                @php
                    // PHP Logic (Preserved)
                    $isSaved = false;
                    if(auth()->check()){
                        $isSaved = \App\Models\SavedEvent::where('user_id', auth()->id())->where('event_id', $event->id)->exists();
                    }
                    $tgl = $event->tanggal_event ?? now();
                    $harga = number_format($event->harga ?? 0, 0, ',', '.');
                    $kuota = $event->kuota ?? 0;
                    
                    // Image Logic
                    $imgSrc = $event->image ?? null;
                    if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                        $imgSrc = asset('uploads/' . $imgSrc);
                    }
                    if (empty($imgSrc)) {
                        $imgSrc = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
                    }
                @endphp

                <div class="group bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgba(255,42,109,0.1)] hover:-translate-y-2 transition-all duration-500 flex flex-col h-full">
                    
                    {{-- Card Image Area --}}
                    <div class="relative h-56 overflow-hidden">
                        {{-- Image --}}
                        <img src="{{ $imgSrc }}" alt="{{ $event->nama_event }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        
                        {{-- Overlay Gradient --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                        
                        {{-- Category Tag --}}
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-lg bg-white/90 backdrop-blur text-xs font-bold uppercase tracking-wider text-slate-800 shadow-sm">
                                {{ $event->kategori ?? 'Event' }}
                            </span>
                        </div>

                        {{-- Like Button --}}
                        <div class="absolute top-4 right-4">
                            @auth
                                <form action="{{ route('event.toggle-save', $event->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-10 h-10 rounded-full flex items-center justify-center transition-all duration-300 {{ $isSaved ? 'bg-[#FF2A6D] text-white shadow-lg shadow-rose-500/30' : 'bg-white/30 backdrop-blur-md text-white hover:bg-white hover:text-[#FF2A6D]' }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $isSaved ? 'fill-current' : 'fill-none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/30 backdrop-blur-md text-white hover:bg-white hover:text-[#FF2A6D] transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                                </a>
                            @endauth
                        </div>

                        {{-- Date Badge Floating --}}
                        <div class="absolute bottom-4 right-4 bg-white/95 backdrop-blur rounded-xl px-3 py-1.5 shadow-lg flex flex-col items-center min-w-[60px] text-center border border-white/50">
                            <span class="text-[10px] font-bold text-slate-400 uppercase leading-none mb-0.5">{{ date('M', strtotime($tgl)) }}</span>
                            <span class="text-xl font-black text-slate-800 leading-none">{{ date('d', strtotime($tgl)) }}</span>
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="flex items-center gap-2 mb-3 text-sm text-slate-500 font-medium">
                            <svg class="w-4 h-4 text-[#FF2A6D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="truncate">{{ $event->lokasi }}</span>
                        </div>

                        <h3 class="text-xl font-bold text-slate-900 mb-2 leading-tight group-hover:text-[#FF2A6D] transition-colors line-clamp-2">
                            {{ $event->nama_event }}
                        </h3>

                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed mb-6">
                            {{ Str::limit($event->deskripsi, 90) }}
                        </p>

                        <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex flex-col">
                                <span class="text-xs text-slate-400 font-bold uppercase tracking-wider">Price</span>
                                <span class="text-lg font-black text-slate-800">Rp {{ $harga }}</span>
                            </div>
                            
                            {{-- View Details Trigger --}}
                            <button onclick="document.getElementById('modal_{{ $event->id }}').showModal()" class="btn btn-circle bg-slate-50 border-slate-200 text-slate-600 hover:bg-[#FF2A6D] hover:border-[#FF2A6D] hover:text-white transition-all shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- === ELEGANT MODAL === --}}
                <dialog id="modal_{{ $event->id }}" class="modal backdrop-blur-sm">
                    <div class="modal-box w-11/12 max-w-5xl bg-white p-0 rounded-[2.5rem] shadow-2xl overflow-hidden max-h-[90vh]">
                        <form method="dialog">
                            <button class="btn btn-sm btn-circle btn-ghost absolute right-4 top-4 bg-white/50 hover:bg-white text-slate-800 z-50">✕</button>
                        </form>

                        <div class="flex flex-col lg:flex-row h-full">
                            {{-- Modal Image --}}
                            <div class="lg:w-5/12 h-64 lg:h-auto relative bg-slate-100">
                                <img src="{{ $imgSrc }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent lg:hidden"></div>
                                <div class="absolute bottom-6 left-6 text-white lg:hidden">
                                    <span class="bg-[#FF2A6D] px-2 py-1 rounded text-xs font-bold mb-2 inline-block">{{ $event->kategori }}</span>
                                    <h3 class="text-2xl font-bold">{{ $event->nama_event }}</h3>
                                </div>
                            </div>

                            {{-- Modal Details --}}
                            <div class="lg:w-7/12 p-8 lg:p-12 flex flex-col h-full overflow-y-auto custom-scroll">
                                <div class="hidden lg:block mb-6">
                                    <span class="text-[#FF2A6D] font-bold tracking-widest uppercase text-xs border border-[#FF2A6D]/20 px-3 py-1 rounded-full bg-[#FF2A6D]/5 mb-3 inline-block">
                                        {{ $event->kategori }} Event
                                    </span>
                                    <h2 class="text-4xl font-black text-slate-900 leading-tight mb-2">{{ $event->nama_event }}</h2>
                                </div>

                                {{-- Info Grid --}}
                                <div class="grid grid-cols-2 gap-4 mb-8">
                                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Date & Time</p>
                                        <p class="font-bold text-slate-800">{{ date('d F Y', strtotime($tgl)) }}</p>
                                        <p class="text-sm text-slate-500">{{ date('H:i', strtotime($tgl)) }} WIB</p>
                                    </div>
                                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                        <p class="text-xs text-slate-400 font-bold uppercase mb-1">Location</p>
                                        <p class="font-bold text-slate-800 truncate">{{ $event->lokasi }}</p>
                                        <a href="https://maps.google.com/?q={{ $event->lokasi }}" target="_blank" class="text-xs text-[#FF2A6D] hover:underline flex items-center gap-1 mt-1">
                                            View Map ↗
                                        </a>
                                    </div>
                                </div>

                                <div class="prose prose-slate prose-sm max-w-none text-slate-600 mb-8 leading-relaxed">
                                    <h4 class="text-slate-900 font-bold mb-2">About this event</h4>
                                    <p>{{ $event->deskripsi }}</p>
                                </div>

                                <div class="mt-auto pt-6 border-t border-slate-100 flex items-center justify-between gap-6">
                                    <div>
                                        <p class="text-sm text-slate-500 font-medium">Total Price</p>
                                        <p class="text-3xl font-black text-slate-900">Rp {{ $harga }}</p>
                                    </div>

                                    @if($kuota > 0)
                                        <a href="/buy-ticket/{{ $event->id }}" class="btn flex-1 bg-[#FF2A6D] hover:bg-[#d91a55] border-none text-white rounded-xl text-lg h-14 shadow-lg shadow-rose-200 hover:shadow-rose-300 hover:-translate-y-1 transition-all">
                                            Get Tickets Now
                                        </a>
                                    @else
                                        <button class="btn flex-1 bg-slate-200 text-slate-400 border-none rounded-xl text-lg h-14 cursor-not-allowed" disabled>
                                            Sold Out
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="dialog" class="modal-backdrop">
                        <button>close</button>
                    </form>
                </dialog>

            @empty
                <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-32 h-32 bg-slate-50 rounded-full flex items-center justify-center mb-6">
                        <span class="text-5xl grayscale opacity-30">🎫</span>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900">No events found</h3>
                    <p class="text-slate-500 mt-2 max-w-md">We couldn't find any events matching your search. Try adjusting your filters.</p>
                    <a href="{{ route('welcome') }}" class="mt-6 text-[#FF2A6D] font-bold hover:underline">Reset Filters</a>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($events->hasPages())
        <div class="mt-16 flex justify-center">
            <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                {{ $events->links() }}
            </div>
        </div>
        @endif
    </div>

@endsection