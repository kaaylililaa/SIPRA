<?php

namespace App\Http\Controllers;
use App\Models\Kategori;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    
public function index(Request $request)
{
    $search = $request->input('search');

    $bukus = Buku::with('kategori')
        ->when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'like', "%{$search}%")
                    ->orWhere('nama_pengarang', 'like', "%{$search}%")
                    ->orWhere('nama_penerbit', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('kode_perpus', 'like', "%{$search}%");
            });
        })
        ->orderBy('created_at', 'desc')
        ->paginate(5)
        ->withQueryString();

    $totalBuku = Buku::count();

    return view('buku.index', compact('bukus', 'totalBuku'));
}

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();

        return view('buku.create', compact('kategoris'));
    }

   
public function store(Request $request)
{
    $validated = $request->validate([
        'kategori_id' => 'required|exists:kategori,id',
        'judul_buku' => 'required|string|max:255',
        'nama_pengarang' => 'required|string|max:255',
        'nama_penerbit' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer',
        'kode_perpus' => 'nullable|string|max:50',
        'isbn' => 'nullable|string|max:255',
        'gambar_sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    if ($request->hasFile('gambar_sampul')) {

        $file = $request->file('gambar_sampul');

        $folder = public_path('uploads/sampul');

        // Buat folder jika belum tersedia
        if (!File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        // Buat nama file unik
        $namaFile = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // Simpan gambar
        $file->move($folder, $namaFile);

        $validated['gambar_sampul'] = $namaFile;
    }

    Buku::create($validated);

    return redirect()
        ->route('buku.index')
        ->with('success', 'Buku berhasil ditambahkan.');
}

        public function show($id)
{
  $buku = Buku::with('kategori')->findOrFail($id);

    return view('buku.show', compact('buku'));
}

    public function edit($id)
{
    $buku = Buku::findOrFail($id);

    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view('buku.edit', compact('buku', 'kategoris'));
}

   public function update(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $request->validate([
        'judul_buku' => 'required|string|max:255',
        'nama_pengarang' => 'required|string|max:255',
        'nama_penerbit' => 'required|string|max:255',
        'tahun_terbit' => 'required|integer',
        'isbn' => 'nullable|string|max:50',
        'kategori_id' => 'required|exists:kategori,id',
        'gambar_sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $buku->judul_buku = $request->judul_buku;
    $buku->nama_pengarang = $request->nama_pengarang;
    $buku->nama_penerbit = $request->nama_penerbit;
    $buku->tahun_terbit = $request->tahun_terbit;
    $buku->isbn = $request->isbn;
    $buku->kategori_id = $request->kategori_id;


if ($request->hasFile('gambar_sampul')) {

    $file = $request->file('gambar_sampul');

    $filename = time() . '_' . $file->getClientOriginalName();

    // Pastikan folder tersedia
    $folder = public_path('uploads/sampul');

    if (!File::isDirectory($folder)) {
        File::makeDirectory($folder, 0755, true);
    }

    // Hapus sampul lama jika tersedia
    if ($buku->gambar_sampul) {
        $gambarLama = $folder . '/' . basename($buku->gambar_sampul);

        if (File::exists($gambarLama)) {
            File::delete($gambarLama);
        }
    }

    // Simpan sampul baru
    $file->move($folder, $filename);

    $buku->gambar_sampul = $filename;
}


    $buku->kode_perpus = $request->kode_perpus;
    $buku->judul_buku = $request->judul_buku;
$buku->nama_pengarang = $request->nama_pengarang;
$buku->nama_penerbit = $request->nama_penerbit;
$buku->tahun_terbit = $request->tahun_terbit;
$buku->isbn = $request->isbn;
$buku->kode_perpus = $request->kode_perpus;
$buku->kategori_id = $request->kategori_id;
    $buku->save();

    return redirect()
        ->route('buku.index')
        ->with('success', 'Data buku berhasil diperbarui.');
}

public function updateStatus(Request $request, Buku $buku)
{
    $request->validate([
        'status' => 'required|in:Tersedia,Tidak Tersedia',
    ]);

    $buku->status = $request->status;
    $buku->save();

    return redirect()
        ->route('buku.index')
        ->with('success', 'Status buku berhasil diperbarui.');
}

public function destroy(Buku $buku)
{
    // Hanya admin yang boleh menghapus buku
    if (!auth()->check() || auth()->user()->role !== 'admin') {
        abort(403, 'Kamu tidak memiliki izin untuk menghapus buku.');
    }

    // Periksa apakah buku masih terhubung dengan data peminjaman
    $masihDipinjam = DB::table('detail_pinjam')
        ->where('buku_id', $buku->id)
        ->exists();

    if ($masihDipinjam) {
        return redirect()
            ->route('buku.show', $buku->id)
            ->with('error', 'Buku tidak dapat dihapus karena masih terhubung dengan data peminjaman.');
    }

    // Hapus file sampul jika tersedia
    if ($buku->gambar_sampul) {
        $path = public_path('uploads/sampul/' . basename($buku->gambar_sampul));

        if (file_exists($path)) {
            unlink($path);
        }
    }

    // Hapus data buku
    $buku->delete();

    return redirect()
        ->route('buku.index')
        ->with('success', 'Buku berhasil dihapus.');
}

}
