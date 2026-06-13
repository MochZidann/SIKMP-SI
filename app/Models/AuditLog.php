<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $fillable = [
        'userId',
        'action',
        'entity',
        'entityId',
        'detail',
        'isSynced',
        'createdAtEpochMs'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId');
    }

    /**
     * Provide a Carbon instance for the audit log timestamp.
     * Allows views to simply use `$log->created_at` safely.
     */
    public function getCreatedAtAttribute()
    {
        if (empty($this->createdAtEpochMs)) {
            return null;
        }

        return Carbon::createFromTimestampMs($this->createdAtEpochMs)->timezone('Asia/Jakarta');
    }

    /**
     * Create an audit log entry from the web dashboard.
     */
    public static function log(?int $userId, string $action, string $entity, ?int $entityId = null, ?string $detail = null): self
    {
        return self::create([
            'userId' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entityId' => $entityId,
            'detail' => $detail,
            'isSynced' => false,
            'createdAtEpochMs' => (int)(microtime(true) * 1000),
        ]);
    }
}
