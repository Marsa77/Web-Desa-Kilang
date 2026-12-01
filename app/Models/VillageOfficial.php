<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageOfficial extends Model
{
    public const CATEGORIES = [
        'kepala_desa' => 'Kepala Desa',
        'sekretaris' => 'Sekretaris Desa',
        'kaur' => 'Kepala Urusan (Kaur)',
        'kadus' => 'Kepala Dusun (Kadus)',
        'bpd' => 'Badan Permusyawaratan Desa (BPD)',
        'lembaga' => 'Lembaga Kemasyarakatan',
    ];

    protected $table = 'village_officials';

    protected $guarded = [];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Lainnya';
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
