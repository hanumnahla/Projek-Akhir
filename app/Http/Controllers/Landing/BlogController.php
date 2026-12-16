<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        // Format data artikel untuk Blade
        $formatArtikel = function ($item) {
            $jumlahKata = str_word_count(strip_tags($item->content));
            $durasiMenit = max(1, ceil($jumlahKata / 200));

            return [
                'id' => $item->id,
                'slug' => $item->slug,
                'kategori' => $item->category,
                'judul' => $item->title,
                'deskripsi' => $item->excerpt,
                'gambar' => $item->image
                    ? asset('storage/' . $item->image)
                    : asset('landing/assets/img/blog/inner_b1.jpg'),
                'penulis' => $item->author?->name ?? 'Admin',
                'tanggal' => $item->published_at->translatedFormat('d F Y'),
                'durasi' => $durasiMenit . ' menit membaca',
            ];
        };

        // Query artikel yang sudah dipublikasikan
        $query = Article::with('author')
            ->where('status', 'Published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        // Fitur pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Pagination: 5 artikel per halaman
        $artikelPaginator = $query
            ->latest('published_at')
            ->paginate(5)
            ->withQueryString();

        $artikel = $artikelPaginator->getCollection()
            ->map($formatArtikel)
            ->values();

        // Menghitung jumlah artikel berdasarkan kategori
        $kategoriArtikel = Article::where('status', 'Published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->selectRaw('category, COUNT(*) as jumlah')
            ->groupBy('category')
            ->get()
            ->map(function ($item) {
                return [
                    'nama' => $item->category,
                    'jumlah' => $item->jumlah,
                ];
            });

        // Artikel terbaru untuk sidebar
        $artikelSidebar = Article::with('author')
            ->where('status', 'Published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(4)
            ->get()
            ->map($formatArtikel);

        // Artikel unggulan dan artikel lainnya
        $artikelUnggulan = $artikel->first();
        $artikelTerbaru = $artikel->skip(1)->values();

        return view('landing.blog', compact(
            'artikel',
            'artikelPaginator',
            'kategoriArtikel',
            'artikelUnggulan',
            'artikelTerbaru',
            'artikelSidebar'
        ));
    }

    public function detail($slug)
    {
        // Query artikel yang sudah dipublikasikan
        $queryArtikel = Article::with('author')
            ->where('status', 'Published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());

        // Artikel yang sedang dibuka
        $artikel = (clone $queryArtikel)
            ->where('slug', $slug)
            ->firstOrFail();

        // Artikel sebelumnya
        $sebelumnya = (clone $queryArtikel)
            ->where('published_at', '<', $artikel->published_at)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        // Artikel berikutnya
        $berikutnya = (clone $queryArtikel)
            ->where('published_at', '>', $artikel->published_at)
            ->orderBy('published_at')
            ->orderBy('id')
            ->first();

        // Artikel terkait berdasarkan kategori
        $artikelTerkait = (clone $queryArtikel)
            ->where('category', $artikel->category)
            ->where('id', '!=', $artikel->id)
            ->latest('published_at')
            ->take(2)
            ->get();

        // Kategori artikel
        $kategoriArtikel = (clone $queryArtikel)
            ->selectRaw('category, COUNT(*) as jumlah')
            ->groupBy('category')
            ->get();

        // Artikel terbaru untuk sidebar
        $artikelSidebar = (clone $queryArtikel)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('landing.blog-detail', compact(
            'artikel',
            'sebelumnya',
            'berikutnya',
            'artikelTerkait',
            'kategoriArtikel',
            'artikelSidebar'
        ));
    }
}
