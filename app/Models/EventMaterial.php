<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventMaterial extends Model
{
    protected $fillable = [
        'event_id',
        'title',
        'file',
    ];

        public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
