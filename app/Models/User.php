<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = "admin";
    public const ROLE_OWNER = "owner";
    public const ROLE_STAFF = "staff";

    protected $fillable = [
        "name",
        "email",
        "password",
        "store_id",
        "role",
        "is_active",
    ];

    protected $hidden = ["password", "remember_token"];

    protected function casts(): array
    {
        return [
            "email_verified_at" => "datetime",
            "password" => "hashed",
            "is_active" => "boolean",
        ];
    }

    // 👇 AQUÍ MISMO VA
    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Many-to-Many relationship with stores
     * A user can be associated with multiple stores
     */
    public function stores()
    {
        return $this->belongsToMany(
            Store::class,
            "store_user",
        )->withTimestamps();
    }

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }
}
