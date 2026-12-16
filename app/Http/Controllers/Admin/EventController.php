<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;


class EventController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->with([
                'events',
                'subcategories.events'
            ])
            ->orderBy('name')
            ->get();

        return view('admin.events.index', compact('categories'));
    }

    public function category(Category $category)
    {
        $categoryIds = $category->subcategories()
            ->pluck('id')
            ->push($category->id);

        $events = Event::whereIn('category_id', $categoryIds)->latest()
            ->get();

        return view('admin.events.category', compact(
            'category',
            'events'
        ));
    }

    public function create(Request $request)
    {
        $parentCategory = Category::whereNull('parent_id')
            ->findOrFail($request->query('category_id'));

        $subcategories = $parentCategory->subcategories()
            ->orderBy('name')
            ->get();

        return view('admin.events.create', compact(
            'parentCategory',
            'subcategories'
        ));
    }


    public function store(Request $request)
    {
        $parentCategory = Category::whereNull('parent_id')
            ->findOrFail($request->input('parent_category_id'));

        $validated = $request->validate([
            'parent_category_id' => 'required|exists:categories,id',

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('parent_id', $parentCategory->id),
            ],

            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'registration_start' => 'required|date',
            'registration_end' => 'required|date|after_or_equal:registration_start',
            'event_date' => 'required|date|after_or_equal:registration_end',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'location' => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Published',
        ]);

        unset($validated['parent_category_id']);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        Event::create($validated);

        return redirect()
            ->route('admin.events.category', $parentCategory->id)
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        $event = Event::findOrFail($id);

        // Ambil subkategori dari event
        $currentCategory = Category::findOrFail($event->category_id);

        // Ambil kategori induk
        $parentCategory = Category::whereNull('parent_id')
            ->findOrFail($currentCategory->parent_id);

        // Daftar kategori induk
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        // Daftar subkategori sesuai kategori induk
        $subcategories = Category::where('parent_id', $parentCategory->id)
            ->orderBy('name')
            ->get();

        return view('admin.events.edit', compact(
            'event',
            'parentCategory',
            'parentCategories',
            'subcategories'
        ));
    }

    public function update(Request $request, string $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'parent_category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->whereNull('parent_id'),
            ],

            'category_id' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('parent_id', $request->input('parent_category_id')),
            ],

            'name' => 'required|string|max:255',
            'description' => 'nullable|string',

            'registration_start' => 'required|date',
            'registration_end' => 'required|date|after_or_equal:registration_start',
            'event_date' => 'required|date|after_or_equal:registration_end',

            'start_time' => 'required|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',

            'location' => 'required|string|max:255',
            'organizer' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quota' => 'required|integer|min:1',

            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Published',
        ]);

        // Kategori induk tidak disimpan ke tabel events
        unset($validated['parent_category_id']);

        // Jika poster diganti
        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }

            $validated['poster'] = $request->file('poster')
                ->store('posters', 'public');
        }

        // Simpan perubahan
        $event->update($validated);

        // Ambil kategori induk untuk tujuan redirect
        $parentCategory = Category::whereNull('parent_id')
            ->findOrFail(
                Category::findOrFail($event->category_id)->parent_id
            );

        return redirect()
            ->route('admin.events.category', $parentCategory->id)
            ->with('success', 'Event berhasil diperbarui.');
    }


    public function destroy(string $id)
    {
        //
    }
}
