<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customer';

    protected $primaryKey = 'id_customer';

    public $timestamps = false;

    protected $fillable = [
        'nama_customer',
        'alamat',
        'nomor_telepon',
        'email',
    ];

    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class, 'id_customer', 'id_customer');
    }
}
