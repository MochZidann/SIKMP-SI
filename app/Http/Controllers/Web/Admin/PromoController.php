<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Product;
use App\Models\Promo;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $active = $request->input('active');

        $promos = Promo::query()
            ->with('product')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($active !== null && $active !== '', function ($q) use ($active) {
                if ($active === '1') {
                    $q->where('isActive', true)
                        ->where('validUntilEpochMs', '>=', now()->timestamp * 1000);
                } else {
                    $q->where(function ($qq) {
                        $qq->where('isActive', false)
                            ->orWhere('validUntilEpochMs', '<', now()->timestamp * 1000);
                    });
                }
            })
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        $products = Product::orderBy('name', 'asc')->get();

        return view('admin.promos.index', compact('promos', 'search', 'active', 'products'));
    }

    public function create()
    {
        return redirect()->route('admin.promos.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'            => 'required|string|max:50|unique:promos,code',
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string|max:500',
            'discountPercent' => 'required|numeric|min:1|max:100',
            'validUntil'      => 'required|date',
            'type'            => 'required|in:transaksi,produk',
            'min_purchase'    => 'required_if:type,transaksi|nullable|integer|min:0',
            'product_id'      => 'required_if:type,produk|nullable|exists:products,id',
        ]);

        $validUntilEpochMs = Carbon::parse($request->validUntil)->endOfDay()->getTimestampMs();

        $promo = Promo::create([
            'code'              => strtoupper($request->code),
            'name'              => $request->name,
            'description'       => $request->description,
            'discountPercent'   => $request->discountPercent,
            'validUntilEpochMs' => $validUntilEpochMs,
            'type'              => $request->type,
            'min_purchase'      => $request->type === 'transaksi' ? (int) $request->min_purchase : null,
            'product_id'        => $request->type === 'produk' ? $request->product_id : null,
            'isActive'          => $request->boolean('isActive', true),
            'isSynced'          => false,
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'CREATE', 'promo', $promo->id, "Membuat promo: {$promo->name} ({$promo->code})");

        return redirect()->route('admin.promos.index')->with('success', "Promo \"{$promo->name}\" berhasil ditambahkan.");
    }

    public function edit(Promo $promo)
    {
        return response()->json($promo);
    }

    public function update(Request $request, Promo $promo)
    {
        $request->validate([
            'code'            => 'required|string|max:50|unique:promos,code,' . $promo->id,
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string|max:500',
            'discountPercent' => 'required|numeric|min:1|max:100',
            'validUntil'      => 'required|date',
            'type'            => 'required|in:transaksi,produk',
            'min_purchase'    => 'required_if:type,transaksi|nullable|integer|min:0',
            'product_id'      => 'required_if:type,produk|nullable|exists:products,id',
        ]);

        $validUntilEpochMs = Carbon::parse($request->validUntil)->endOfDay()->getTimestampMs();

        $promo->update([
            'code'              => strtoupper($request->code),
            'name'              => $request->name,
            'description'       => $request->description,
            'discountPercent'   => $request->discountPercent,
            'validUntilEpochMs' => $validUntilEpochMs,
            'type'              => $request->type,
            'min_purchase'      => $request->type === 'transaksi' ? (int) $request->min_purchase : null,
            'product_id'        => $request->type === 'produk' ? $request->product_id : null,
            'isActive'          => $request->boolean('isActive', true),
        ]);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'UPDATE', 'promo', $promo->id, "Memperbarui promo: {$promo->name}");

        return redirect()->route('admin.promos.index')->with('success', "Promo \"{$promo->name}\" berhasil diperbarui.");
    }

    public function destroy(Promo $promo)
    {
        $promoName = $promo->name;
        Promo::destroy($promo->id);

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'DELETE', 'promo', $promo->id, "Menghapus promo: {$promoName}");

        return redirect()->route('admin.promos.index')->with('success', "Promo \"{$promoName}\" berhasil dihapus.");
    }

    public function toggleActive(Promo $promo)
    {
        $promo->update(['isActive' => !$promo->isActive]);

        $status   = $promo->isActive ? 'diaktifkan' : 'dinonaktifkan';
        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'TOGGLE_ACTIVE', 'promo', $promo->id, "Promo {$promo->name} {$status}");

        return redirect()->route('admin.promos.index')->with('success', "Promo \"{$promo->name}\" berhasil {$status}.");
    }
}
