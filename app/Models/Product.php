<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Stock; // importante referenciar o model Stock

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'barcode',
        'lote',
        'supplier_id',
        'category_id',
        'unit_price',
        'box_price',
        'units_per_box',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // RELAÇÃO COM STOCKS
    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    // Lotes distintos do produto (opcional, útil para selects)
    public function getLotesAttribute()
    {
        return $this->stocks()->distinct()->pluck('lote')->toArray();
    }
}
