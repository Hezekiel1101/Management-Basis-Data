<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailNota extends Model
{
    protected $table = 'detail_nota';

    protected $primaryKey = 'id_detail_nota';

    public $timestamps = false;

    protected $fillable = [
        'id_nota',
        'id_barang',
        'banyaknya',
        'subtotal',
    ];

    public function nota(): BelongsTo
    {
        return $this->belongsTo(Nota::class, 'id_nota', 'id_nota');
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
