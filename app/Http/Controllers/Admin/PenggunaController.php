<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
   
    public function index(Request $request)
    {
        $query = User::query()
            ->whereIn('role', ['Admin', 'Panitia']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $totalAdmin = User::where('role', 'Admin')->count();
        $totalPanitia = User::where('role', 'Panitia')->count();

        $pengguna = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pengguna.pengguna', compact(
            'pengguna',
            'totalAdmin',
            'totalPanitia'
        ));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['Admin'])],
            'account_status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'Admin',
            'account_status' => $validated['account_status'],
        ]);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun Admin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pengguna = User::whereIn('role', ['Admin', 'Panitia'])
            ->findOrFail($id);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, $id)
    {
        $pengguna = User::whereIn('role', ['Admin', 'Panitia'])
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:255',
                Rule::unique('users', 'username')->ignore($pengguna->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($pengguna->id),
            ],
            'role' => ['required', Rule::in(['Admin', 'Panitia'])],
            'account_status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Jangan menonaktifkan akun yang sedang digunakan.
        if (
            $pengguna->id === Auth::id()
            && $validated['account_status'] === 'Nonaktif'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'account_status' => 'Akun yang sedang digunakan tidak dapat dinonaktifkan.',
                ]);
        }

        $pengguna->name = $validated['name'];
        $pengguna->username = $validated['username'];
        $pengguna->email = $validated['email'];
        $pengguna->role = $validated['role'];
        $pengguna->account_status = $validated['account_status'];

        if (!empty($validated['password'])) {
            $pengguna->password = Hash::make($validated['password']);
        }

        $pengguna->save();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $pengguna = User::whereIn('role', ['Admin', 'Panitia'])
            ->findOrFail($id);

        if ($pengguna->id === Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dinonaktifkan.');
        }

        $pengguna->account_status =
            $pengguna->account_status === 'Aktif' ? 'Nonaktif' : 'Aktif';

        $pengguna->save();

        return back()->with(
            'success',
            'Status akun berhasil diperbarui.'
        );
    }

    public function destroy($id)
    {
        $pengguna = User::whereIn('role', ['Admin', 'Panitia'])
            ->findOrFail($id);

        if ($pengguna->id === Auth::id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $pengguna->delete();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
