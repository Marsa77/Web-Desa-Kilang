<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class complaint extends Model
{
    protected $guarded = [];

    // Relasi ke Resident
    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function messages()
    {
        return $this->hasMany(ComplaintMessage::class);
    }

    public function getStatusLabelAttribute() // status_label
    {
        return match ($this->status) {
            'new' => 'Baru',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai',
            default => 'Tidak Diketahui',
        };
    }

    public function getreportDateLabelAttribute() // report date label
    {
        return \Carbon\Carbon::parse($this->report_date)->format('d M Y, H:i:s');
    }
}
