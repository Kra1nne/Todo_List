<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'priority',
        'status',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    // Helpers
    public function getPriorityBadgeClass(): string
    {
        return match($this->priority) {
            'high'   => 'badge-priority-high',
            'medium' => 'badge-priority-medium',
            'low'    => 'badge-priority-low',
            default  => 'badge-secondary',
        };
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'completed'   => 'badge-status-done',
            'in_progress' => 'badge-status-progress',
            'pending'     => 'badge-status-pending',
            default       => 'badge-secondary',
        };
    }

    public function isOverdue(): bool
    {
        return $this->due_date
            && $this->due_date->isPast()
            && $this->status !== 'completed';
    }
}
