<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Petugas extends Model
{
    protected $table = 'petugas';

    protected $primaryKey = 'id_petugas';

    public $timestamps = false;

    protected $fillable = [
        'nama_petugas',
        'username',
        'password',
    ];

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'id_petugas', 'id_petugas');
    }

    public function notas(): HasMany
    {
        return $this->hasMany(Nota::class, 'id_petugas', 'id_petugas');
    }
}
