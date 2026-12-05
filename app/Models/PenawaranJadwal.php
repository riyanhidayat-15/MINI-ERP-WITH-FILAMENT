<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenawaranJadwal extends Model
{
    protected $fillable = [
        'penawaran_id', 'menu_id', 'tanggal', 'jumlah', 'harga_satuan', 'subtotal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function penawaran(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
