<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sector extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_sector')
                    ->withPivot(['avarage_cost', 'current_stock', 'minimum_stock_level'])
                    ->withTimestamps();
    }

    public function productSectors()
    {
        return $this->hasMany(ProductSector::class);
    }

    public function productVariants()
    {
        return $this->belongsToMany(ProductVariant::class, 'product_variant_sector')
                    ->withPivot(['avarage_cost', 'current_stock', 'minimum_stock_level'])
                    ->withTimestamps();
    }

    public function productVariantSectors()
    {
        return $this->hasMany(ProductVariantSector::class);
    }

    // Scope para filtrar setores do usuário logado
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
