<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nota extends Model
{
    protected $table = 'nota';

    protected $primaryKey = 'id_nota';

    public $timestamps = false;

    protected $fillable = [
        'tanggal_nota',
        'total_jumlah_nota',
        'id_customer',
        'id_petugas',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function detailNotas(): HasMany
    {
        return $this->hasMany(DetailNota::class, 'id_nota', 'id_nota');
    }
}
