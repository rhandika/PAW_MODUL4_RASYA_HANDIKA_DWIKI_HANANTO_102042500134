<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman katalog buku dengan fitur pencarian, filter, sorting, dan paginasi.
     */
    public function index(Request $request)
    {
        // TODO 3: Lengkapi logika index():
        // 1. Buat query pencarian berdasarkan judul, penulis, atau penerbit jika ada input 'search'
        // 2. Tambahkan filter penerbit dan filter ketersediaan stok jika ada input 'penerbit' / 'status'
        // 3. Tambahkan pengurutan data berdasarkan input 'sort' (judul, tahun, stok, default: latest)
        // 4. Lakukan paginasi 8 data dengan withQueryString()
        // 5. Ambil list penerbit unik untuk opsi dropdown filter
        // 6. Return view 'home' dengan data buku dan list penerbit
        $query = Buku::query();

        if ($request->has('search') && $request->input('search')) {
            $query->where('judul', 'like', '%' . $request->input('search') . '%')
                ->orWhere('penulis', 'like', '%' . $request->input('search') . '%')
                ->orWhere('penerbit', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('penerbit') && $request->input('penerbit')) {
            $query->where('penerbit', $request->input('penerbit'));
        }

        if ($request->has('status') && $request->input('status')) {
            if ($request->input('status') === 'tersedia') {
                $query->where('stok', '>', 0);
            } else {
                $query->where('stok', 0);
            }
        }

        switch ($request->input('sort')) {
            case 'judul':
                $query->orderBy('judul', 'asc');
                break;
            case 'tahun':
                $query->orderBy('tahun_terbit', 'desc');
                break;
            case 'stok':
                $query->orderBy('stok', 'desc');
                break;
            default:
                $query->latest();
        }

        $buku = $query->paginate(8);
        $listPenerbit = Buku::distinct()->pluck('penerbit');

        return view('home', compact('buku', 'listPenerbit'));
    }

    /**
     * Menampilkan halaman detail informasi sebuah buku untuk publik/mahasiswa.
     */
    public function show(Buku $buku)
    {
        // TODO 3: Kembalikan view 'home_show' membawa data $buku
        return view('home_show', compact('buku'));
    }
}
