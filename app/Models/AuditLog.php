<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $fillable = [
        'userId', 'action', 'entity', 'entityId', 'detail', 'isSynced', 'createdAtEpochMs'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'userId');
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