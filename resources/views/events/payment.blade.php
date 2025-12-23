@extends('layouts.master')

@section('title', 'Secure Checkout')

@section('content')

    {{-- BACKGROUND WRAPPER --}}
    <div class="min-h-screen bg-[#F8FAFC] pt-20 pb-24 relative">
        
        {{-- Background Decoration (Subtle Blobs) --}}
        <div class="fixed top-0 left-0 w-full h-[50vh] bg-gradient-to-b from-slate-100 to-transparent -z-20 pointer-events-none"></div>
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-rose-500/5 rounded-full blur-[120px] -z-10 pointer-events-none"></div>
        <div class="fixed bottom-[-10%] left-[-5%] w-[500px] h-[500px] bg-indigo-500/5 rounded-full blur-[120px] -z-10 pointer-events-none"></div>

        <div class="container mx-auto px-4 md:px-6">
            
            {{-- HEADER SECTION --}}
            <div class="max-w-6xl mx-auto mb-10">
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-slate-800 transition-colors mb-6 text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Order Details
                </a>
                <h1 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Payment Method</h1>
                <p class="text-slate-500 mt-2">Select a secure payment method to complete your purchase.</p>
            </div>

            <form action="{{ route('events.checkout') }}" method="POST">
                @csrf
                
                {{-- DATA HIDDEN (DO NOT TOUCH) --}}
                <input type="hidden" name="event_id" value="{{ $data['event_id'] }}">
                <input type="hidden" name="event_name" value="{{ $data['event_name'] }}">
                <input type="hidden" name="event_date" value="{{ $data['event_date'] }}">
                <input type="hidden" name="price" value="{{ $data['price'] }}">
                <input type="hidden" name="qty" value="{{ $data['qty'] }}">
                <input type="hidden" name="total_price" value="{{ $data['total_price'] }}">

                <input type="hidden" name="user_name" value="{{ $data['user_name'] ?? auth()->user()->name ?? 'Guest' }}">
                <input type="hidden" name="user_email" value="{{ $data['user_email'] ?? auth()->user()->email ?? '-' }}">
                <input type="hidden" name="user_phone" value="{{ $data['user_phone'] ?? auth()->user()->nohp ?? '-' }}">

                <div class="flex flex-col lg:flex-row gap-8 max-w-6xl mx-auto relative">

                    {{-- === LEFT COLUMN: PAYMENT METHODS === --}}
                    <div class="w-full lg:w-7/12 xl:w-2/3 space-y-8">
                        
                        {{-- Group: Virtual Account --}}
                        <div>
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                                Bank Transfer (Virtual Account)
                            </h3>
                            
                            <div class="space-y-4">
                                {{-- BCA --}}
                                <label class="relative flex items-center p-5 bg-white rounded-2xl border-2 border-transparent shadow-[0_4px_20px_rgba(0,0,0,0.03)] cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.01] has-[:checked]:border-[#FF2A6D] has-[:checked]:bg-rose-50/10 group">
                                    <input type="radio" name="payment_method" value="BCA Virtual Account" class="peer sr-only" checked>
                                    
                                    {{-- Logo Container --}}
                                    <div class="w-16 h-10 bg-white rounded-lg border border-slate-100 flex items-center justify-center p-1 shadow-sm mr-5 group-hover:border-slate-200 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" class="h-full w-full object-contain" alt="BCA">
                                    </div>
                                    
                                    {{-- Text --}}
                                    <div class="flex-1">
                                        <span class="block font-bold text-slate-800 text-lg group-has-[:checked]:text-[#FF2A6D]">BCA Virtual Account</span>
                                        <span class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3 h-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Automatic Verification
                                        </span>
                                    </div>

                                    {{-- Custom Radio Circle --}}
                                    <div class="w-6 h-6 rounded-full border-2 border-slate-200 peer-checked:border-[#FF2A6D] peer-checked:bg-[#FF2A6D] flex items-center justify-center transition-all">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-all transform scale-50 peer-checked:scale-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </label>

                                {{-- Mandiri --}}
                                <label class="relative flex items-center p-5 bg-white rounded-2xl border-2 border-transparent shadow-[0_4px_20px_rgba(0,0,0,0.03)] cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.01] has-[:checked]:border-[#FF2A6D] has-[:checked]:bg-rose-50/10 group">
                                    <input type="radio" name="payment_method" value="Mandiri Virtual Account" class="peer sr-only">
                                    
                                    <div class="w-16 h-10 bg-white rounded-lg border border-slate-100 flex items-center justify-center p-1 shadow-sm mr-5 group-hover:border-slate-200 transition">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" class="h-full w-full object-contain" alt="Mandiri">
                                    </div>
                                    
                                    <div class="flex-1">
                                        <span class="block font-bold text-slate-800 text-lg group-has-[:checked]:text-[#FF2A6D]">Mandiri Virtual Account</span>
                                        <span class="text-xs text-slate-400 flex items-center gap-1 mt-0.5">
                                            <svg class="w-3 h-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            Automatic Verification
                                        </span>
                                    </div>

                                    <div class="w-6 h-6 rounded-full border-2 border-slate-200 peer-checked:border-[#FF2A6D] peer-checked:bg-[#FF2A6D] flex items-center justify-center transition-all">
                                        <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-all transform scale-50 peer-checked:scale-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Group: E-Wallet --}}
                        <div>
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                Instant Payment (QRIS)
                            </h3>
                            
                            <label class="relative flex items-center p-5 bg-white rounded-2xl border-2 border-transparent shadow-[0_4px_20px_rgba(0,0,0,0.03)] cursor-pointer transition-all duration-300 hover:shadow-lg hover:scale-[1.01] has-[:checked]:border-[#FF2A6D] has-[:checked]:bg-rose-50/10 group">
                                <input type="radio" name="payment_method" value="GoPay / QRIS" class="peer sr-only">
                                
                                <div class="w-16 h-10 bg-white rounded-lg border border-slate-100 flex items-center justify-center p-1 shadow-sm mr-5 group-hover:border-slate-200 transition">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d1/Qris_logo.svg/1200px-Qris_logo.svg.png" class="h-full w-full object-contain" alt="QRIS">
                                </div>
                                
                                <div class="flex-1">
                                    <span class="block font-bold text-slate-800 text-lg group-has-[:checked]:text-[#FF2A6D]">QRIS (GoPay/OVO/Dana)</span>
                                    <span class="text-xs text-slate-400 mt-0.5">Scan & Pay Instantly</span>
                                </div>

                                <div class="w-6 h-6 rounded-full border-2 border-slate-200 peer-checked:border-[#FF2A6D] peer-checked:bg-[#FF2A6D] flex items-center justify-center transition-all">
                                    <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100 transition-all transform scale-50 peer-checked:scale-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- === RIGHT COLUMN: SUMMARY === --}}
                    <div class="w-full lg:w-5/12 xl:w-1/3">
                        <div class="sticky top-8">
                            {{-- Receipt Card --}}
                            <div class="bg-white rounded-3xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] overflow-hidden border border-slate-100 relative">
                                
                                {{-- Ticket Perforation Visual --}}
                                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-[#FF2A6D] to-indigo-500"></div>

                                <div class="p-8">
                                    <h3 class="font-black text-slate-900 text-xl mb-6 flex justify-between items-center">
                                        Summary
                                        <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded border border-slate-200 uppercase tracking-widest">ID-{{ rand(1000,9999) }}</span>
                                    </h3>

                                    {{-- Item --}}
                                    <div class="flex gap-4 mb-6">
                                        <div class="w-14 h-14 bg-slate-50 rounded-xl flex items-center justify-center text-2xl shrink-0 border border-slate-100">
                                            🎫
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 leading-tight line-clamp-2">{{ $data['event_name'] }}</h4>
                                            <p class="text-xs text-slate-500 mt-1 font-medium">{{ date('d M Y', strtotime($data['event_date'])) }}</p>
                                        </div>
                                    </div>

                                    {{-- Calculation --}}
                                    <div class="space-y-3 py-6 border-t border-dashed border-slate-200">
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-500">Ticket Price</span>
                                            <span class="font-bold text-slate-700">Rp {{ number_format($data['price'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-500">Quantity</span>
                                            <span class="font-bold text-slate-700">x {{ $data['qty'] }}</span>
                                        </div>
                                        <div class="flex justify-between text-sm">
                                            <span class="text-slate-500">Platform Fee</span>
                                            <span class="font-bold text-green-500">Free</span>
                                        </div>
                                    </div>

                                    {{-- Total --}}
                                    <div class="bg-slate-50 rounded-2xl p-4 flex justify-between items-center border border-slate-100">
                                        <span class="text-sm font-bold text-slate-500 uppercase tracking-wider">Total</span>
                                        <span class="text-2xl font-black text-[#FF2A6D]">
                                            Rp {{ number_format($data['total_price'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Security Footer --}}
                                <div class="bg-slate-50 px-8 py-4 border-t border-slate-100 flex items-center justify-center gap-2 text-xs text-slate-400">
                                    <svg class="w-3 h-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>256-bit SSL Encrypted Payment</span>
                                </div>
                            </div>

                            {{-- Pay Button --}}
                            <button type="submit" class="w-full mt-6 bg-[#FF2A6D] hover:bg-[#d91a55] text-white font-bold rounded-xl py-4 text-lg shadow-[0_10px_20px_-5px_rgba(255,42,109,0.4)] hover:shadow-[0_15px_30px_-5px_rgba(255,42,109,0.5)] hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-2 group">
                                <span>Complete Payment</span>
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </button>
                            
                            <p class="text-center text-[10px] text-slate-400 mt-4">By clicking the button, you agree to our Terms & Conditions.</p>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

@endsection