<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderAssignment extends Model
{
    protected $table = 'order_assignments';

    protected $fillable = [
        'order_id',
        'kelompok_uuid',
        'karyawan_id',
        'tugas',
        'status',
        'tanggal_mulai',
        'tanggal_selesai',
        'catatan',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function karyawan(): BelongsTo
    {
        return $this->belongsTo(Karyawan::class);
    }
}