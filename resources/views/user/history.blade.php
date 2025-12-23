@extends('layouts.master')

@section('title', 'My Ticket History')

@section('content')

    {{-- LOGIKA PHP (TIDAK DIUBAH, HANYA DIPINDAHKAN KE ATAS UNTUK KERAPIHAN) --}}
    @php
        $user = auth()->user() ?? session('user');
        $nama = $user['name'] ?? 'Guest';
        $initial = strtoupper(substr($nama, 0, 1));
        
        // Helper untuk format tanggal join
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
            <h1 class="text-4xl font-black text-white tracking-tight">My Tickets</h1>
            <p class="text-slate-400 mt-2 text-lg">Keep track of your upcoming concerts and past experiences.</p>
        </div>
    </div>

    {{-- MAIN CONTAINER --}}
    <div class="container mx-auto px-4 md:px-6 pb-20 -mt-24 relative z-20">
        <div class="flex flex-col lg:flex-row gap-8">

            {{-- === SIDEBAR (KONSISTEN DENGAN PROFILE) === --}}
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
                        <a href="{{ route('user.history') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 text-slate-900 font-bold border-l-4 border-[#FF2A6D] transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Ticket History
                        </a>
                        <a href="{{ route('user.saved') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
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
                
                {{-- Filter Tabs (Visual Only) --}}
                <div class="flex gap-4 mb-6 overflow-x-auto pb-2 no-scrollbar">
                    <button class="px-6 py-2.5 bg-slate-900 text-white rounded-full text-sm font-bold shadow-lg whitespace-nowrap">All Tickets</button>
                    <button class="px-6 py-2.5 bg-white text-slate-500 hover:text-[#FF2A6D] rounded-full text-sm font-bold border border-slate-100 shadow-sm whitespace-nowrap transition">Upcoming</button>
                    <button class="px-6 py-2.5 bg-white text-slate-500 hover:text-[#FF2A6D] rounded-full text-sm font-bold border border-slate-100 shadow-sm whitespace-nowrap transition">Completed</button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse($bookings as $book)
                        @php
                            // Image Logic
                            $imgSrc = $book->event->image ?? ''; 
                            if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                                $imgSrc = asset('uploads/' . $imgSrc);
                            }
                            if (empty($imgSrc)) {
                                $imgSrc = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
                            }
                            
                            // Date Logic
                            $eventDate = $book->event->tanggal_event ?? now();
                            
                            // Link Detail Logic
                            // Jika $book->event_id ada, gunakan itu. Jika relasi $book->event->id ada, gunakan itu.
                            $eventId = $book->event->id ?? $book->event_id ?? 0;
                            $detailUrl = url('/events/' . $eventId); 
                        @endphp

                        {{-- TICKET CARD DESIGN --}}
                        <div class="group relative bg-white rounded-3xl shadow-[0_10px_30px_-10px_rgba(0,0,0,0.08)] hover:shadow-[0_20px_40px_-10px_rgba(255,42,109,0.15)] transition-all duration-300 border border-slate-100 flex flex-col overflow-hidden hover:-translate-y-1">
                            
                            {{-- Top Section: Image & Status --}}
                            <div class="h-44 relative overflow-hidden">
                                <img src="{{ $imgSrc }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700" alt="event">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
                                
                                {{-- Status Badge --}}
                                <div class="absolute top-4 right-4">
                                    @if($book->status == 'Paid')
                                        <div class="px-3 py-1 bg-green-500/90 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-wider rounded-lg shadow-lg flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                            Confirmed
                                        </div>
                                    @else
                                        <div class="px-3 py-1 bg-amber-500/90 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-wider rounded-lg shadow-lg flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            Pending
                                        </div>
                                    @endif
                                </div>

                                {{-- Date Badge (Floating) --}}
                                <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur rounded-xl p-2 shadow-lg flex items-center gap-3 pr-4">
                                    <div class="bg-slate-100 rounded-lg p-2 min-w-[50px] text-center border border-slate-200">
                                        <span class="block text-[10px] font-bold text-slate-400 uppercase leading-none mb-0.5">{{ date('M', strtotime($eventDate)) }}</span>
                                        <span class="block text-xl font-black text-slate-900 leading-none">{{ date('d', strtotime($eventDate)) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase">Time</p>
                                        <p class="text-xs font-bold text-slate-800">19:00 WIB</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Middle Section: Info --}}
                            <div class="p-6 pb-8 relative bg-white">
                                {{-- Ticket Title --}}
                                <h3 class="text-lg font-bold text-slate-800 mb-2 leading-tight group-hover:text-[#FF2A6D] transition-colors line-clamp-1">
                                    {{ $book->event->nama_event ?? 'Unknown Event' }}
                                </h3>
                                
                                {{-- Location --}}
                                <div class="flex items-center gap-2 text-slate-500 text-xs font-medium mb-4">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="truncate max-w-[200px]">{{ $book->event->lokasi ?? 'Location TBA' }}</span>
                                </div>

                                {{-- Dashed Line Separator (Perforasi Tiket) --}}
                                <div class="absolute bottom-0 left-0 w-full h-4 translate-y-2 flex items-center justify-between z-10">
                                    <div class="w-4 h-4 bg-[#F8FAFC] rounded-full -ml-2"></div> {{-- Notch Kiri --}}
                                    <div class="flex-1 h-px border-t-2 border-dashed border-slate-100 mx-2"></div>
                                    <div class="w-4 h-4 bg-[#F8FAFC] rounded-full -mr-2"></div> {{-- Notch Kanan --}}
                                </div>
                            </div>

                            {{-- Bottom Section: Price & Action --}}
                            <div class="bg-slate-50 p-5 flex items-center justify-between pt-6">
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total ({{ $book->qty }} Tix)</p>
                                    <p class="text-lg font-black text-slate-900">Rp {{ number_format($book->total_price, 0, ',', '.') }}</p>
                                </div>
                                
                                {{-- VIEW DETAIL BUTTON (Link sudah diperbaiki) --}}
                                <a href="{{ $detailUrl }}" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:bg-[#FF2A6D] hover:border-[#FF2A6D] hover:text-white hover:scale-110 shadow-sm transition-all duration-300 group/btn" title="View Details">
                                    <svg class="w-5 h-5 transform group-hover/btn:-rotate-45 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </a>
                            </div>

                        </div>

                    @empty
                        {{-- Empty State --}}
                        <div class="col-span-full py-20 text-center bg-white rounded-[2.5rem] shadow-sm border border-slate-100 flex flex-col items-center justify-center">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-6 animate-pulse">
                                <span class="text-4xl opacity-50 grayscale">🎟️</span>
                            </div>
                            <h3 class="text-2xl font-black text-slate-900">No tickets yet</h3>
                            <p class="text-slate-500 mt-2 mb-8 max-w-sm">It looks like you haven't booked any concerts or events yet.</p>
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold rounded-xl px-8 py-3 shadow-lg shadow-rose-200 hover:shadow-rose-300 hover:-translate-y-1 transition-all">
                                Explore Events
                            </a>
                        </div>
                    @endforelse
                </div>

            </main>
        </div>
    </div>

@endsection