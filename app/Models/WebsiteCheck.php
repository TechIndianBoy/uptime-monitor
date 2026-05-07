<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'website_id',
        'status',
        'response_code',
        'response_time_ms',
        'error_message',
        'checked_at',
        'is_active',
    ];

    protected $casts = [
        'checked_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }
}
