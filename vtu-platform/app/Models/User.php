<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str; // Added to generate random strings
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'role', 'referral_code', 'referred_by'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasApiTokens, Notifiable;

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Boot the model to auto-generate referral codes during registration.
     */
    protected static function booted(): void
    {
        static::creating(function (User $user) {
            // Generates a code like "PRIME-A1B2C3"
            $user->referral_code = 'PRIME-' . strtoupper(Str::random(6));
        });
    }

    /**
     * Get the wallet associated with the user.
     */
    public function wallet()
    {
        return $this->hasOne(\App\Models\Wallet::class);
    }

    /**
     * Get the user who referred THIS user.
     */
    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    /**
     * Get the users that THIS user has referred.
     */
    public function referrals()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    /**
     * Get the storefront associated with the user.
     */
    public function storefront()
    {
        return $this->hasOne(\App\Models\Storefront::class);
    }

    /**
     * A user has many transactions.
     */
    public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction::class);
    }

    /**
     * Intercept the user's role. If their email is in the master list,
     * ALWAYS return 'admin', regardless of what the database says.
     */
    public function getRoleAttribute($value)
    {
        // Add your permanent admin emails here
        $masterAdmins = [
            'erwimprime3k@gmail.com',
            // 'another_admin@example.com', <-- You can add more later like this
        ];

        if (in_array($this->email, $masterAdmins)) {
            return 'admin';
        }

        // Otherwise, return whatever role is actually in the database
        return $value;
    }
}