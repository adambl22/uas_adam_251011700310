<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::latest()->get();

        return view('alat.index', compact('alats'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'id_alat'    => ['required', 'string', 'max:50', 'unique:alats,id_alat'],
        'gambar'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'nama_alat'  => ['required', 'string', 'max:150'],
        'jenis'      => ['required', 'string', 'max:100'],
        'kondisi'    => ['required', \Illuminate\Validation\Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
        'lokasi'     => ['required', 'string', 'max:150'],
        'harga'      => ['nullable', 'numeric', 'min:0'],
        'stok'       => ['nullable', 'integer', 'min:0'],
        'deskripsi'  => ['nullable', 'string', 'max:2000'],
    ]);

    $data = $validated;

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
    }

    Alat::create($data);

    return redirect()->route('alat.index')
        ->with('success', 'Data peralatan berhasil ditambahkan.');
}

    public function show(Alat $alat)
    {
        return view('alat.show', compact('alat'));
    }

    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

    public function update(Request $request, Alat $alat)
{
    $validated = $request->validate([
        'id_alat' => [
            'required', 'string', 'max:50',
            \Illuminate\Validation\Rule::unique('alats', 'id_alat')->ignore($alat->id),
        ],
        'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'nama_alat' => ['required', 'string', 'max:150'],
        'jenis'     => ['required', 'string', 'max:100'],
        'kondisi'   => ['required', \Illuminate\Validation\Rule::in(['Baik', 'Rusak Ringan', 'Rusak Berat'])],
        'lokasi'    => ['required', 'string', 'max:150'],
        'harga'     => ['nullable', 'numeric', 'min:0'],
        'stok'      => ['nullable', 'integer', 'min:0'],
        'deskripsi' => ['nullable', 'string', 'max:2000'],
    ]);

    $data = $validated;

    if ($request->hasFile('gambar')) {
        if ($alat->gambar && \Illuminate\Support\Facades\Storage::disk('public')->exists($alat->gambar)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($alat->gambar);
        }
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
    } else {
        unset($data['gambar']);
    }

    $alat->update($data);

    return redirect()->route('alat.index')
        ->with('success', 'Data peralatan berhasil diperbarui.');
}

    public function destroy(Alat $alat)
    {
        if ($alat->gambar && Storage::disk('public')->exists($alat->gambar)) {
            Storage::disk('public')->delete($alat->gambar);
        }

        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $alats = Alat::orderBy('nama_alat')->get();

        $pdf = Pdf::loadView('alat.pdf', compact('alats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-data-peralatan-lab-' . date('YmdHis') . '.pdf');
    }
}