<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Booking; // Pastikan Model Booking diimport
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * 1. HALAMAN UTAMA (HOME)
     * Menampilkan daftar event dengan fitur search & filter
     */
    public function index(Request $request)
    {
        // Query Dasar
        $query = Event::query();

        // Filter Pencarian (Nama atau Deskripsi)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_event', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter Lokasi
        if ($request->filled('location') && $request->location != 'All Location') {
            $query->where('lokasi', $request->location);
        }

        // Filter Tanggal
        if ($request->filled('date')) {
            $query->whereDate('tanggal_event', '>=', $request->date);
        }

        // Ambil Data (Pagination biar rapi kalau data banyak)
        $events = $query->orderBy('tanggal_event', 'asc')->paginate(6); 

        // Ambil Lokasi Unik untuk Dropdown Filter
        $locations = Event::select('lokasi')->distinct()->pluck('lokasi');

        // Event Rekomendasi (Untuk bagian bawah home)
        $allEvents = Event::inRandomOrder()->limit(3)->get();

        return view('welcome', compact('events', 'locations', 'allEvents'));
    }

    /**
     * 2. Menampilkan Form Create Event
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * 3. Menyimpan Event Baru ke Database
     */
    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'NamaEvent' => 'required|string|max:255',
            'Tanggal'   => 'required|date',
            'Lokasi'    => 'required|string',
            'Kategori'  => 'required',
            'Harga'     => 'required|numeric',
            'Deskripsi' => 'required',
            'gambar'    => 'required|url', // Asumsi input berupa link URL
            'kuota'     => 'required|numeric', // Nama input di form harus 'kuota' (kecil) atau sesuaikan
        ]);

        try {
            // Simpan ke Database
            Event::create([
                'nama_event'    => $request->NamaEvent,
                'tanggal_event' => $request->Tanggal,
                'lokasi'        => $request->Lokasi,
                'kategori'      => $request->Kategori,
                'harga'         => $request->Harga,
                'deskripsi'     => $request->Deskripsi,
                'image'         => $request->gambar,
                'kuota'         => $request->kuota, // Pastikan name di form create adalah 'kuota'
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            return redirect()->route('welcome')->with('success', 'Event berhasil dibuat!');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * 4. Detail Event
     */
    public function show($id)
    {
        // Ambil Event Utama
        $event = Event::findOrFail($id); 

        // Ambil Event Lain (Rekomendasi)
        $allEvents = Event::where('id', '!=', $id)
                          ->inRandomOrder()
                          ->limit(3)
                          ->get();

        return view('events.show', compact('event', 'allEvents'));
    }

    // ==========================================
    // BAGIAN TRANSAKSI / PEMBELIAN TIKET
    // ==========================================

    /**
     * 5. Halaman Beli Tiket (Pilih Jumlah)
     */
    public function showBuyTicket($id)
    {
        $event = Event::findOrFail($id);
        return view('events.buy', compact('event'));
    }

    /**
     * 6. Halaman Konfirmasi Pembayaran
     */
    public function showPaymentPage(Request $request)
    {
        $data = $request->all();

        // Hitung ulang total di server agar aman
        $qty = $request->input('quantity', 1);
        $price = $request->input('price', 0);
        $totalPrice = $price * $qty;

        $data['qty'] = $qty;
        $data['total_price'] = $totalPrice;
        $data['event_date'] = $request->input('event_date', now());

        // Pass data user agar tidak hilang di form hidden
        $data['user_name']  = $request->user_name;
        $data['user_email'] = $request->user_email;
        $data['user_phone'] = $request->user_phone;

        return view('events.payment', compact('data'));
    }

    /**
     * 7. Proses Checkout (Simpan ke DB & Receipt)
     */
    public function processCheckout(Request $request)
    {
        // Validasi
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'qty'      => 'required|integer|min:1',
        ]);

        try {
            // A. Ambil Data Event
            $event = Event::findOrFail($request->event_id);

            // B. Cek Stok Terakhir
            if ($event->kuota < $request->qty) {
                return back()->with('error', 'Yah, telat! Tiket baru saja habis atau kuota tidak cukup.');
            }

            // C. KURANGI KUOTA DI DATABASE
            $event->decrement('kuota', $request->qty);

            // D. SIMPAN KE TABEL BOOKING
            // Gunakan ID user yang login, jika tamu/guest bisa set default (misal 1) atau null
            $userId = Auth::id() ?? 1; 

            $booking = Booking::create([
                'transaction_id' => 'INV-' . strtoupper(Str::random(6)) . '-' . date('dmY'),
                'user_id'        => $userId,
                'event_id'       => $event->id,
                'qty'            => $request->qty,
                'total_price'    => $request->total_price, // Pastikan name di form payment adalah 'total_price'
                'payment_method' => $request->payment_method,
                'status'         => 'Paid'
            ]);

            // E. Siapkan Data untuk Tampilan Receipt
            // Kita gabungkan data dari database booking dengan data input user (nama, email, hp)
            $transaction = [
                'order_id'       => $booking->transaction_id,
                'transaction_date' => $booking->created_at,
                'buyer_name'     => $request->user_name ?? 'Guest User',
                'buyer_email'    => $request->user_email ?? '-',
                'buyer_phone'    => $request->user_phone ?? '-',
                'qty'            => $booking->qty,
                'total_price'    => $booking->total_price,
                'payment_method' => $booking->payment_method,
                'status'         => 'PAID',
            ];

            // F. Tampilkan Halaman Receipt
            return view('events.receipt', compact('event', 'transaction'));

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}