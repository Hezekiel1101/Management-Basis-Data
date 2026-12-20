<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';

    protected $primaryKey = 'id_barang';

    public $timestamps = false;

    protected $fillable = [
        'nama_barang',
        'satuan',
        'harga_beli',
        'harga_jual',
        'keterangan',
    ];

    public function detailInvoices(): HasMany
    {
        return $this->hasMany(DetailInvoice::class, 'id_barang', 'id_barang');
    }

    public function detailNotas(): HasMany
    {
        return $this->hasMany(DetailNota::class, 'id_barang', 'id_barang');
    }
}
