@extends('layouts.master')

@section('title', 'Host an Event')

@section('content')

    {{-- BACKGROUND WRAPPER --}}
    <div class="min-h-screen bg-[#F8FAFC] py-12 px-4 relative overflow-hidden">
        
        {{-- Background Decorations --}}
        <div class="absolute top-0 left-0 w-full h-[600px] bg-slate-900 skew-y-[-3deg] origin-top-left -translate-y-20 -z-10"></div>
        <div class="absolute top-20 right-20 w-96 h-96 bg-[#FF2A6D] rounded-full blur-[150px] opacity-20 -z-10"></div>
        <div class="absolute top-40 left-10 w-72 h-72 bg-indigo-600 rounded-full blur-[150px] opacity-20 -z-10"></div>

        <div class="container mx-auto max-w-6xl relative z-10">
            
            {{-- Header Title --}}
            <div class="mb-10 text-white">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition mb-4 text-sm font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Home
                </a>
                <h1 class="text-4xl md:text-5xl font-black tracking-tight text-rose-600">Host Your Event</h1>
                <p class="text-slate-300 mt-2 text-lg max-w-2xl">Create unforgettable memories. Fill in the details below to publish your event to the world.</p>
            </div>

            {{-- FORM CARD --}}
            <div class="bg-white rounded-[2.5rem] shadow-[0_30px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden flex flex-col lg:flex-row border border-white/50">
                
                {{-- LEFT SIDEBAR (GUIDE) --}}
                <div class="hidden lg:flex lg:w-1/3 bg-slate-50 border-r border-slate-100 p-10 flex-col justify-between relative overflow-hidden">
                    {{-- Texture --}}
                    <div class="absolute inset-0 opacity-[0.03] bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>
                    
                    <div class="relative z-10">
                        <h3 class="font-black text-slate-800 text-xl mb-6">Quick Tips</h3>
                        
                        <ul class="space-y-6">
                            <li class="flex gap-4">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold shrink-0">1</div>
                                <div>
                                    <h4 class="font-bold text-slate-700 text-sm">Be Descriptive</h4>
                                    <p class="text-xs text-slate-500 mt-1">A good description attracts more people. Tell them what to expect.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div class="w-10 h-10 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center font-bold shrink-0">2</div>
                                <div>
                                    <h4 class="font-bold text-slate-700 text-sm">High Quality Image</h4>
                                    <p class="text-xs text-slate-500 mt-1">Use a clear, landscape banner URL (16:9 ratio recommended).</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold shrink-0">3</div>
                                <div>
                                    <h4 class="font-bold text-slate-700 text-sm">Double Check</h4>
                                    <p class="text-xs text-slate-500 mt-1">Ensure date, time, and location are accurate before publishing.</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="relative z-10 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
                        <p class="text-xs font-bold text-slate-400 uppercase mb-2">Need Help?</p>
                        <p class="text-sm text-slate-600 font-medium">Contact our support team if you have trouble hosting your event.</p>
                    </div>
                </div>

                {{-- RIGHT SIDE (THE FORM) --}}
                <div class="w-full lg:w-2/3 p-8 md:p-12">
                    
                    @if(session('error'))
                        <div class="bg-rose-50 text-rose-600 p-4 rounded-xl mb-8 flex items-center gap-3 border border-rose-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-bold text-sm">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('events.store') }}" method="POST" class="space-y-8">
                        @csrf

                        {{-- SECTION 1: DETAILS --}}
                        <div>
                            <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                                <span class="w-2 h-6 bg-[#FF2A6D] rounded-full"></span>
                                Event Details
                            </h3>
                            
                            <div class="space-y-5">
                                {{-- Event Name --}}
                                <div class="form-control">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Event Name</label>
                                    <input type="text" name="NamaEvent" placeholder="e.g. Summer Music Festival 2025" required
                                        class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all outline-none placeholder:font-normal placeholder:text-slate-400">
                                </div>

                                {{-- Description --}}
                                <div class="form-control">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Description</label>
                                    <textarea name="Deskripsi" rows="4" placeholder="Describe the excitement..." required
                                        class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-medium focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all outline-none resize-none placeholder:font-normal placeholder:text-slate-400"></textarea>
                                </div>

                                {{-- Grid: Category & Location --}}
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Category</label>
                                        <div class="relative">
                                            <select name="Kategori" class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all outline-none appearance-none cursor-pointer">
                                                <option value="Music">🎵 Music Concert</option>
                                                <option value="Arts">🎨 Arts & Exhibition</option>
                                                <option value="Tech">💻 Technology</option>
                                                <option value="Sports">⚽ Sports</option>
                                                <option value="Seminar">🎤 Seminar / Workshop</option>
                                            </select>
                                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Location</label>
                                        <input type="text" name="Lokasi" placeholder="e.g. GBK Stadium" required
                                            class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all outline-none">
                                    </div>
                                </div>

                                {{-- Grid: Date & Time --}}
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Date & Time</label>
                                    <input type="datetime-local" name="Tanggal" required
                                        class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-[#FF2A6D] focus:ring-4 focus:ring-[#FF2A6D]/10 transition-all outline-none cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <hr class="border-slate-100 border-dashed">

                        {{-- SECTION 2: TICKETING --}}
                        <div>
                            <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                                <span class="w-2 h-6 bg-indigo-500 rounded-full"></span>
                                Ticketing
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Seat Quota</label>
                                    <input type="number" name="kuota" placeholder="500" min="1" required
                                        class="w-full px-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 ml-1">Price (IDR)</label>
                                    <div class="relative">
                                        <span class="absolute left-5 top-1/2 -translate-y-1/2 font-bold text-slate-400">Rp</span>
                                        <input type="number" name="Harga" placeholder="150000" min="0" required
                                            class="w-full pl-12 pr-5 py-4 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 font-bold focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all outline-none">
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-1 ml-1">*Enter 0 for free events</p>
                                </div>
                            </div>
                        </div>

                        <hr class="border-slate-100 border-dashed">

                        {{-- SECTION 3: MEDIA (URL ONLY) --}}
                        <div>
                            <h3 class="text-lg font-black text-slate-800 mb-6 flex items-center gap-2">
                                <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
                                Media Asset
                            </h3>
                            
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200">
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 ml-1">Image URL</label>
                                
                                {{-- Input URL --}}
                                <div class="flex items-center gap-2 mb-4">
                                    <input type="url" name="gambar" id="image-url-input" placeholder="https://images.unsplash.com/photo-..." required
                                        class="w-full px-5 py-3 rounded-xl bg-white border border-slate-200 text-slate-700 font-medium focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none text-sm"
                                        oninput="previewImageLink(this.value)">
                                </div>

                                {{-- Preview Box --}}
                                <div class="relative w-full h-64 bg-white rounded-xl border-2 border-dashed border-slate-300 overflow-hidden flex items-center justify-center group transition-colors hover:border-emerald-300">
                                    
                                    {{-- Placeholder State --}}
                                    <div id="preview-placeholder" class="text-center text-slate-400">
                                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <p class="text-sm font-bold">Image Preview</p>
                                        <p class="text-xs mt-1">Paste a valid URL to see the preview</p>
                                    </div>

                                    {{-- Image State --}}
                                    <img id="image-preview" src="" class="absolute inset-0 w-full h-full object-cover hidden" onerror="handleImageError()">
                                </div>
                            </div>
                        </div>

                        {{-- SUBMIT BUTTONS --}}
                        <div class="flex flex-col-reverse md:flex-row gap-4 pt-4">
                            <a href="/" class="px-8 py-4 rounded-xl border border-slate-200 text-slate-500 font-bold hover:bg-slate-50 hover:text-slate-700 transition text-center">
                                Cancel
                            </a>
                            <button type="submit" class="flex-1 bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold py-4 rounded-xl shadow-xl shadow-rose-200 hover:shadow-rose-300 hover:-translate-y-1 transition-all duration-300 text-lg flex justify-center items-center gap-2">
                                Publish Event
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT: Image Preview Logic --}}
    <script>
        function previewImageLink(url) {
            const img = document.getElementById('image-preview');
            const placeholder = document.getElementById('preview-placeholder');

            // Basic validation check
            if (url.length > 8) {
                img.src = url;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                handleImageError();
            }
        }

        function handleImageError() {
            const img = document.getElementById('image-preview');
            const placeholder = document.getElementById('preview-placeholder');
            
            img.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    </script>

@endsection