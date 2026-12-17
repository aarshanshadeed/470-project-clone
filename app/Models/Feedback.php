<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedback';

    protected $fillable = [
        'user_id',
        'delivery_log_id',
        'confirmation_type',
        'rating',
        'missing_items_detail',
        'comments',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function deliveryLog(): BelongsTo
    {
        return $this->belongsTo(DeliveryLog::class);
    }
}
