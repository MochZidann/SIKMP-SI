<?php

namespace App\Http\Controllers\Web\Gudang;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Exports\ProductExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryFilter = $request->input('category');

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

        $categories = Category::orderBy('name')->get();
        $distinctCategories = Product::select('category')->distinct()->whereNotNull('category')->orderBy('category')->pluck('category');

        $products = Product::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($categoryFilter, fn($q) => $q->where('category', $categoryFilter))
            ->orderBy('name')
            ->paginate(15)
            ->appends($request->query());

        return view('gudang.products.index', compact('products', 'search', 'categoryFilter', 'categories', 'distinctCategories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('gudang.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'barcode'           => 'nullable|string|max:100|unique:products,barcode',
            'name'              => 'required|string|max:255',
            'category'          => 'nullable|string|max:100',
            'category_id'       => 'nullable|integer|exists:categories,id',
            'price'             => 'required|integer|min:0',
            'purchasePrice'     => 'nullable|integer|min:0',
            'stock'             => 'required|integer|min:0',
            'minimumStock'      => 'required|integer|min:0',
            'expiredDate'       => 'nullable|date',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $authUser = session('auth_user');

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Handle expired date -> epochMs
        $expiredEpochMs = null;
        if ($request->filled('expiredDate')) {
            $expiredEpochMs = (int)(strtotime($request->expiredDate) * 1000);
        }

        // Determine category name from category_id if category_id is provided
        $categoryName = $validated['category'] ?? null;
        if ($request->filled('category_id') && !$categoryName) {
            $cat = Category::find($request->category_id);
            $categoryName = $cat ? $cat->name : null;
        }

        $product = Product::create([
            'barcode'            => $validated['barcode'] ?? null,
            'name'               => $validated['name'],
            'category'           => $categoryName,
            'category_id'        => $validated['category_id'] ?? null,
            'price'              => $validated['price'],
            'purchasePrice'      => $validated['purchasePrice'] ?? 0,
            'stock'              => $validated['stock'],
            'minimumStock'       => $validated['minimumStock'],
            'expiredDateEpochMs' => $expiredEpochMs,
            'imagePath'          => $imagePath,
            'isSynced'           => false,
            'createdAtEpochMs'   => (int)(microtime(true) * 1000),
        ]);

        // Create initial stock movement if stock > 0
        if ($validated['stock'] > 0) {
            StockMovement::create([
                'productId'        => $product->id,
                'userId'           => $authUser['id'],
                'type'             => 'IN',
                'quantityDelta'    => $validated['stock'],
                'note'             => 'Stok awal saat pendaftaran barang',
                'isSynced'         => false,
                'createdAtEpochMs' => (int)(microtime(true) * 1000),
            ]);
        }

        AuditLog::log($authUser['id'], 'CREATE', 'product', $product->id, "Produk baru: {$product->name}");

        return redirect()->route('gudang.products.index')->with('success', "Produk \"{$product->name}\" berhasil ditambahkan.");
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('gudang.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'barcode'           => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
            'name'              => 'required|string|max:255',
            'category'          => 'nullable|string|max:100',
            'category_id'       => 'nullable|integer|exists:categories,id',
            'price'             => 'required|integer|min:0',
            'purchasePrice'     => 'nullable|integer|min:0',
            'minimumStock'      => 'required|integer|min:0',
            'expiredDate'       => 'nullable|date',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $authUser = session('auth_user');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->imagePath && Storage::disk('public')->exists($product->imagePath)) {
                Storage::disk('public')->delete($product->imagePath);
            }
            $validated['imagePath'] = $request->file('image')->store('products', 'public');
        }

        // Handle expired date -> epochMs
        $expiredEpochMs = $product->expiredDateEpochMs;
        if ($request->filled('expiredDate')) {
            $expiredEpochMs = (int)(strtotime($request->expiredDate) * 1000);
        } elseif ($request->has('expiredDate') && !$request->filled('expiredDate')) {
            $expiredEpochMs = null;
        }

        // Determine category name
        $categoryName = $validated['category'] ?? $product->category;
        if ($request->filled('category_id') && empty($validated['category'])) {
            $cat = Category::find($request->category_id);
            $categoryName = $cat ? $cat->name : $product->category;
        }

        $product->update([
            'barcode'            => $validated['barcode'] ?? $product->barcode,
            'name'               => $validated['name'],
            'category'           => $categoryName,
            'category_id'        => $validated['category_id'] ?? $product->category_id,
            'price'              => $validated['price'],
            'purchasePrice'      => $validated['purchasePrice'] ?? $product->purchasePrice,
            'minimumStock'       => $validated['minimumStock'],
            'expiredDateEpochMs' => $expiredEpochMs,
            'imagePath'          => $validated['imagePath'] ?? $product->imagePath,
        ]);

        AuditLog::log($authUser['id'], 'UPDATE', 'product', $product->id, "Produk diperbarui: {$product->name}");

        return redirect()->route('gudang.products.index')->with('success', "Produk \"{$product->name}\" berhasil diperbarui.");
    }

    public function destroy(Product $product)
    {
        $authUser = session('auth_user');
        $name = $product->name;

        // Delete image file
        if ($product->imagePath && Storage::disk('public')->exists($product->imagePath)) {
            Storage::disk('public')->delete($product->imagePath);
        }

        $product->delete();

        AuditLog::log($authUser['id'], 'DELETE', 'product', null, "Produk dihapus: {$name}");

        return redirect()->route('gudang.products.index')->with('success', "Produk \"{$name}\" berhasil dihapus.");
    }

    public function getByBarcode($barcode)
    {
        $product = Product::where('barcode', $barcode)->first();
        if ($product) {
            return response()->json([
                'found' => true,
                'product' => $product
            ]);
        }
        return response()->json([
            'found' => false
        ]);
    }

    public function exportExcel()
    {
        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'product', null, 'Export daftar produk ke Excel');

        return Excel::download(new ProductExport(), 'produk_' . date('Y-m-d_His') . '.xlsx');
    }
}
