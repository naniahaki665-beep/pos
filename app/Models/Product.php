<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'sku',
        'name',
        'purchase_price',
        'sell_price',
        'stock',
        'unit',
        'is_active',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke TransactionItem
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    // Relasi ke StockMovement
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}