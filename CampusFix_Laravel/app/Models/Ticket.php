<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use SoftDeletes;

    public const STATUSES = ['open', 'in_progress', 'resolved', 'closed', 'cancelled'];
    public const PRIORITIES = ['low', 'medium', 'high'];

    protected $fillable = ['reporter_id', 'category_id', 'assigned_to', 'title', 'location', 'description', 'priority', 'status', 'resolved_at'];
    protected function casts(): array { return ['reporter_id' => 'integer', 'category_id' => 'integer', 'assigned_to' => 'integer', 'resolved_at' => 'datetime']; }

    public function reporter(): BelongsTo { return $this->belongsTo(User::class, 'reporter_id'); }
    public function technician(): BelongsTo { return $this->belongsTo(User::class, 'assigned_to'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function updates(): HasMany { return $this->hasMany(TicketUpdate::class)->orderByDesc('created_at')->orderByDesc('id'); }

    public function canView(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isReporter() && $this->reporter_id === $user->id)
            || ($user->isTechnician() && $this->assigned_to === $user->id);
    }

    public function canEdit(User $user): bool
    {
        return $this->status === 'open'
            && ($user->isAdmin() || ($user->isReporter() && $this->reporter_id === $user->id));
    }
}
