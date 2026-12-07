<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatSkor extends Model
{
    protected $table = 'riwayat_skor';

    protected $fillable = ['user_id', 'level', 'benar', 'skor', 'naik'];

    protected function casts(): array
    {
        return [
            'naik' => 'boolean',
        ];
    }

    public function pemain(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
