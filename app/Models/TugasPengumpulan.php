<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TugasPengumpulan extends Model
{
    protected $table = 'tugas_pengumpulans';

    protected $fillable = [
        'tugas_id',
        'siswa_id',
        'file',
        'jawaban_teks',
        'nilai',
        'dikumpulkan_pada',
    ];

    protected $casts = [
        'dikumpulkan_pada' => 'datetime',
    ];

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(Tugas::class);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
