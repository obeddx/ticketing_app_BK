<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Kategori::all();

        $events = Event::withMin('tikets', 'harga')
            ->when($request->kategori, function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori);
            })
            ->latest()
            ->get();

        
    

        return view('home', compact('categories', 'events'));
    }
}
