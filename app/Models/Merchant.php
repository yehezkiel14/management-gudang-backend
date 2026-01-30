<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Merchant extends Model
{
    //

    use SoftDeletes;

    protected $fillable = ['name', 'address', 'photo', 'phone', 'keeper_id'];

    // merchant ini dijaga oleh siapa
    public function keeper()
    {
        return $this->belongsTo(User::class, 'keeper_id');
    }

    // merchant ini menjual produk apa saja
    public function products()
    {
        return $this->belongsToMany(Product::class, 'merchant_products')
                    ->withPivot('stock')
                    ->withPivot('warehouse_id')
                    ->withTimestamps();
    }

    // merchant ini punya berapa transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    
    public function getPhotoAttribute($value)
    {
        if(!$value) {
            return null;
        };

        return url(Storage::url($value));
    }
}
