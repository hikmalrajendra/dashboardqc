<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QcLog extends Model
{
    protected $fillable = [
        'batch_id',
        'kecerahan',
        'kekuatan_tarik',
        'kadar_air',
        'status',
        'operator'
    ];

    protected $casts = [
        'kecerahan' => 'decimal:2',
        'kekuatan_tarik' => 'decimal:2',
        'kadar_air' => 'decimal:2',
    ];

    public function getStatusColorAttribute()
    {
        return $this->status === 'PASSED' ? 'success' : 'danger';
    }
}