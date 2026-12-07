<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasMasukDet extends Model
{
    protected $table = 'kas_masuk_det';

    public $incrementing = false;

    protected $primaryKey = null;

    protected $fillable = [
        'idkm',
        'idakun',
        'nildb'
    ];
}