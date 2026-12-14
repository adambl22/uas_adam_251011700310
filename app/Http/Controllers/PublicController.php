<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featured     = Alat::where('stok', '>', 0)->latest()->take(6)->get();
        $totalProduk  = Alat::count();
        $kondisiBaik  = Alat::where('kondisi', 'Baik')->count();
        $totalKategori = Alat::distinct('jenis')->count('jenis');

        return view('public.home', compact('featured', 'totalProduk', 'kondisiBaik', 'totalKategori'));
    }

    public function product(Request $request)
    {
        $query = Alat::query();

        if ($request->filled('q')) {
            $query->where('nama_alat', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $alats     = $query->latest()->get();
        $jenisList = Alat::distinct()->pluck('jenis')->filter()->values();

        return view('public.product', compact('alats', 'jenisList'));
    }

    public function productDetail(Alat $alat)
    {
        $related = Alat::where('jenis', $alat->jenis)
            ->where('id', '!=', $alat->id)
            ->take(4)
            ->get();

        return view('public.product-detail', compact('alat', 'related'));
    }

    public function about()
    {
        $totalProduk   = Alat::count();
        $totalKategori = Alat::distinct('jenis')->count('jenis');

        return view('public.about', compact('totalProduk', 'totalKategori'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactSend(Request $request)
    {
        $request->validate([
            'nama'   => ['required', 'string', 'max:100'],
            'email'  => ['required', 'email'],
            'subjek' => ['required', 'string', 'max:150'],
            'pesan'  => ['required', 'string', 'max:1000'],
        ]);

        return redirect()->route('public.contact')
            ->with('success', 'Terima kasih! Pesan Anda telah kami terima. Tim LabMart akan menghubungi Anda segera.');
    }
}