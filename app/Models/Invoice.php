<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    protected $table = 'invoice';

    protected $primaryKey = 'id_invoice';

    public $timestamps = false;

    protected $fillable = [
        'no_invoice',
        'tanggal',
        'jatuh_tempo',
        'payment',
        'total',
        'id_supplier',
        'id_petugas',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function detailInvoices(): HasMany
    {
        return $this->hasMany(DetailInvoice::class, 'id_invoice', 'id_invoice');
    }
}
