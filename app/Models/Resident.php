<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    protected $table = 'residents';

    protected $guarded = [];

    // // Relasi ke model User
    // public function user()
    // {
    //     return $this->belongsTo(User::class);
    // }

    // Accessor untuk gender label (Bahasa Indonesia)
    public function getGenderLabelAttribute()
    {
        return match ($this->gender) {
            'male' => 'Laki-laki',
            'female' => 'Perempuan',
            default => 'Tidak Diketahui',
        };
    }

    // Accessor untuk marital status label (Bahasa Indonesia)
    public function getMaritalStatusLabelAttribute()
    {
        return match ($this->marital_status) {
            'single' => 'Belum Menikah',
            'married' => 'Menikah',
            'divorced' => 'Cerai',
            'divorce' => 'Cerai',
            'widowed' => 'Janda/Duda',
            'widower' => 'Duda',
            default => 'Tidak Diketahui',
        };
    }

    // Accessor untuk status label (Bahasa Indonesia)
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'moved' => 'Pindah',
            'deceased' => 'Almarhum',
            default => 'Tidak Diketahui',
        };
    }
}
