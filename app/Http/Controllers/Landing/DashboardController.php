<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil event yang sudah dipublikasikan
        $dataEvent = Event::with('category')
            ->where('status', 'Published')
            ->latest()
            ->get();

        // Hitung jumlah pendaftar setiap event
        $pendaftar = DB::table('registrations')
            ->select('event_id', DB::raw('COUNT(*) as total'))
            ->groupBy('event_id')
            ->pluck('total', 'event_id');

        // Tiga event dengan pendaftar terbanyak menjadi rekomendasi
        $unggulanIds = $dataEvent
            ->sortByDesc(fn($event) => $pendaftar->get($event->id, 0))
            ->take(3)
            ->pluck('id')
            ->all();

        // Sesuaikan data database dengan format kartu-event.blade.php
        $events = $dataEvent->map(function ($event) use ($pendaftar, $unggulanIds) {
            return [
                'id' => $event->id,
                'judul' => $event->name,
                'kategori' => $event->category?->name ?? 'Lainnya',
                'gambar' => $event->poster
                    ? 'storage/' . $event->poster
                    : 'img/event-default.png',
                'tanggal' => $event->event_date,
                'jam' => substr((string) $event->start_time, 0, 5),
                'kota' => $event->location,
                'harga' => $event->price,
                'pendaftar' => $pendaftar->get($event->id, 0),
                'dibuat' => $event->created_at?->toDateString() ?? '',
                'unggulan' => in_array($event->id, $unggulanIds),
            ];
        })->toArray();

        // Gambar kategori
        $gambarKategori = [
            'Seminar' => 'cat-seminar.png',
            'Workshop' => 'cat-workshop.png',
            'Webinar' => 'cat-webinar.png',
            'Kompetisi' => 'cat-kompetisi.png',
            'Hiburan' => 'cat-hiburan.png',
            'Gathering' => 'cat-gathering.png',
        ];

        // Ambil kategori induk dari database
        $kategori = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get()
            ->map(function ($category) use ($gambarKategori) {
                return [
                    'judul' => $category->name,
                    'img' => $gambarKategori[$category->name]
                        ?? 'cat-default.png',
                ];
            })->toArray();

        // Pengambilan maksimal 3 event
        $ambil = fn(array $list, int $n = 3) =>
            array_slice(array_values($list), 0, $n);

        $hariIni = now()->toDateString();

        // Event populer
        $populer = $events;
        usort(
            $populer,
            fn($a, $b) =>
                $b['pendaftar'] <=> $a['pendaftar']
        );

        // Event terbaru
        $terbaru = $events;
        usort(
            $terbaru,
            fn($a, $b) =>
                strcmp($b['dibuat'], $a['dibuat'])
        );

        // Event gratis
        $gratis = array_filter(
            $events,
            fn($e) =>
                $e['harga'] == 0
        );

        usort(
            $gratis,
            fn($a, $b) =>
                strcmp($b['dibuat'], $a['dibuat'])
        );

        // Event mendatang
        $mendatang = array_filter(
            $events,
            fn($e) =>
                $e['tanggal'] >= $hariIni
        );

        usort(
            $mendatang,
            fn($a, $b) =>
                strcmp($a['tanggal'], $b['tanggal'])
        );

        // Event rekomendasi
        $rekomendasi = array_filter(
            $events,
            fn($e) =>
                $e['unggulan']
        );

        // Blok event landing page
        $blokEvent = [
            ['populer', 'Paling Diminati', 'Event Populer', $ambil($populer), '/events'],
            ['terbaru', 'Baru Dipublikasikan', 'Event Terbaru', $ambil($terbaru), '/events'],
            ['gratis', 'Tanpa Biaya', 'Event Gratis', $ambil($gratis), '/events?jenis=gratis'],
            ['mendatang', 'Segera Hadir', 'Event Mendatang', $ambil($mendatang), '/events?urut=terdekat'],
            ['rekomendasi', 'Pilihan Kami', 'Rekomendasi Event', $ambil($rekomendasi), '/events'],
        ];

        // Filter cepat
        $filterCepat = [
            ['label' => 'Event Gratis', 'ikon' => 'fas fa-tag', 'url' => '/events?jenis=gratis'],
            ['label' => 'Event Berbayar', 'ikon' => 'fas fa-ticket-alt', 'url' => '/events?jenis=berbayar'],
            ['label' => 'Event Online', 'ikon' => 'fas fa-video', 'url' => '/events?jenis=online'],
            ['label' => 'Event Offline', 'ikon' => 'fas fa-map-pin', 'url' => '/events?jenis=offline'],
        ];

        return view('landing.dashboard', compact(
            'events',
            'kategori',
            'blokEvent',
            'filterCepat'
        ));
    }

    public function home()
    {
        return $this->index();
    }
}
