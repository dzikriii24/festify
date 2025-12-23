@extends('layouts.master')

@section('title', 'My Event Calendar')

@section('content')

    {{-- LOGIKA PHP (Data Preparation) --}}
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
            <h1 class="text-4xl font-black text-white tracking-tight">Event Calendar</h1>
            <p class="text-slate-400 mt-2 text-lg">Plan your schedule and never miss a beat.</p>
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
                        <a href="{{ route('user.saved') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-slate-500 hover:bg-slate-50 hover:text-[#FF2A6D] transition-all font-medium">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            Wishlist
                        </a>
                        <a href="{{ route('user.calendar') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-slate-50 text-slate-900 font-bold border-l-4 border-[#FF2A6D] transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Calendar
                        </a>
                    </nav>
                </div>

                {{-- Side Widget: Upcoming List --}}
                <div class="hidden lg:block">
                    <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Upcoming</h4>
                    <div class="space-y-3">
                        @forelse($upcomingEvents->take(3) as $book)
                            <a href="{{ route('events.show', $book->event->id) }}" class="bg-white p-3 rounded-2xl border border-slate-100 shadow-sm flex gap-3 items-center hover:shadow-md transition">
                                <div class="bg-indigo-50 text-indigo-600 rounded-xl w-12 h-12 flex flex-col items-center justify-center shrink-0">
                                    <span class="text-[9px] font-bold uppercase">{{ date('M', strtotime($book->event->tanggal_event)) }}</span>
                                    <span class="text-lg font-black leading-none">{{ date('d', strtotime($book->event->tanggal_event)) }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 text-sm truncate">{{ $book->event->nama_event }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ $book->event->lokasi }}</p>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-slate-400 italic">No upcoming events.</p>
                        @endforelse
                    </div>
                </div>
            </aside>

            {{-- === MAIN CONTENT (CALENDAR GRID) === --}}
            <main class="w-full lg:w-9/12">
                
                {{-- Calendar Control Header --}}
                <div class="bg-white rounded-t-[2rem] p-6 border-b border-slate-100 flex justify-between items-center shadow-sm">
                    <div>
                        <h2 class="text-3xl font-black text-slate-800">{{ $currentDate->format('F Y') }}</h2>
                        <p class="text-slate-400 text-sm">Organize your schedule.</p>
                    </div>
                    <div class="flex gap-2">
                        {{-- Button dummy untuk navigasi bulan (bisa difungsikan nanti) --}}
                        <button class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center hover:bg-slate-50 transition">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button class="w-10 h-10 rounded-full border border-slate-200 flex items-center justify-center hover:bg-slate-50 transition">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </div>

                {{-- Calendar Container --}}
                <div class="bg-white rounded-b-[2rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.1)] border border-slate-100 p-6 md:p-8">
                    
                    {{-- Day Names --}}
                    <div class="grid grid-cols-7 mb-4">
                        @foreach(['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'] as $day)
                            <div class="text-center py-2">
                                <span class="text-[10px] md:text-xs font-bold text-slate-400 tracking-widest">{{ $day }}</span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Calendar Grid --}}
                    <div class="grid grid-cols-7 gap-2 md:gap-4">
                        
                        {{-- Empty Slots (Days before start of month) --}}
                        @for($k = 0; $k < $startDayOfWeek; $k++)
                            <div class="min-h-[100px] md:min-h-[140px] bg-slate-50/50 rounded-2xl"></div>
                        @endfor

                        {{-- Date Cells --}}
                        @for ($i = 1; $i <= $daysInMonth; $i++)
                            @php
                                $hasEvent = isset($eventsByDate[$i]);
                                $eventsToday = $hasEvent ? $eventsByDate[$i] : [];
                                $isToday = ($i == date('j') && $currentDate->isCurrentMonth());
                            @endphp

                            <div class="relative min-h-[100px] md:min-h-[140px] p-2 md:p-3 rounded-2xl border transition-all duration-300 flex flex-col group
                                {{ $isToday 
                                    ? 'bg-white border-[#FF2A6D] shadow-[0_0_20px_rgba(255,42,109,0.15)] ring-1 ring-[#FF2A6D]' 
                                    : 'bg-white border-slate-100 hover:border-indigo-200 hover:shadow-lg' 
                                }}">
                                
                                {{-- Date Number --}}
                                <div class="flex justify-between items-start">
                                    <span class="text-sm md:text-base font-bold w-8 h-8 flex items-center justify-center rounded-full
                                        {{ $isToday ? 'bg-[#FF2A6D] text-white shadow-md' : 'text-slate-700 group-hover:bg-slate-100' }}">
                                        {{ $i }}
                                    </span>
                                </div>

                                {{-- Events List --}}
                                <div class="mt-2 space-y-1.5 overflow-y-auto max-h-[80px] custom-scroll">
                                    @if($hasEvent)
                                        @foreach($eventsToday as $evt)
                                            <a href="{{ route('events.show', $evt->event->id) }}" 
                                               class="block bg-indigo-50 hover:bg-indigo-100 border-l-2 border-indigo-500 px-2 py-1 rounded text-[10px] md:text-xs font-bold text-indigo-700 truncate transition shadow-sm"
                                               title="{{ $evt->event->nama_event }} at {{ date('H:i', strtotime($evt->event->tanggal_event)) }}">
                                                {{ Str::limit($evt->event->nama_event, 12) }}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>

                                {{-- Add Icon (Hover only) --}}
                                <div class="absolute bottom-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </div>
                                </div>
                            </div>
                        @endfor

                    </div>
                </div>

                {{-- Legend --}}
                <div class="mt-6 flex gap-4 text-xs font-bold text-slate-500 justify-end px-4">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-[#FF2A6D]"></span> Today
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-indigo-500 border border-indigo-200"></span> Event
                    </div>
                </div>

            </main>
        </div>
    </div>

    {{-- Custom Scrollbar Style for inside calendar cells --}}
    <style>
        .custom-scroll::-webkit-scrollbar { width: 3px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #FF2A6D; }
    </style>

@endsection