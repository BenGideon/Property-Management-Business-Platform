<?php

namespace App\Services\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait WritesAuditLogs
{
    protected function audit(string $action, Model $entity, string $description, array $meta = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => class_basename($entity),
            'entity_id' => $entity->getKey(),
            'description' => $description,
            'meta' => $meta ?: null,
        ]);
    }
}
