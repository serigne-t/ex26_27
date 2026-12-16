<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Role;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'first_name',
        'last_name',
        'dni',
        'email',
        'phone',
        'password',
        'role_id',
    ];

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

    public function firstName(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtoupper($value); }
        );
    }

    public function lastName(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtoupper($value); }
        );
    }

    public function email(): Attribute
    {
        return Attribute::make(
            set: function ($value) { return strtolower($value); }
        );
    }

    //Relaciones entre tablas
    public function role()
    {
        return $this->belongsTo(Role::class);  // N:1
    }

    public function categories()
    {
        return $this->hasMany(Category::class);  // 1:N
    }
}
