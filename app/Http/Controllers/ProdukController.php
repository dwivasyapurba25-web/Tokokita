<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $data_produk = Produk::all();
        return view('produk.index', compact('data_produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama_produk' => 'required|min:3',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $validateData['gambar'] = $request->file('gambar')
                                            ->store('produk_images', 'public');
        }

        // Simpan ke database
        Produk::create($validateData);

        return redirect('/produk')
                ->with('success', 'Produk berhasil ditambahkan!');
    }

    // Method untuk menampilkan Form Edit yang sudah terisi data lama
    public function edit($id)
    {
        // Cari data berdasarkan ID, jika tidak ada, otomatis error 404.
        $produk = Produk::findOrFail($id);

        // Kirim data $produk tungggal ini ke view edit
        return view('produk.edit', compact('produk'));
    }

    // Method untuk menyimpan perubahan data ke database
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validateData = $request->validate([
            'nama_produk' => 'required|min:3',
            'harga' => 'required|numeric',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Jika user memilih gambar baru
        if ($request->hasFile('gambar')) {

            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            // Upload gambar baru
            $validateData['gambar'] = $request->file('gambar')
                                            ->store('produk_images', 'public');
        } else {
            // Tetap gunakan gambar lama
            $validateData['gambar'] = $produk->gambar;
        }

        $produk->update($validateData);

        return redirect('/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete(); // Menghapus data secara permanen dari database
        return redirect('/produk');
    }

    public function cetakPdf()
    {
        // Mengambil semua data produk
        $produk = Produk::all();

        // Me-load tampilan blade (yang akan kita buat) dan mengirimkan data produk
        $pdf = Pdf::loadView('produk.pdf', compact('produk'));

        // Memberi instruksi ke browser untuk langsung mengunduh file
        return $pdf->download('Laporan-Inventaris-TokoKita.pdf');

        // Opsional: Jika ingin PDF dibuka di browser (preview) tanpa langsung di download, gunakan:
        // Return $pdf->stream('Laporan-Inventaris-TokoKita.pdf');
    }
}
