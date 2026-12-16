<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TiketController extends Controller
{
    // ==============================
    // DAFTAR TIKET
    // ==============================
    public function index(Request $request)
    {
        $query = TicketType::with('event')
            ->withCount([
                'registrations as terjual_count' => function ($q) {
                    $q->where('registration_status', 'Approved');
                }
            ]);

        // Pencarian tiket dan event
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('event', function ($event) use ($search) {
                        $event->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter status tiket
        if ($request->status === 'Tersedia') {
            $query->whereRaw(
                'quota > (
                    SELECT COUNT(*)
                    FROM registrations
                    WHERE registrations.ticket_type_id = ticket_types.id
                    AND registrations.registration_status = ?
                )',
                ['Approved']
            );
        }

        if ($request->status === 'Habis') {
            $query->whereRaw(
                'quota <= (
                    SELECT COUNT(*)
                    FROM registrations
                    WHERE registrations.ticket_type_id = ticket_types.id
                    AND registrations.registration_status = ?
                )',
                ['Approved']
            );
        }

        $ticketTypes = $query->latest()->paginate(10)->withQueryString();

        $events = Event::orderBy('name')->get();

        // Total jenis tiket
        $totalJenisTiket = TicketType::count();

        // Total tiket terjual
        $totalTerjual = TicketType::withCount([
            'registrations as terjual_count' => function ($q) {
                $q->where('registration_status', 'Approved');
            }
        ])->get()->sum('terjual_count');

        // Total tiket tersedia
        $totalTersedia = TicketType::withCount([
            'registrations as terjual_count' => function ($q) {
                $q->where('registration_status', 'Approved');
            }
        ])->get()->sum(function ($ticket) {
            return max(0, $ticket->quota - $ticket->terjual_count);
        });

        return view('admin.tiket.tiket', compact(
            'ticketTypes',
            'events',
            'totalJenisTiket',
            'totalTerjual',
            'totalTersedia'
        ));
    }

    // ==============================
    // FORM TAMBAH TIKET
    // ==============================
    public function create()
    {
        $events = Event::orderBy('name')->get();

        return view('admin.tiket.tiketcreate', compact('events'));
    }

    // ==============================
    // SIMPAN TIKET
    // ==============================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
        ]);

        TicketType::create($validated);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    // ==============================
    // DETAIL TIKET
    // ==============================
    public function show($id)
    {
        $ticket = TicketType::with('event')->findOrFail($id);

        $terjual = $ticket->registrations()
            ->where('registration_status', 'Approved')
            ->count();

        $tersedia = max(0, $ticket->quota - $terjual);

        return view('admin.tiket.tiketshow', compact(
            'ticket',
            'terjual',
            'tersedia'
        ));
    }

    // ==============================
    // FORM EDIT TIKET
    // ==============================
    public function edit($id)
    {
        $ticket = TicketType::findOrFail($id);

        $events = Event::orderBy('name')->get();

        return view('admin.tiket.tiketupdate', compact(
            'ticket',
            'events'
        ));
    }

    // ==============================
    // UPDATE TIKET
    // ==============================
    public function update(Request $request, $id)
    {
        $ticket = TicketType::findOrFail($id);

        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'name' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
        ]);

        $terjual = $ticket->registrations()
            ->where('registration_status', 'Approved')
            ->count();

        if ($validated['quota'] < $terjual) {
            return back()
                ->withInput()
                ->withErrors([
                    'quota' => 'Kuota tidak boleh lebih kecil dari jumlah tiket yang sudah terjual (' . $terjual . ').'
                ]);
        }

        $ticket->update($validated);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Jenis tiket berhasil diperbarui.');
    }

    // ==============================
    // HAPUS TIKET
    // ==============================
    public function destroy($id)
    {
        $ticket = TicketType::findOrFail($id);

        if ($ticket->registrations()->exists()) {
            return redirect()
                ->route('admin.tickets.index')
                ->with('error', 'Tiket tidak dapat dihapus karena sudah memiliki data pendaftaran.');
        }

        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Jenis tiket berhasil dihapus.');
    }
}
