<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodePembayaran;
use Illuminate\Http\Request;

class MetodePembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
		$metode_pembayarans = MetodePembayaran::all();
		return view('admin.metodePembayaran.index', compact('metode_pembayarans'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        if (!isset($payload['nama'])) {
            return redirect()->route('metode-pembayaran.index')->with('error', 'Nama kategori wajib diisi.');
        }

        MetodePembayaran::create([
            'nama' => $payload['nama'],
        ]);

        return redirect()->route('admin.metode-pembayaran.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $payload = $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        if (!isset($payload['nama'])) {
            return redirect()->route('metode-pembayaran.index')->with('error', 'Nama metode pembayaran wajib diisi.');
        }

        $metode_pembayaran = MetodePembayaran::findOrFail($id);
        $metode_pembayaran->nama = $payload['nama'];
        $metode_pembayaran->save();

        return redirect()->route('admin.metode-pembayaran.index')->with('success', 'Metode Pembayaran berhasil diperbarui.');
    }
    /**
     * Remove the specified resource from storage.
     */
   public function destroy(string $id)
    {
        MetodePembayaran::destroy($id);
        return redirect()->route('admin.metode-pembayaran.index')->with('success', 'Metode Pembayaran berhasil dihapus.');
    }
}
