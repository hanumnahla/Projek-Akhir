<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil event Published beserta kategori dan induknya.
        $events = Event::with('category.parent')
            ->where('status', 'Published')
            ->get()
            ->map(function ($event) {
                $kategori = $event->category;

                // Jika event masuk subkategori, tampilkan nama induknya.
                $namaKategori = $kategori?->parent?->name
                    ?? $kategori?->name
                    ?? 'Lainnya';

                $lokasi = trim($event->location);

                return [
                    'id' => $event->id,
                    'judul' => $event->name,
                    'kategori' => $namaKategori,
                    'gambar' => $event->poster
                        ? 'storage/' . $event->poster
                        : 'landing/assets/img/event-default.png',
                    'tanggal' => $event->event_date,
                    'jam' => $event->start_time,
                    'kota' => $lokasi,
                    'tipe' => strcasecmp($lokasi, 'Online') === 0
                        ? 'Online'
                        : 'Offline',
                    'harga' => $event->price,
                    'deskripsi' => $event->description,
                    'penyelenggara' => $event->organizer,
                    'kuota' => $event->quota,
                ];
            });

        // Parameter pencarian dan filter.
        $q = strtolower(trim($request->query('q', '')));
        $kategori = $request->query('kategori', '');
        $jenis = $request->query('jenis', '');
        $kota = $request->query('kota', '');
        $urut = $request->query('urut', 'terdekat');

        // Pencarian dan filter event.
        $hasil = $events->filter(function ($event) use ($q, $kategori, $jenis, $kota) {
            if (
                $q !== '' &&
                !str_contains(strtolower($event['judul']), $q) &&
                !str_contains(strtolower($event['deskripsi'] ?? ''), $q)
            ) {
                return false;
            }

            if ($kategori !== '' && $event['kategori'] !== $kategori) {
                return false;
            }

            if ($kota !== '' && $event['kota'] !== $kota) {
                return false;
            }

            if ($jenis === 'gratis' && $event['harga'] != 0) {
                return false;
            }

            if ($jenis === 'berbayar' && $event['harga'] == 0) {
                return false;
            }

            if ($jenis === 'online' && $event['tipe'] !== 'Online') {
                return false;
            }

            if ($jenis === 'offline' && $event['tipe'] !== 'Offline') {
                return false;
            }

            return true;
        });

        // Pengurutan event.
        $hasil = match ($urut) {
            'termurah' => $hasil->sortBy('harga'),
            'termahal' => $hasil->sortByDesc('harga'),
            default => $hasil->sortBy([
                ['tanggal', 'asc'],
                ['jam', 'asc'],
            ]),
        };

        $hasil = $hasil->values();

        $daftarKategori = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'kode' => $category->name,
                    'label' => $category->name,
                    'img' => $category->banner,
                    'ikon' => 'fas fa-th-large',
                    'bg' => 'linear-gradient(135deg, #1e293b 0%, #334155 100%)',
                ];
            });

        $daftarKategori->prepend([
            'kode' => '',
            'label' => 'Semua Event',
            'img' => 'cat-semua.png',
            'ikon' => 'fas fa-th-large',
            'bg' => 'linear-gradient(135deg, #1e293b 0%, #334155 100%)',
        ]);

        $daftarJenis = [
            'gratis' => 'Gratis',
            'berbayar' => 'Berbayar',
            'online' => 'Online',
            'offline' => 'Offline',
        ];

        // Lokasi event yang tersedia.
        $daftarKota = Event::where('status', 'Published')
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->distinct()
            ->orderBy('location')
            ->pluck('location')
            ->toArray();

        $daftarUrut = [
            'terdekat' => 'Tanggal terdekat',
            'termurah' => 'Harga terendah',
            'termahal' => 'Harga tertinggi',
        ];

        // Mempertahankan parameter filter lainnya.
        $link = fn(array $ubah) => $request->fullUrlWithQuery($ubah);

        return view('landing.event', compact(
            'events',
            'hasil',
            'q',
            'kategori',
            'jenis',
            'kota',
            'urut',
            'daftarKategori',
            'daftarJenis',
            'daftarKota',
            'daftarUrut',
            'link'
        ));
    }
}
