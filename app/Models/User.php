<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['matricule','name', 'email', 'password', 'role_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    protected $attributes = [
        'etat_act' => "0"
    ];
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function ticketsCreated()
    {
        return $this->hasMany(Ticket::class, 'created_by');
    }
    public function ticketsHandled()
    {
        return $this->hasMany(Ticket::class, 'handled_by');
    }
    public function displayName(): string
    {
        return $this->name ?? $this->matricule;
    }
    // Role Relationship
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }
    public function isStaff(): bool
    {
        return $this->role?->name === 'staff';
    }
    public function isUser(): bool
    {
        return $this->role?->name === 'user';
    }
}
