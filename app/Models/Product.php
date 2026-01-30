<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage ;

class Product extends Model
{


    use SoftDeletes;

    protected $fillable = ['name', 'thumbnail', 'about', 'price', 'category_id', 'is_popular'];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // product ini dijual oleh berapa merchant / toko apa saja
    public function merchants()
    {
        return $this->belongsToMany(Merchant::class, 'merchant_products')
                    ->withPivot('stock')
                    ->withTimestamps();
    }

    public function warehouses()
    {
        return $this->belongsToMany(Warehouse::class, 'warehouse_products')
                    ->withPivot('stock')
                    ->withTimestamps();
    }

    // product ini ada di berapa transaksi
    public function transactions()
    {
        return $this->hasMany(TransactionProduct::class);
    }

    // total stock product ini di semua warehouse
    public function getWarehouseProductStock()
    {
        return $this->warehouses()->sum('stock');
    }



    public function getThumbnailAttribute($value)
    {
        if(!$value) {
            return null;
        };

        return url(Storage::url($value));
    }
}
