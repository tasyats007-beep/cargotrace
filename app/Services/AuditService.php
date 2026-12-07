<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public function log(
        string $action,
        string $model,
        ?int $modelId = null,
        ?string $description = null,
        array $metadata = [],
        ?int $userId = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'description' => $description,
            'metadata' => !empty($metadata) ? $metadata : null,
            'ip_address' => request() ? request()->ip() : null,
        ]);
    }
}
