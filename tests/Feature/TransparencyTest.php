<?php

namespace Tests\Feature;

use App\Models\Finance;
use App\Models\VillageDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransparencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_transparency_page_is_accessible(): void
    {
        $this->withoutVite();

        Finance::create([
            'type' => 'income',
            'date' => now()->toDateString(),
            'source' => 'Dana Desa',
            'amount' => 100000000,
        ]);

        Finance::create([
            'type' => 'expense',
            'date' => now()->toDateString(),
            'purpose' => 'Pembangunan Jalan',
            'amount' => 40000000,
            'description' => 'Pekerjaan jalan desa',
        ]);

        VillageDocument::create([
            'category' => 'apbdes',
            'title' => 'APBDes Desa Kilang',
            'year' => (int) now()->format('Y'),
            'published' => true,
        ]);

        $response = $this->get('/transparansi');

        $response->assertOk();
        $response->assertSee('Transparansi Desa');
        $response->assertSee('APBDes & LPJ');
        $response->assertSee('APBDes Desa Kilang');
        $response->assertSee('Dana Desa');
    }

    public function test_draft_documents_are_not_shown_publicly(): void
    {
        $this->withoutVite();

        VillageDocument::create([
            'category' => 'apbdes',
            'title' => 'Dokumen Draft Internal',
            'published' => false,
        ]);

        $response = $this->get('/transparansi');

        $response->assertOk();
        $response->assertDontSee('Dokumen Draft Internal');
    }
}
