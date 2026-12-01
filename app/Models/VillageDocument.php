<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class VillageDocument extends Model
{
    /**
     * Kategori dokumen publik (PPID Desa).
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'apbdes' => 'APBDes & LPJ',
        'rpjmdes' => 'RPJMDes',
        'rkpdes' => 'RKPDes',
        'peraturan' => 'Peraturan Desa & Perkades',
        'program' => 'Program & Kegiatan',
        'dip' => 'Daftar Informasi Publik (DIP)',
        'formulir' => 'Formulir Permohonan Informasi',
        'lain' => 'Dokumen Lain',
    ];

    protected $table = 'village_documents';

    protected $guarded = [];

    protected $casts = [
        'year' => 'integer',
        'published' => 'boolean',
    ];

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }
}
