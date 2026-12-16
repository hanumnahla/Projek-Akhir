<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    // Menampilkan kategori dan subkategori
    public function index()
    {
        $categories = Category::with('subcategories')
            ->whereNull('parent_id')
            ->latest()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    // Form tambah kategori
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('name')
            ->get();

        return view('admin.categories.create', compact('parentCategories'));
    }

    // Menyimpan kategori atau subkategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                Rule::notIn(
                    Category::whereNotNull('parent_id')->pluck('id')->toArray()
                ),
            ],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('banner')) {
            $validated['banner'] = $request->file('banner')
                ->store('categories', 'public');
        }

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form edit kategori
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('name')
            ->get();

        return view('admin.categories.edit', compact(
            'category',
            'parentCategories'
        ));
    }

    // Memperbarui kategori
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                Rule::notIn(
                    Category::whereNotNull('parent_id')->pluck('id')->toArray()
                ),
                Rule::notIn([$category->id]),
            ],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('banner')) {
            // Hapus banner lama jika ada
            if ($category->banner) {
                Storage::disk('public')->delete($category->banner);
            }

            $validated['banner'] = $request->file('banner')
                ->store('categories', 'public');
        }

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->banner) {
            Storage::disk('public')->delete($category->banner);
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
    public function subcategories(Category $category)
    {
        $categories = Category::where('parent_id', $category->id)->get();

        return view('admin.categories.subcategories', compact('category', 'categories'));
    }
}
