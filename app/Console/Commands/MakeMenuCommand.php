<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class MakeMenuCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:menu 
                            {name? : Nama menu yang ingin dibuat (misal: "Retur Barang", "Kas Operasional")}
                            {--role=KASIR : Target role menu (KASIR, ADMIN_GUDANG, OWNER_PENGAWAS, ADMIN_SISTEM)}
                            {--migrate : Jalankan migrate database otomatis}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generator kilat untuk membuat menu baru lengkap (Migration, Model, Controller, View, Route, Sidebar Nav)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info("=================================================");
        $this->info("   SIKMP INSTANT MENU GENERATOR (MODE KILAT)     ");
        $this->info("=================================================");

        $menuName = $this->argument('name') ?: $this->ask('Masukkan Nama Menu Baru (contoh: Retur Barang, Kas Operasional, Simpanan)');
        if (!$menuName) {
            $this->error('Nama menu wajib diisi.');
            return 1;
        }

        $role = strtoupper($this->option('role') ?: $this->choice('Pilih Hak Akses Role:', [
            'KASIR',
            'ADMIN_GUDANG',
            'OWNER_PENGAWAS',
            'ADMIN_SISTEM'
        ], 0));

        $roleFolder = match($role) {
            'KASIR' => 'Kasir',
            'ADMIN_GUDANG' => 'Gudang',
            'OWNER_PENGAWAS' => 'Owner',
            'ADMIN_SISTEM' => 'Admin',
            default => 'Kasir'
        };

        $rolePrefix = match($role) {
            'KASIR' => 'kasir',
            'ADMIN_GUDANG' => 'gudang',
            'OWNER_PENGAWAS' => 'owner',
            'ADMIN_SISTEM' => 'admin',
            default => 'kasir'
        };

        $studlyName = Str::studly(Str::singular($menuName));
        $slug = Str::slug($menuName);
        $tableName = Str::snake(Str::pluralStudly($menuName));
        $controllerName = $studlyName . 'Controller';
        $viewFolder = $rolePrefix;
        $viewFileName = $slug;

        $this->line("\nMembuat komponen menu:");
        $this->line("- Menu: <comment>{$menuName}</comment>");
        $this->line("- Role: <comment>{$role}</comment>");
        $this->line("- Model: <comment>App\\Models\\{$studlyName}</comment>");
        $this->line("- Controller: <comment>App\\Http\\Controllers\\Web\\{$roleFolder}\\{$controllerName}</comment>");
        $this->line("- View: <comment>resources/views/{$viewFolder}/{$viewFileName}.blade.php</comment>");
        $this->line("- Table: <comment>{$tableName}</comment>\n");

        // 1. Buat Migration
        $this->createMigration($tableName);

        // 2. Buat Model
        $this->createModel($studlyName, $tableName);

        // 3. Buat Controller
        $this->createController($roleFolder, $controllerName, $studlyName, $tableName, $viewFolder, $viewFileName, $rolePrefix, $slug, $menuName);

        // 4. Buat View Blade
        $this->createView($viewFolder, $viewFileName, $menuName, $rolePrefix, $slug, $studlyName);

        // 5. Daftarkan Route
        $this->registerRoute($rolePrefix, $slug, $roleFolder, $controllerName);

        // 6. Tambahkan ke Sidebar Nav
        $this->registerSidebarNav($rolePrefix, $slug, $menuName);

        // 7. Migrate jika diminta
        $migrate = $this->option('migrate') || $this->confirm('Apakah ingin menjalankan database migration sekarang?', true);
        if ($migrate) {
            $this->call('migrate');
        }

        $this->newLine();
        $this->info("SELESAI! Menu \"{$menuName}\" berhasil dibuat dan aktif.");
        $this->line("Buka di browser: <comment>http://127.0.0.1:8000/{$rolePrefix}/{$slug}</comment>");
        $this->info("=================================================");
        return 0;
    }

    protected function createMigration($tableName)
    {
        $timestamp = date('Y_m_d_His');
        $fileName = "{$timestamp}_create_{$tableName}_table.php";
        $path = database_path("migrations/{$fileName}");

        $stub = <<<PHP
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('{$tableName}')) {
            Schema::create('{$tableName}', function (Blueprint \$table) {
                \$table->id();
                \$table->string('code')->unique();
                \$table->string('reference_no')->nullable();
                \$table->string('title');
                \$table->bigInteger('amount')->default(0);
                \$table->string('status')->default('SELESAI');
                \$table->text('notes')->nullable();
                \$table->unsignedBigInteger('user_id')->nullable();
                \$table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('{$tableName}');
    }
};
PHP;

        File::put($path, $stub);
        $this->line("  ✓ Migration dibuat: <info>{$fileName}</info>");
    }

    protected function createModel($studlyName, $tableName)
    {
        $path = app_path("Models/{$studlyName}.php");
        if (File::exists($path)) {
            $this->line("  - Model sudah ada, dilewati.");
            return;
        }

        $stub = <<<PHP
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class {$studlyName} extends Model
{
    protected \$table = '{$tableName}';

    protected \$fillable = [
        'code',
        'reference_no',
        'title',
        'amount',
        'status',
        'notes',
        'user_id',
    ];

    public function user()
    {
        return \$this->belongsTo(User::class, 'user_id');
    }
}
PHP;

        File::put($path, $stub);
        $this->line("  ✓ Model dibuat: <info>App\\Models\\{$studlyName}</info>");
    }

    protected function createController($roleFolder, $controllerName, $studlyName, $tableName, $viewFolder, $viewFileName, $rolePrefix, $slug, $menuName)
    {
        $dir = app_path("Http/Controllers/Web/{$roleFolder}");
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $path = "{$dir}/{$controllerName}.php";
        if (File::exists($path)) {
            $this->line("  - Controller sudah ada, dilewati.");
            return;
        }

        $stub = <<<PHP
<?php

namespace App\Http\Controllers\Web\\{$roleFolder};

use App\Http\Controllers\Controller;
use App\Models\\{$studlyName};
use App\Models\AuditLog;
use Illuminate\Http\Request;

class {$controllerName} extends Controller
{
    public function index(Request \$request)
    {
        \$query = {$studlyName}::query()->latest();

        if (\$search = \$request->get('search')) {
            \$query->where(function (\$q) use (\$search) {
                \$q->where('code', 'like', "%{\$search}%")
                  ->orWhere('title', 'like', "%{\$search}%")
                  ->orWhere('reference_no', 'like', "%{\$search}%")
                  ->orWhere('notes', 'like', "%{\$search}%");
            });
        }

        if (\$status = \$request->get('status')) {
            \$query->where('status', \$status);
        }

        if (\$from = \$request->get('date_from')) {
            \$query->whereDate('created_at', '>=', \$from);
        }
        if (\$to = \$request->get('date_to')) {
            \$query->whereDate('created_at', '<=', \$to);
        }

        \$items = \$query->paginate(15)->withQueryString();

        // KPIs
        \$totalCount = {$studlyName}::count();
        \$totalAmount = {$studlyName}::sum('amount');
        \$todayCount = {$studlyName}::whereDate('created_at', date('Y-m-d'))->count();

        return view('{$viewFolder}.{$viewFileName}', compact(
            'items',
            'totalCount',
            'totalAmount',
            'todayCount'
        ));
    }

    public function store(Request \$request)
    {
        \$validated = \$request->validate([
            'title'        => 'required|string|max:255',
            'reference_no' => 'nullable|string|max:100',
            'amount'       => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
            'status'       => 'nullable|string|max:50',
        ]);

        \$countToday = {$studlyName}::whereDate('created_at', date('Y-m-d'))->count() + 1;
        \$prefix = strtoupper(substr('{$slug}', 0, 3));
        \$code = \$prefix . '-' . date('ymd') . '-' . str_pad(\$countToday, 3, '0', STR_PAD_LEFT);

        \$authUser = session('auth_user');

        \$item = {$studlyName}::create([
            'code'         => \$code,
            'title'        => \$validated['title'],
            'reference_no' => \$validated['reference_no'] ?? null,
            'amount'       => \$validated['amount'] ?? 0,
            'status'       => \$validated['status'] ?? 'SELESAI',
            'notes'        => \$validated['notes'] ?? null,
            'user_id'      => \$authUser['id'] ?? null,
        ]);

        if (isset(\$authUser['id'])) {
            AuditLog::log(\$authUser['id'], 'CREATE', '{$slug}', \$item->id, "Tambah {$menuName}: {\$item->code} - {\$item->title}");
        }

        return redirect()->route('{$rolePrefix}.{$slug}.index')->with('success', 'Data {$menuName} (' . \$code . ') berhasil disimpan.');
    }

    public function destroy(\$id)
    {
        \$item = {$studlyName}::findOrFail(\$id);
        \$authUser = session('auth_user');

        if (isset(\$authUser['id'])) {
            AuditLog::log(\$authUser['id'], 'DELETE', '{$slug}', \$item->id, "Hapus {$menuName}: {\$item->code} - {\$item->title}");
        }

        \$item->delete();

        return redirect()->route('{$rolePrefix}.{$slug}.index')->with('success', 'Data berhasil dihapus.');
    }
}
PHP;

        File::put($path, $stub);
        $this->line("  ✓ Controller dibuat: <info>{$controllerName}</info>");
    }

    protected function createView($viewFolder, $viewFileName, $menuName, $rolePrefix, $slug, $studlyName)
    {
        $dir = resource_path("views/{$viewFolder}");
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $path = "{$dir}/{$viewFileName}.blade.php";
        if (File::exists($path)) {
            $this->line("  - View sudah ada di {$path}, dilewati agar tidak menimpa.");
            return;
        }

        $stub = <<<BLADE
@extends('layouts.app')

@section('title', '{$menuName}')
@section('page-title', '{$menuName}')

@section('content')
<div x-data="{ showCreateModal: false }" class="space-y-6">

    {{-- Top Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-gray-900 leading-tight">{$menuName}</h3>
            <p class="text-xs text-gray-500 mt-1">Kelola data {$menuName} dengan cepat dan rapi</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="showCreateModal = true"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                + Tambah Data
            </button>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Data</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format(\$totalCount) }}</p>
                <p class="mt-1 text-[11px] text-gray-400">Keseluruhan</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Nominal</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">Rp {{ number_format(\$totalAmount, 0, ',', '.') }}</p>
                <p class="mt-1 text-[11px] text-gray-400">Akumulasi</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="rounded-2xl bg-white border border-gray-100 p-5 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Input Hari Ini</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format(\$todayCount) }}</p>
                <p class="mt-1 text-[11px] text-gray-400">{{ date('d M Y') }}</p>
            </div>
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    {{-- Filter & Search Card --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-xs p-4">
        <form method="GET" action="{{ route('{$rolePrefix}.{$slug}.index') }}" class="flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode, nama, atau referensi..."
                       class="w-full rounded-xl border border-gray-200 bg-white py-2 pl-10 pr-4 text-xs focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500/20">
            </div>

            <div class="flex gap-2">
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-blue-500 focus:outline-none">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="rounded-xl border border-gray-200 px-3 py-2 text-xs focus:border-blue-500 focus:outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-gray-900 text-white text-xs font-semibold hover:bg-gray-800 transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'date_from', 'date_to', 'status']))
                    <a href="{{ route('{$rolePrefix}.{$slug}.index') }}" class="px-3 py-2 rounded-xl border border-gray-200 text-gray-600 text-xs font-medium hover:bg-gray-50 flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Data Table --}}
    <div class="rounded-2xl bg-white border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50/80 text-gray-500 uppercase tracking-wider text-[10px] border-b border-gray-100 font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Judul / Keterangan</th>
                        <th class="px-5 py-3.5">Referensi</th>
                        <th class="px-5 py-3.5">Nominal</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse(\$items as \$item)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-5 py-3 font-mono font-semibold text-blue-600">{{ \$item->code }}</td>
                        <td class="px-5 py-3 font-medium text-gray-900">{{ \$item->title }}</td>
                        <td class="px-5 py-3 text-gray-500 font-mono">{{ \$item->reference_no ?? '-' }}</td>
                        <td class="px-5 py-3 font-semibold text-gray-900">Rp {{ number_format(\$item->amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                {{ \$item->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-gray-500">{{ \$item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('{$rolePrefix}.{$slug}.destroy', \$item->id) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center text-gray-400">
                            Belum ada data {$menuName}. Klik tombol <b>+ Tambah Data</b> untuk menginput.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(\$items->hasPages())
        <div class="px-5 py-3 border-t border-gray-100">
            {{ \$items->links() }}
        </div>
        @endif
    </div>

    {{-- Create Modal --}}
    <div x-show="showCreateModal" 
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4" 
         @click.self="showCreateModal = false" style="display:none;">
        <div class="relative w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden" 
             @keydown.escape.window="showCreateModal = false">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h3 class="text-sm font-bold text-gray-900">+ Tambah Data {$menuName}</h3>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <form method="POST" action="{{ route('{$rolePrefix}.{$slug}.store') }}" class="p-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Judul / Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="title" required placeholder="Contoh: Pengembalian Beras Rojolele Kemasan Rusak"
                           class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. Referensi (Opsional)</label>
                        <input type="text" name="reference_no" placeholder="Contoh: NOTA-12345"
                               class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-xs font-mono focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" min="0" placeholder="Contoh: 68000"
                               class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Keterangan / Catatan</label>
                    <textarea name="notes" rows="3" placeholder="Catatan detail..."
                              class="w-full rounded-xl border border-gray-200 px-3.5 py-2 text-xs focus:border-blue-500 focus:ring-1 focus:ring-blue-500/20"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 rounded-xl border border-gray-200 text-xs font-medium text-gray-600 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold shadow-sm hover:bg-blue-700 transition">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
BLADE;

        File::put($path, $stub);
        $this->line("  ✓ View Blade dibuat: <info>resources/views/{$viewFolder}/{$viewFileName}.blade.php</info>");
    }

    protected function registerRoute($rolePrefix, $slug, $roleFolder, $controllerName)
    {
        $routeFilePath = base_path('routes/web.php');
        $content = File::get($routeFilePath);

        $routeLine = "    Route::resource('{$slug}', \\App\\Http\\Controllers\\Web\\{$roleFolder}\\{$controllerName}::class);";

        if (str_contains($content, "Route::resource('{$slug}'")) {
            $this->line("  - Route sudah terdaftar di web.php, dilewati.");
            return;
        }

        // Cari grup prefix role
        $pattern = "/(Route::prefix\('{$rolePrefix}'\).*?group\(function\s*\(\)\s*\{)/s";
        if (preg_match($pattern, $content)) {
            $replacement = "$1\n{$routeLine}";
            $content = preg_replace($pattern, $replacement, $content, 1);
            File::put($routeFilePath, $content);
            $this->line("  ✓ Route didaftarkan di web.php: <info>{$rolePrefix}/{$slug}</info>");
        } else {
            // Append ke akhir
            $content .= "\nRoute::middleware('role:" . strtoupper($rolePrefix) . "')->prefix('{$rolePrefix}')->name('{$rolePrefix}.')->group(function () {\n{$routeLine}\n});\n";
            File::put($routeFilePath, $content);
            $this->line("  ✓ Route ditambahkan di akhir web.php");
        }
    }

    protected function registerSidebarNav($rolePrefix, $slug, $menuName)
    {
        $navFile = resource_path("views/partials/nav-{$rolePrefix}.blade.php");
        if (!File::exists($navFile)) {
            $this->warn("  ! File navigation nav-{$rolePrefix}.blade.php tidak ditemukan.");
            return;
        }

        $content = File::get($navFile);
        $routeCheck = "route('{$rolePrefix}.{$slug}.index')";

        if (str_contains($content, $routeCheck) || str_contains($content, "'{$rolePrefix}.{$slug}'")) {
            $this->line("  - Menu sudah ada di sidebar navigation, dilewati.");
            return;
        }

        $iconSvg = '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>';

        $navItem = <<<BLADE

<a href="{{ route('{$rolePrefix}.{$slug}.index') }}"
   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ str_starts_with(\$current, '{$rolePrefix}.{$slug}') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}">
    {$iconSvg}
    {$menuName}
</a>
BLADE;

        // Tambahkan sebelum akhir file
        $content .= $navItem . "\n";
        File::put($navFile, $content);
        $this->line("  ✓ Menu ditambahkan ke sidebar: <info>resources/views/partials/nav-{$rolePrefix}.blade.php</info>");
    }
}
