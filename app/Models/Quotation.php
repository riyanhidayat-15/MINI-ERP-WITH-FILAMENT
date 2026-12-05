<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'no_referensi', 'customer_id', 'kota', 'tanggal_surat', 'tanggal_quotation',
        'valid_until', 'perihal', 'perusahaan_tujuan', 'cp', 'pengirim',
        'penandatangan_perusahaan', 'penandatangan_nama', 'po_number',
        'subtotal', 'discount_percentage', 'discount_amount', 'total_amount',
        'amount_in_words', 'status', 'notes',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'valid_until' => 'date',
        'tanggal_surat' => 'date',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(PenawaranJadwal::class);
    }

    public function isEditable(): bool
    {
        return $this->status === 'draft';
    }
}
