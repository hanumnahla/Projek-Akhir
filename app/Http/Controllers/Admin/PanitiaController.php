<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PanitiaController extends Controller
{
    // DAFTAR PANITIA
    public function index(Request $request)
    {
        $query = User::where('role', 'Panitia')
            ->with('committeeEvents')
            ->withCount('committeeEvents');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('account_status', $request->status);
        }

        $panitias = $query->latest()->paginate(10)->withQueryString();

        return view('admin.panitia.panitia', compact('panitias'));
    }

    // FORM TAMBAH PANITIA
    public function create()
    {
        return view('admin.panitia.panitiacreate');
    }

    // SIMPAN PANITIA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile_number' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'account_status' => 'required|in:Aktif,Nonaktif',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'mobile_number' => $validated['mobile_number'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'Panitia',
            'account_status' => $validated['account_status'],
        ]);

        return redirect()
            ->route('admin.panitia.index')
            ->with('success', 'Panitia berhasil ditambahkan.');
    }

    // DETAIL PANITIA
    public function show($id)
    {
        $panitia = User::where('role', 'Panitia')
            ->with('committeeEvents')
            ->findOrFail($id);

        return view('admin.panitia.panitiashow', compact('panitia'));
    }

    // FORM EDIT PANITIA
    public function edit($id)
    {
        $panitia = User::where('role', 'Panitia')->findOrFail($id);

        return view('admin.panitia.panitiaupdate', compact('panitia'));
    }

    // UPDATE PANITIA
    public function update(Request $request, $id)
    {
        $panitia = User::where('role', 'Panitia')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($panitia->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($panitia->id),
            ],
            'mobile_number' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'account_status' => 'required|in:Aktif,Nonaktif',
        ]);

        $panitia->name = $validated['name'];
        $panitia->username = $validated['username'];
        $panitia->email = $validated['email'];
        $panitia->mobile_number = $validated['mobile_number'] ?? null;
        $panitia->account_status = $validated['account_status'];

        if (!empty($validated['password'])) {
            $panitia->password = Hash::make($validated['password']);
        }

        $panitia->save();

        return redirect()
            ->route('admin.panitia.index')
            ->with('success', 'Data panitia berhasil diperbarui.');
    }

    // HAPUS PANITIA
    public function destroy($id)
    {
        $panitia = User::where('role', 'Panitia')->findOrFail($id);

        // Relasi penugasan ikut terhapus karena cascadeOnDelete.
        $panitia->delete();

        return redirect()
            ->route('admin.panitia.index')
            ->with('success', 'Panitia berhasil dihapus.');
    }

    // FORM PENUGASAN PANITIA
    public function createAssignment(Request $request)
    {
        $panitias = User::where('role', 'Panitia')
            ->where('account_status', 'Aktif')
            ->orderBy('name')
            ->get();

        $events = Event::orderBy('name')->get();

        $selectedPanitia = $request->query('panitia_id');

        return view('admin.panitia.penugasan', compact(
            'panitias',
            'events',
            'selectedPanitia'
        ));
    }

    // SIMPAN PENUGASAN
    public function storeAssignment(Request $request)
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'Panitia'),
            ],
            'event_id' => 'required|exists:events,id',
            'assigned_at' => 'required|date',
            'position' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
        ]);

        $panitia = User::where('role', 'Panitia')
            ->findOrFail($validated['user_id']);

        if ($panitia->account_status !== 'Aktif') {
            return back()
                ->withInput()
                ->withErrors(['user_id' => 'Panitia sedang nonaktif.']);
        }

        $panitia->committeeEvents()->syncWithoutDetaching([
            $validated['event_id'] => [
                'assigned_at' => $validated['assigned_at'],
                'position' => $validated['position'] ?? null,
                'description' => $validated['description'] ?? null,
            ],
        ]);

        return redirect()
            ->route('admin.panitia.show', $panitia->id)
            ->with('success', 'Panitia berhasil ditugaskan ke event.');
    }

    // HAPUS PENUGASAN
    public function destroyAssignment($userId, $eventId)
    {
        $panitia = User::where('role', 'Panitia')->findOrFail($userId);

        $panitia->committeeEvents()->detach($eventId);

        return redirect()
            ->route('admin.panitia.show', $panitia->id)
            ->with('success', 'Penugasan panitia berhasil dihapus.');
    }
}
