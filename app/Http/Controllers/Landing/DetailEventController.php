<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class DetailEventController extends Controller
{
    public function index(Request $request)
    {
        $id = $request->query('id');

        $dataEvent = Event::with(['category.parent'])
            ->withCount([
                'registrations as pendaftar' => function ($query) {
                    $query->where('registration_status', 'Approved');
                }
            ])
            ->where('status', 'Published')
            ->findOrFail($id);

        $event = $this->formatEvent($dataEvent);

        $lainnya = Event::with(['category.parent'])
            ->where('status', 'Published')
            ->where('id', '!=', $dataEvent->id)
            ->where('category_id', $dataEvent->category_id)
            ->orderBy('event_date')
            ->limit(3)
            ->get()
            ->map(fn($item) => $this->formatEvent($item));

        if ($lainnya->count() < 3) {
            $tambahan = Event::with(['category.parent'])
                ->where('status', 'Published')
                ->where('id', '!=', $dataEvent->id)
                ->whereNotIn('id', $lainnya->pluck('id'))
                ->orderBy('event_date')
                ->limit(3 - $lainnya->count())
                ->get()
                ->map(fn($item) => $this->formatEvent($item));

            $lainnya = $lainnya->concat($tambahan);
        }

        $sisa = max(0, $event['kuota'] - $event['pendaftar']);

        return view('landing.detail-event', compact(
            'event',
            'lainnya',
            'sisa'
        ));
    }

    private function formatEvent($item)
    {
        $kategori = $item->category?->parent?->name
            ?? $item->category?->name
            ?? 'Lainnya';

        return [
            'id' => $item->id,
            'judul' => $item->name,
            'kategori' => $kategori,
            'gambar' => $item->poster
                ? 'storage/' . $item->poster
                : 'landing/assets/img/event-default.png',
            'deskripsi' => $item->description,
            'tanggal' => $item->event_date,
            'jam' => $item->start_time,
            'lokasi' => $item->location,
            'kota' => $item->location,
            'harga' => $item->price,
            'kuota' => $item->quota,
            'pendaftar' => $item->pendaftar ?? 0,
            'penyelenggara' => $item->organizer,
        ];
    }
}