@extends('layouts.master')

@section('title', 'E-Ticket - ' . $event['nama_event'])

@section('content')

    <div class="min-h-screen bg-[#0F172A] py-12 px-4 relative flex items-center justify-center overflow-hidden">
        
        {{-- Background Ambiance --}}
        <div class="absolute inset-0 w-full h-full">
            <div class="absolute top-[-10%] left-[20%] w-[500px] h-[500px] bg-[#FF2A6D] rounded-full blur-[150px] opacity-20 animate-pulse"></div>
            <div class="absolute bottom-[-10%] right-[10%] w-[500px] h-[500px] bg-indigo-600 rounded-full blur-[150px] opacity-20"></div>
            {{-- Noise Texture overlay for realism --}}
            <div class="absolute inset-0 opacity-[0.03] bg-[url('https://grainy-gradients.vercel.app/noise.svg')]"></div>
        </div>

        <div class="container mx-auto relative z-10 max-w-5xl">
            
            {{-- Success Header --}}
            <div class="text-center mb-10 space-y-4">
                <div class="inline-flex items-center justify-center p-3 bg-green-500/10 rounded-full ring-1 ring-green-500/50 backdrop-blur-md mb-2">
                    <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h1 class="text-4xl md:text-5xl font-black text-white tracking-tight">Payment Successful</h1>
                <p class="text-slate-400 text-lg">Your ticket is ready, <span class="text-[#FF2A6D] font-bold">{{ $transaction['buyer_name'] }}</span>! Get ready to rock.</p>
            </div>

            {{-- TICKET CONTAINER --}}
            <div class="relative w-full drop-shadow-2xl">
                <div class="flex flex-col md:flex-row bg-white rounded-[2.5rem] overflow-hidden">
                    
                    {{-- === BAGIAN KIRI: EVENT DETAILS (Main Ticket) === --}}
                    {{-- Dark Theme for premium feel --}}
                    <div class="md:w-[70%] bg-slate-900 text-white relative p-8 md:p-10 flex flex-col justify-between overflow-hidden">
                        
                        {{-- Decorative Elements --}}
                        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-[0.03] rounded-bl-full pointer-events-none"></div>
                        <div class="absolute bottom-0 left-0 w-40 h-40 bg-[#FF2A6D] opacity-[0.1] blur-3xl pointer-events-none"></div>

                        {{-- Top Row --}}
                        <div class="flex justify-between items-start mb-8 relative z-10">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold tracking-[0.2em] text-slate-400 uppercase mb-1">Event Name</span>
                                <h2 class="text-3xl md:text-4xl font-black uppercase leading-none text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400">
                                    {{ $event['nama_event'] }}
                                </h2>
                                <span class="mt-2 inline-block px-3 py-1 rounded-lg bg-[#FF2A6D]/20 border border-[#FF2A6D]/30 text-[#FF2A6D] text-xs font-bold uppercase tracking-wider w-fit">
                                    {{ $event['kategori'] ?? 'General Access' }}
                                </span>
                            </div>
                            <div class="hidden sm:block text-right">
                                <img src="{{ asset('icons/icon-512x512.png') }}" alt="Festify" class="w-12 h-12 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                            </div>
                        </div>

                        {{-- Middle Row (Info Grid) --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-6 mb-10 relative z-10 border-t border-white/10 pt-6">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Date</p>
                                <p class="text-lg font-bold">{{ date('d M Y', strtotime($event['tanggal_event'])) }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Time</p>
                                <p class="text-lg font-bold">Open Gate 10:00</p> {{-- Bisa diganti variabel jam --}}
                            </div>
                            <div class="col-span-2 sm:col-span-1">
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Location</p>
                                <p class="text-lg font-bold truncate">{{ $event['lokasi'] }}</p>
                            </div>
                        </div>

                        {{-- Bottom Row (Buyer Info) --}}
                        <div class="relative z-10 bg-white/5 rounded-2xl p-5 border border-white/5 backdrop-blur-sm flex flex-col sm:flex-row justify-between gap-4">
                            <div>
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Ticket Holder</p>
                                <p class="text-base font-bold text-white">{{ $transaction['buyer_name'] }}</p>
                                <p class="text-xs text-slate-400">{{ $transaction['buyer_email'] }}</p>
                            </div>
                            <div class="sm:text-right">
                                <p class="text-[10px] uppercase font-bold text-slate-500 tracking-wider mb-1">Booking Ref</p>
                                <p class="text-xl font-mono text-[#FF2A6D] tracking-widest">#{{ $transaction['order_id'] }}</p>
                            </div>
                        </div>

                        {{-- Cutout Circle (Desktop: Right Side) --}}
                        <div class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#0F172A] rounded-full z-20 hidden md:block"></div>
                        {{-- Cutout Circle (Mobile: Bottom Side) --}}
                        <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-[#0F172A] rounded-full z-20 md:hidden"></div>
                    </div>

                    {{-- === BAGIAN KANAN: STUB / QR CODE === --}}
                    {{-- Light Theme for contrast (Scanning area) --}}
                    <div class="md:w-[30%] bg-slate-50 p-8 relative flex flex-col items-center justify-center border-l-0 md:border-l-2 border-t-2 md:border-t-0 border-dashed border-slate-300">
                        
                        {{-- Cutout Circle Matcher --}}
                        <div class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 bg-[#0F172A] rounded-full z-20 hidden md:block"></div>
                        <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 bg-[#0F172A] rounded-full z-20 md:hidden"></div>

                        <div class="text-center w-full">
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.3em] mb-6">Admit One</p>
                            
                            {{-- QR Code Card --}}
                            <div class="bg-white p-4 rounded-2xl shadow-lg shadow-slate-200 mb-6 mx-auto w-fit group cursor-pointer">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $transaction['order_id'] }}" 
                                     alt="QR Code" 
                                     class="w-32 h-32 md:w-36 md:h-36 object-contain mix-blend-multiply group-hover:scale-105 transition-transform duration-300">
                            </div>

                            <div class="space-y-1 mb-6">
                                <p class="text-xs text-slate-400 uppercase font-bold">Total Paid</p>
                                <p class="text-xl font-black text-slate-900">IDR {{ number_format($transaction['total_price'], 0, ',', '.') }}</p>
                                <p class="text-[10px] text-slate-400">{{ $transaction['payment_method'] }}</p>
                            </div>

                            <div class="flex flex-col gap-3 w-full">
                                <button onclick="window.print()" class="btn btn-sm btn-outline w-full rounded-xl border-slate-300 text-slate-600 hover:bg-slate-800 hover:text-white hover:border-slate-800 transition-all">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    Download / Print
                                </button>
                                <a href="{{ url('/') }}" class="btn btn-sm w-full bg-[#FF2A6D] hover:bg-[#d91a55] border-none text-white rounded-xl shadow-lg shadow-rose-200">
                                    Back to Home
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <p class="text-center text-slate-500 text-xs mt-8 opacity-60">
                Please show this QR code at the entrance.<br>
                &copy; {{ date('Y') }} Festify Inc.
            </p>

        </div>
    </div>

    {{-- SCRIPT NOTIFIKASI (TIDAK DIUBAH, HANYA FORMATTING) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (!("Notification" in window)) {
                return;
            }
            if (Notification.permission === "granted") {
                showSuccessNotification();
            } else if (Notification.permission !== "denied") {
                Notification.requestPermission().then(function (permission) {
                    if (permission === "granted") {
                        showSuccessNotification();
                    }
                });
            }
        });

        function showSuccessNotification() {
            const title = "🎉 Payment Successful!";
            const options = {
                body: "Your ticket for {{ $event['nama_event'] }} is ready.",
                icon: "{{ asset('images/icons/icon-512x512.png') }}",
                vibrate: [200, 100, 200],
                tag: "payment-success"
            };
            const notification = new Notification(title, options);
            notification.onclick = function(event) {
                event.preventDefault();
                window.open("{{ route('user.history') }}", "_blank");
            };
        }
    </script>
@endsection