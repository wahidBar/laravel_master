<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Role[] $roles
 * @method bool hasRole(string $role)
 * @method string|null getRole()
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'profile_photo',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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

    // Many-to-many roles
    public function roles(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user')->withTimestamps();
    }

    // Accessor: return "primary" single role (for compatibilty dengan middleware lama)
    public function getRoleAttribute()
    {
        // jika ada banyak role, ambil role pertama (kamu bisa ubah prioritas nanti)
        return $this->roles()->first();
    }

    public function hasRole($role)
    {
        return $this->roles()->where('name', $role)->exists();
    }

    // Assign role (add)
    public function assignRole($role)
    {
        if ($role instanceof Role) {
            $this->roles()->syncWithoutDetaching([$role->id]);
        } else {
            $r = Role::where('name', $role)->first();
            if ($r) $this->roles()->syncWithoutDetaching([$r->id]);
        }
        return $this;
    }

    // Remove role
    public function removeRole($role)
    {
        if ($role instanceof Role) {
            $this->roles()->detach($role->id);
        } else {
            $r = Role::where('name', $role)->first();
            if ($r) $this->roles()->detach($r->id);
        }
        return $this;
    }
}
