<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model{
    protected $table = 'audit_logs';
    protected $fillable = [
        'userId', 'action', 'entity', 'entityId', 'detail', 'isSynced', 'createdAtEpochMs'
    ];
}