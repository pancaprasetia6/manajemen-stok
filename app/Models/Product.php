<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'category_id', 'unit_id', 'stock', 
        'min_stock', 'purchase_price', 'selling_price'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    // Method untuk update stok
    public function updateStock($quantity, $type, $userId, $description = null)
    {
        $stockBefore = $this->stock;
        
        if ($type === 'in') {
            $this->stock += $quantity;
        } else {
            $this->stock -= $quantity;
        }
        
        $this->save();

        StockTransaction::create([
            'product_id' => $this->id,
            'type' => $type,
            'quantity' => $quantity,
            'stock_before' => $stockBefore,
            'stock_after' => $this->stock,
            'description' => $description,
            'user_id' => $userId
        ]);
    }
} 