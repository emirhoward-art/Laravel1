<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Contact;
use App\Models\Service;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function home()
    {
        $totalProyek = Achievement::sum('jumlah');
        return view('home', compact('totalProyek'));
    }

    public function service()
    {
        $services = Service::all();
        return view('service', compact('services'));
    }

    public function about()
    {
        $achievements = Achievement::all();
        $labels = $achievements->pluck('kuartal');
        $values = $achievements->pluck('jumlah');
        $totalProyek = $achievements->sum('jumlah');

        return view('about', compact('labels', 'values', 'totalProyek'));
    }

    public function contact()
    {
        return view('contact');
    }

    public function storeContact(Request $request)
    {
    $validated = $request->validate([
        'name'    => 'required|string|max:100',
        'email'   => 'required|email|max:100',
        'message' => 'required|string',
    ]);

    Contact::create([
        'nama'  => $validated['name'],
        'email' => $validated['email'],
        'pesan' => $validated['message'],
    ]);

    return redirect()->route('contact')->with('sukses', 'Pesan Anda berhasil tersimpan, kami akan segera menghubungi Anda.');
    }

}