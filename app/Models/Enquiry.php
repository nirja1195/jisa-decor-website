<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    public const PROCESS_STEPS = [
        'new' => 'Step 1: New Enquiry',
        'pending' => 'Step 2: Pending Review',
        'read' => 'Step 3: Read / Reviewed',
        'contacted' => 'Step 4: Connected with Customer',
        'replied' => 'Step 5: Replied / Quote Sent',
        'in_progress' => 'Step 6: Follow-up / In Progress',
        'resolved' => 'Step 7: Completed / Resolved',
    ];

    protected $fillable = [
        'source',
        'product_id',
        'product_name',
        'full_name',
        'firm_name',
        'email',
        'phone',
        'city',
        'product_category',
        'message',
        'status',
        'is_read',
        'read_at',
        'is_connected',
        'connected_at',
        'is_replied',
        'replied_at',
        'reminder_at',
        'admin_notes',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_connected' => 'boolean',
        'is_replied' => 'boolean',
        'read_at' => 'datetime',
        'connected_at' => 'datetime',
        'replied_at' => 'datetime',
        'reminder_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeNeedsFollowUp(Builder $query): Builder
    {
        return $query->where('status', '!=', 'resolved')
            ->where(function (Builder $q) {
                $q->where('is_read', false)
                    ->orWhere('is_connected', false)
                    ->orWhere('is_replied', false)
                    ->orWhere(function (Builder $r) {
                        $r->whereNotNull('reminder_at')
                            ->where('reminder_at', '<=', now());
                    });
            });
    }

    public function stepLabel(): string
    {
        return self::PROCESS_STEPS[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function stepBadgeClass(): string
    {
        return match ($this->status) {
            'new' => 'bg-warning text-dark',
            'pending' => 'bg-secondary',
            'read' => 'bg-info text-dark',
            'contacted' => 'bg-primary',
            'replied' => 'bg-primary',
            'in_progress' => 'bg-dark',
            'resolved' => 'bg-success',
            default => 'bg-secondary',
        };
    }

    public function pendingActions(): array
    {
        if ($this->status === 'resolved') {
            return [];
        }

        $pending = [];
        if (!$this->is_read) {
            $pending[] = 'Unread';
        }
        if (!$this->is_connected) {
            $pending[] = 'Not Connected';
        }
        if (!$this->is_replied) {
            $pending[] = 'Not Replied';
        }
        if ($this->reminder_at !== null && $this->reminder_at->lte(now())) {
            $pending[] = 'Follow-up Due';
        }

        return $pending;
    }

    public function needsReminder(): bool
    {
        return count($this->pendingActions()) > 0;
    }
}
