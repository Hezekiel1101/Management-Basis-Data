<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $table = 'supplier';

    protected $primaryKey = 'id_supplier';

    public $timestamps = false;

    protected $fillable = [
        'nama_supplier',
        'alamat',
        'nomor_telepon',
        'email',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'id_supplier', 'id_supplier');
    }
}
