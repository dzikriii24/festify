@extends('layouts.master')

@section('title', 'Checkout - ' . $event['nama_event'])

@section('content')

    {{-- BACKGROUND WRAPPER --}}
    {{-- Menggunakan background full screen dengan gradient halus agar fokus ke kartu tengah --}}
    <div class="min-h-screen bg-[#F8FAFC] relative overflow-hidden flex items-center justify-center py-20 px-4">
        
        {{-- Background Blobs Decoration --}}
        <div class="absolute top-0 left-0 w-full h-[50vh] bg-gradient-to-b from-slate-900 via-indigo-950 to-transparent -z-20"></div>
        <div class="absolute top-10 right-10 w-96 h-96 bg-[#FF2A6D] rounded-full blur-[120px] opacity-20 -z-10 animate-pulse"></div>
        <div class="absolute top-40 left-10 w-72 h-72 bg-indigo-500 rounded-full blur-[100px] opacity-20 -z-10"></div>

        {{-- LOGIKA PHP (Data Preparation - TIDAK DIUBAH) --}}
        @php
            $user = auth()->user() ?? session('user'); 
            
            $userName  = $user['name'] ?? 'Guest';
            $userEmail = $user['email'] ?? '';
            $userPhone = $user['nohp'] ?? '';

            $imgSrc = $event['image'] ?? ''; 
            if ($imgSrc && !str_starts_with($imgSrc, 'http')) {
                $imgSrc = asset('uploads/' . $imgSrc);
            }
            if (empty($imgSrc)) {
                $imgSrc = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=2070';
            }

            $e_id       = $event['id'];
            $e_title    = $event['nama_event'];
            $e_desc     = $event['deskripsi'];
            $e_date     = $event['tanggal_event'];
            $e_loc      = $event['lokasi'];
            $e_price    = $event['harga'];
            $e_quota    = $event['kuota']; 
            $e_category = $event['kategori'] ?? 'Event';
            $isSoldOut  = $e_quota < 1;
        @endphp

        {{-- MAIN CARD CONTAINER --}}
        <div class="w-full max-w-6xl bg-white rounded-[2.5rem] shadow-[0_25px_50px_-12px_rgba(0,0,0,0.25)] overflow-hidden flex flex-col lg:flex-row relative z-10 ring-1 ring-slate-900/5">
            
            {{-- === BAGIAN KIRI: EVENT INFO (DARK THEME) === --}}
            <div class="lg:w-5/12 bg-slate-900 text-white relative flex flex-col justify-between p-8 md:p-12 overflow-hidden">
                
                {{-- Texture Overlay --}}
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 mix-blend-soft-light"></div>
                
                {{-- Content Info --}}
                <div class="relative z-10">
                    {{-- Breadcrumb / Back --}}
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white transition-colors mb-8 text-sm font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        Back to Events
                    </a>

                    {{-- Image Thumbnail --}}
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl mb-8 group aspect-video lg:aspect-[4/3]">
                        <img src="{{ $imgSrc }}" alt="{{ $e_title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-transparent"></div>
                        
                        <div class="absolute bottom-4 left-4">
                            <span class="px-3 py-1 bg-[#FF2A6D] text-white text-[10px] font-bold uppercase tracking-widest rounded-full shadow-lg">
                                {{ $e_category }}
                            </span>
                        </div>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black leading-tight mb-4 tracking-tight">{{ $e_title }}</h1>
                    
                    {{-- Info Grid --}}
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                <span class="text-lg">📅</span>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-0.5">Date & Time</p>
                                <p class="font-medium text-white">{{ date('l, d F Y', strtotime($e_date)) }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                                <span class="text-lg">📍</span>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-0.5">Venue</p>
                                <p class="font-medium text-white">{{ $e_loc }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Secure Badge Bottom --}}
                <div class="relative z-10 mt-12 pt-6 border-t border-white/10 flex items-center gap-2 opacity-60">
                    <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <span class="text-xs font-medium">Secure SSL Encrypted Transaction</span>
                </div>

                {{-- Decorative Circle (Ticket Punch) --}}
                <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#F8FAFC] rounded-full z-20 hidden lg:block"></div>
            </div>

            {{-- === BAGIAN KANAN: CHECKOUT FORM (LIGHT THEME) === --}}
            <div class="lg:w-7/12 bg-white relative p-8 md:p-12 flex flex-col justify-center">
                
                {{-- Ticket Punch Border Effect --}}
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-[80%] border-l-2 border-dashed border-slate-200 hidden lg:block"></div>

                <div class="max-w-md mx-auto w-full">
                    <h2 class="text-2xl font-black text-slate-900 mb-1">Order Summary</h2>
                    <p class="text-slate-500 text-sm mb-8">Complete your purchase details below.</p>

                    @if($isSoldOut)
                        {{-- SOLD OUT STATE --}}
                        <div class="bg-slate-50 rounded-3xl p-8 text-center border border-slate-100">
                            <div class="w-20 h-20 bg-slate-200 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl grayscale opacity-50">🎫</div>
                            <h3 class="text-xl font-bold text-slate-800">Tickets Sold Out</h3>
                            <p class="text-slate-500 text-sm mt-2 mb-6">We're sorry, there are no tickets available for this event right now.</p>
                            <a href="{{ url('/') }}" class="btn btn-block bg-slate-900 text-white hover:bg-slate-800 rounded-xl">Check Other Events</a>
                        </div>
                    @else
                        {{-- FORM START --}}
                        <form action="{{ route('events.payment') }}" method="POST" id="paymentForm">
                            @csrf
                            <input type="hidden" name="event_id" value="{{ $e_id }}">
                            <input type="hidden" name="event_name" value="{{ $e_title }}">
                            <input type="hidden" name="event_date" value="{{ $e_date }}">
                            <input type="hidden" name="price" value="{{ $e_price }}">

                            {{-- 1. USER DETAILS (Styled as Info Cards, not Inputs) --}}
                            <div class="mb-8">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 block">Buyer Information</label>
                                
                                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 flex items-center gap-4 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-[#FF2A6D] to-[#ff8fa3] flex items-center justify-center text-white font-bold">
                                        {{ substr($userName, 0, 1) }}
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-slate-900 truncate">{{ $userName }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $userEmail }}</p>
                                    </div>
                                    <div class="text-green-500" title="Verified Account">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                    {{-- Hidden Inputs --}}
                                    <input type="hidden" name="user_name" value="{{ $userName }}">
                                    <input type="hidden" name="user_email" value="{{ $userEmail }}">
                                    <input type="hidden" name="user_phone" value="{{ $userPhone }}">
                                </div>
                            </div>

                            {{-- 2. QUANTITY SELECTOR --}}
                            <div class="mb-8">
                                <div class="flex justify-between items-center mb-3">
                                    <label class="text-xs font-bold text-slate-400 uppercase tracking-wider">Select Tickets</label>
                                    <span class="text-[10px] font-bold text-[#FF2A6D] bg-rose-50 px-2 py-1 rounded-md border border-rose-100">
                                        {{ $e_quota }} Seats Left
                                    </span>
                                </div>

                                <div class="flex items-center justify-between p-4 rounded-2xl border border-slate-200 bg-white shadow-sm">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-slate-800">Regular Ticket</span>
                                        <span class="text-xs text-slate-500">IDR {{ number_format($e_price, 0, ',', '.') }} /pax</span>
                                    </div>

                                    <div class="flex items-center bg-slate-100 rounded-xl p-1">
                                        <button type="button" onclick="updateQty(-1)" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white text-slate-600 shadow-sm hover:text-[#FF2A6D] transition disabled:opacity-50">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                        </button>
                                        
                                        <input type="number" id="qtyInput" name="quantity" value="1" min="1" max="{{ $e_quota }}" 
                                            class="w-12 text-center bg-transparent border-none text-slate-800 font-bold focus:ring-0 p-0" readonly>
                                        
                                        <button type="button" onclick="updateQty(1)" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white text-slate-600 shadow-sm hover:text-[#FF2A6D] transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- 3. TOTAL & SUBMIT --}}
                            <div class="border-t border-dashed border-slate-200 pt-6 mt-6">
                                <div class="flex justify-between items-end mb-6">
                                    <span class="text-slate-500 font-medium text-sm">Total Payment</span>
                                    <span class="text-3xl font-black text-slate-900 tracking-tight" id="displayTotal">
                                        IDR {{ number_format($e_price, 0, ',', '.') }}
                                    </span>
                                    <input type="hidden" name="total_amount" id="inputTotalAmount" value="{{ $e_price }}">
                                </div>

                                <button type="submit" class="w-full bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold text-lg py-4 rounded-xl shadow-[0_10px_20px_-5px_rgba(255,42,109,0.4)] hover:shadow-[0_15px_30px_-5px_rgba(255,42,109,0.5)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3">
                                    <span>Pay Now</span>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </button>

                                <p class="text-center text-[10px] text-slate-400 mt-4">
                                    By continuing, you agree to Festify's Terms of Service.
                                </p>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT LOGIC (TIDAK DIUBAH) --}}
    <script>
        const pricePerTicket = {{ $e_price }};
        const maxQuota = {{ $e_quota }}; 
        const qtyInput = document.getElementById('qtyInput');
        const displayTotal = document.getElementById('displayTotal');
        const inputTotalAmount = document.getElementById('inputTotalAmount');

        function updateQty(change) {
            let currentQty = parseInt(qtyInput.value);
            let newQty = currentQty + change;
            let limit = maxQuota > 10 ? 10 : maxQuota;

            if (newQty >= 1 && newQty <= limit) {
                qtyInput.value = newQty;
                updateTotal(newQty);
            } else if (newQty > limit) {
                alert('Maksimal pembelian adalah ' + limit + ' tiket!');
            }
        }

        function updateTotal(qty) {
            let total = qty * pricePerTicket;
            let formattedTotal = new Intl.NumberFormat('id-ID', { 
                style: 'currency', 
                currency: 'IDR', 
                minimumFractionDigits: 0 
            }).format(total);

            if(displayTotal) displayTotal.innerText = formattedTotal;
            if(inputTotalAmount) inputTotalAmount.value = total;
        }
    </script>

@endsection