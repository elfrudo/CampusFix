<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['email_verified_at' => 'datetime', 'password' => 'hashed']; }

    public function tickets(): HasMany { return $this->hasMany(Ticket::class, 'reporter_id'); }
    public function assignedTickets(): HasMany { return $this->hasMany(Ticket::class, 'assigned_to'); }
    public function updates(): HasMany { return $this->hasMany(TicketUpdate::class); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isTechnician(): bool { return $this->role === 'technician'; }
    public function isReporter(): bool { return $this->role === 'reporter'; }
}
