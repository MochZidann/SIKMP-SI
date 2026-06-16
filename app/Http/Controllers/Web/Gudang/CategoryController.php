<?php

namespace App\Http\Controllers\Web\Gudang;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Repair database: match products to categories if category_id is null
        Product::whereNull('category_id')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->each(function ($product) {
                $cat = Category::firstOrCreate([
                    'name' => $product->category
                ], [
                    'createdAtEpochMs' => (int)(microtime(true) * 1000),
                    'isSynced' => false
                ]);
                $product->update(['category_id' => $cat->id]);
            });

        $categories = Category::query()
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%"))
            ->withCount('products')
            ->orderBy('name')
            ->paginate(20)
            ->appends($request->query());

        return view('gudang.categories.index', compact('categories', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ], [
            'name.unique' => 'Nama kategori sudah ada.',
        ]);

        $authUser = session('auth_user');

        $category = Category::create([
            'name'             => $validated['name'],
            'isSynced'         => false,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);

        AuditLog::log($authUser['id'], 'CREATE', 'category', $category->id, "Kategori baru: {$category->name}");

        return redirect()->route('gudang.categories.index')->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $category->id,
        ], [
            'name.unique' => 'Nama kategori sudah ada.',
        ]);

        $authUser = session('auth_user');
        $oldName = $category->name;

        // Also update the category name on products that reference this old category name
        Product::where('category', $oldName)->update(['category' => $validated['name']]);

        $category->update([
            'name' => $validated['name'],
        ]);

        AuditLog::log($authUser['id'], 'UPDATE', 'category', $category->id, "Kategori diubah: {$oldName} → {$category->name}");

        return redirect()->route('gudang.categories.index')->with('success', "Kategori berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        $authUser = session('auth_user');

        // Check if any products use this category
        if (Product::where('category', $category->name)->exists()) {
            return redirect()->route('gudang.categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih digunakan oleh produk.");
        }

        $name = $category->name;
        $category->delete();

        AuditLog::log($authUser['id'], 'DELETE', 'category', null, "Kategori dihapus: {$name}");

        return redirect()->route('gudang.categories.index')->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }
}
