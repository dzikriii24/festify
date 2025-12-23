<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // Panggil model Event

class HomeController extends Controller
{
    public function index()
    {
        $events = Event::query()
            ->when(request('search'), function($query) {
                $query->where('nama_event', 'like', '%' . request('search') . '%');
            })
            ->when(request('location'), function($query) {
                $query->where('lokasi', 'like', '%' . request('location') . '%');
            })
            ->when(request('date'), function($query) {
                $query->whereDate('tanggal_event', request('date'));
            })
            ->orderBy('tanggal_event', 'asc')
            ->paginate(8); // Menggunakan paginate() bukan get()
    
        $locations = Event::distinct()->pluck('lokasi')->toArray();
    
        return view('welcome', compact('events', 'locations'));
    }
}