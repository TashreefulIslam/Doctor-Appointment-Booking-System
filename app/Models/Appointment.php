<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $guarded = [];

     public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

     public function doctor(): BelongsTo
        {
            return $this->belongsTo(Doctor::class);
        }
}
