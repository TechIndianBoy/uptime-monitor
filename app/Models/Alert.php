<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_id',
        'type',
        'message',
        'sent_to',
        'sent_at',
        'is_resolved',
        'is_active',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'is_resolved' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }
}
