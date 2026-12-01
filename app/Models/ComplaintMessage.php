<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplaintMessage extends Model
{
    protected $guarded = [];

    public function complaint()
    {
        return $this->belongsTo(complaint::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
