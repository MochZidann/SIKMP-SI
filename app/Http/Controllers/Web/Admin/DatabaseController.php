<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\Promo;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatabaseController extends Controller
{
    private array $tables = [
        'users'           => User::class,
        'members'         => Member::class,
        'products'        => Product::class,
        'categories'      => Category::class,
        'sales'           => Sale::class,
        'sale_items'      => SaleItem::class,
        'stock_movements' => StockMovement::class,
        'promos'          => Promo::class,
        'settings'        => Setting::class,
        'audit_logs'      => AuditLog::class,
    ];

    public function index()
    {
        $stats = [];
        foreach ($this->tables as $table => $model) {
            $stats[] = [
                'table' => $table,
                'count' => $model::count(),
            ];
        }

        $totalRows = array_sum(array_column($stats, 'count'));

        return view('admin.database', compact('stats', 'totalRows'));
    }

    public function export()
    {
        $data = [
            'exported_at' => now()->toIso8601String(),
            'app'         => 'SIKMP Koperasi Desa Jajar',
            'version'     => '1.0',
            'tables'      => [],
        ];

        foreach ($this->tables as $table => $model) {
            $data['tables'][$table] = $model::all()->toArray();
        }

        $authUser = session('auth_user');
        AuditLog::log($authUser['id'], 'EXPORT', 'database', null, 'Backup database ke JSON');

        $json     = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $filename = 'sikmp-backup-' . date('Y-m-d_H-i-s') . '.json';

        return response($json)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function import(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|mimes:json|max:51200', // max 50MB
        ]);

        try {
            $content = file_get_contents($request->file('backup_file')->getRealPath());
            $data    = json_decode($content, true);

            if (!$data || !isset($data['tables'])) {
                return redirect()->route('admin.database')->with('error', 'Format file backup tidak valid.');
            }

            DB::beginTransaction();

            // Import in correct order (respecting FK constraints)
            $importOrder = [
                'settings', 'users', 'categories', 'members', 'promos',
                'products', 'sales', 'sale_items', 'stock_movements', 'audit_logs',
            ];

            $importedCount = 0;

            foreach ($importOrder as $table) {
                if (!isset($data['tables'][$table]) || !isset($this->tables[$table])) {
                    continue;
                }

                $model = $this->tables[$table];

                // Clear existing data
                DB::table($table)->truncate();

                // Insert in chunks
                $rows = $data['tables'][$table];
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table($table)->insert($chunk);
                }

                $importedCount += count($rows);
            }

            DB::commit();

            $authUser = session('auth_user');
            AuditLog::log($authUser['id'], 'IMPORT', 'database', null, "Restore database dari backup ({$importedCount} baris)");

            return redirect()->route('admin.database')->with('success', "Database berhasil direstore. Total {$importedCount} baris diimport.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.database')->with('error', 'Gagal import database: ' . $e->getMessage());
        }
    }
}
