<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\SavedEvent;

use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Menampilkan Halaman Profil
     */
    public function profile()
    {
        // Pastikan file blade ada di: resources/views/user/profile.blade.php
        return view('user.profile');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        // 1. Logout dari Auth Laravel
        Auth::logout();

        // 2. Hapus Data Session Manual (Jika kamu pakai session 'Dzikri' atau 'user')
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Hapus session manual spesifik (opsional, biar bersih banget)
        Session::forget('user');
        Session::forget('Dzikri');

        // 3. Redirect ke Halaman Login / Home
        return redirect('/')->with('success', 'Berhasil logout. Sampai jumpa lagi!');
    }

    /**
     * Halaman Dummy (Placeholder untuk menu sidebar lainnya)
     */
    public function history()
    {
        // Ambil booking milik user yang sedang login, urutkan dari yang terbaru
        $bookings = Booking::with('event')
                    ->where('user_id', auth()->id())
                    ->latest()
                    ->get();
    
        return view('user.history', compact('bookings'));
    }

    public function saved()
    {
        // Ambil data saved event milik user yang login
        $savedEvents = SavedEvent::with('event')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->get();
    
        return view('user.saved', compact('savedEvents'));
    }
    
    // Tambahkan Function Hapus (Opsional, untuk tombol sampah)
    public function removeSaved($id)
    {
        // Hapus data berdasarkan ID saved_event dan User yang login (biar aman)
        SavedEvent::where('id', $id)->where('user_id', auth()->id())->delete();
        
        return back()->with('success', 'Event removed from wishlist.');
    }


    public function calendar()
{
    // 1. Setup Tanggal
    $currentDate = Carbon::now();
    $daysInMonth = $currentDate->daysInMonth;
    $startDayOfWeek = $currentDate->copy()->startOfMonth()->dayOfWeek;

    // 2. Ambil Semua Booking User Bulan Ini (Status Paid)
    $bookings = Booking::with('event')
                ->where('user_id', auth()->id())
                ->where('status', 'Paid') // Hanya yang sudah lunas
                ->whereHas('event', function($q) use ($currentDate) {
                    $q->whereYear('tanggal_event', $currentDate->year)
                      ->whereMonth('tanggal_event', $currentDate->month);
                })
                ->get();

    // 3. GROUPING DATA PER TANGGAL (PENTING!)
    // Hasil: [ '5' => [Event A], '20' => [Event B, Event C] ]
    $eventsByDate = [];
    foreach ($bookings as $book) {
        if ($book->event) {
            $day = Carbon::parse($book->event->tanggal_event)->day; // Ambil angka tanggal (misal: 5)
            $eventsByDate[$day][] = $book; // Masukkan ke array tanggal tersebut
        }
    }

    // 4. Sidebar Upcoming (Sama seperti sebelumnya)
    $upcomingEvents = Booking::with('event')
                ->where('user_id', auth()->id())
                ->where('status', 'Paid')
                ->whereHas('event', function($q) {
                    $q->where('tanggal_event', '>=', now());
                })
                ->get()
                ->sortBy(function($book) {
                    return $book->event->tanggal_event;
                })
                ->take(5);

    return view('user.calendar', compact('currentDate', 'daysInMonth', 'startDayOfWeek', 'eventsByDate', 'upcomingEvents'));
}
    public function toggleSaved($id)
{
    $user_id = auth()->id();

    // Cek apakah sudah ada di database
    $existingSave = SavedEvent::where('user_id', $user_id)
                              ->where('event_id', $id)
                              ->first();

    if ($existingSave) {
        // Kalau sudah ada, HAPUS (Unlove)
        $existingSave->delete();
        $message = 'Event dihapus dari wishlist.';
    } else {
        // Kalau belum ada, BUAT BARU (Love)
        SavedEvent::create([
            'user_id' => $user_id,
            'event_id' => $id
        ]);
        $message = 'Event berhasil disimpan ke wishlist!';
    }

    // Kembali ke halaman sebelumnya
    return back()->with('success', $message);
}


}