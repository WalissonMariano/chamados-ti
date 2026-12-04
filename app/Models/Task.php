<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'category_id',
        'code',
        'requested_at',
        'resolved_at',
        'reporter_id',
        'assignee_id',
        'severity',
        'status',
        'visibility',
        'title',
        'description',
        'attachment',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isInGroup('ADMIN', 'SUPORTE')) {
            return $query;
        }

        return $query->where(function (Builder $visibilityQuery) use ($user) {
            $visibilityQuery->where('visibility', 'public')
                ->orWhere('reporter_id', $user->id)
                ->orWhere('assignee_id', $user->id);
        });
    }

    public function isVisibleTo(User $user): bool
    {
        if ($user->isInGroup('ADMIN', 'SUPORTE')) {
            return true;
        }

        if ($this->visibility === 'public') {
            return true;
        }

        return (int) $this->reporter_id === (int) $user->id
            || (int) ($this->assignee_id ?? 0) === (int) $user->id;
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(TaskNote::class);
    }

    public function histories(): MorphMany
    {
        return $this->auditHistories();
    }

    public function auditHistories(): MorphMany
    {
        return $this->morphMany(History::class, 'auditable')->latest();
    }
}
