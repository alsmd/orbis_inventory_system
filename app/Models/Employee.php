<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'user_id',
        'name', 
        'email', 
        'password', 
        'url_photo', 
        'must_change_password',
        'password_changed_at',
        'temporary_password',
        'email_verified_at'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
        'temporary_password'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_changed_at' => 'datetime',
        'must_change_password' => 'boolean',
        'password' => 'hashed',
    ];

    // Relacionamento com User (dono/administrador)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sectors()
    {
        return $this->belongsToMany(Sector::class);
    }

    public function priceChanges()
    {
        return $this->hasMany(ProductPriceChange::class);
    }

    public function productDiscounts()
    {
        return $this->hasMany(ProductDiscount::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function hasVerifiedEmail()
    {
        return ! is_null($this->email_verified_at);
    }

    public function markEmailAsVerified()
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
        ])->save();
    }

    public function sendEmailVerificationNotification()
    {
        // Implementar notificação de verificação de email
    }

    public function getEmailForVerification()
    {
        return $this->email;
    }

    // Scope para filtrar funcionários do usuário logado
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
