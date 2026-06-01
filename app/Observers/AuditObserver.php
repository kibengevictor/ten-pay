<?php

namespace App\Observers;

use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function created(Model $model): void
    {
        $this->auditLogger->log('model.created', $model, newValues: $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $this->auditLogger->log('model.updated', $model, oldValues: $model->getOriginal(), newValues: $model->getChanges());
    }

    public function deleted(Model $model): void
    {
        $this->auditLogger->log('model.deleted', $model, oldValues: $model->getOriginal());
    }
}
