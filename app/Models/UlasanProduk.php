<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanProduk extends Model {
    protected $table = 'ulasan_produks';

    protected $fillable = [
        'IDpesanan',
        'customerID',
        'nama',
        'namaproduk',
        'foto',
        'isi_ulasan',
        'rating',
        'product_id',
    ];

    public function produk() {
        return $this->belongsTo(Produk::class, 'product_id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customerID', 'customerID');
    }
}