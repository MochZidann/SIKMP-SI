<?php

namespace App\Exports;

use App\Models\AuditLog;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AuditLogExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private ?string $search = null,
        private ?int $fromMs = null,
        private ?int $toMs = null,
    ) {}

    public function collection()
    {
        return AuditLog::with('user')
            ->when($this->search, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('action', 'like', "%{$this->search}%")
                       ->orWhere('entity', 'like', "%{$this->search}%")
                       ->orWhere('detail', 'like', "%{$this->search}%");
                });
            })
            ->when($this->fromMs, fn($q) => $q->where('createdAtEpochMs', '>=', $this->fromMs))
            ->when($this->toMs, fn($q) => $q->where('createdAtEpochMs', '<=', $this->toMs))
            ->orderBy('createdAtEpochMs', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return ['Waktu', 'User', 'Aksi', 'Entitas', 'ID Entitas', 'Detail'];
    }

    public function map($log): array
    {
        return [
            Carbon::createFromTimestampMs($log->createdAtEpochMs)->format('d/m/Y H:i:s'),
            $log->user->name ?? 'System',
            $log->action,
            $log->entity,
            $log->entityId ?? '-',
            $log->detail ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
