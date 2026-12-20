<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailInvoice extends Model
{
    protected $table = 'detail_invoice';

    protected $primaryKey = 'id_detail_invoice';

    public $timestamps = false;

    protected $fillable = [
        'id_invoice',
        'id_barang',
        'quantity',
        'amount',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class, 'id_invoice', 'id_invoice');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
