<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    use HasFactory;

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function reorderQuantity(): int
    {
        return max(0, $this->minimum_stock - $this->quantity);
    }

    public function scopeNeedsReorder($query)
    {
        return $query->whereColumn('quantity', '<', 'minimum_stock');
    }
}
