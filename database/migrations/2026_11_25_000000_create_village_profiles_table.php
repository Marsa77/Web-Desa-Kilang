<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('village_name')->default('Desa Kilang');
            $table->string('district')->nullable();
            $table->string('regency')->nullable();
            $table->string('province')->nullable();
            $table->longText('history')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->string('area')->nullable();
            $table->unsignedSmallInteger('hamlets_count')->nullable();
            $table->unsignedInteger('families_count')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('office_hours_weekday')->nullable();
            $table->string('office_hours_weekend')->nullable();
            $table->text('map_embed')->nullable();
            $table->timestamps();
        });

        if (DB::table('village_profiles')->count() === 0) {
            DB::table('village_profiles')->insert([
                'village_name' => 'Desa Kilang',
                'district' => 'Montong Gading',
                'regency' => 'Lombok Timur',
                'province' => 'Nusa Tenggara Barat',
                'history' => implode("\n\n", [
                    'Berdasarkan buku sejarah (Takepan) dan dari informasi / cerita para Leluhur yang lazim disebut Pengelingsir, bahwa kata Kilang berasal dari kata “Ke-Ilang” atau hilang. Konon pada zamannya Raden Pulasari (Raden Satria Jagad) merupakan orang pertama yang menempati wilayah ini, saat itu beliau adalah sosok pemuda sakti yang rendah hati dan beliau anak bungsu dari 9 bersaudara. Tulisan sejarah mencatat bahwa Raden Pulasari mengembara ke hutan utara hanya seorang diri dan hilang beberapa waktu lamanya. Kemudian untuk mengetahui keberadaan dari beliau diutuslah beberapa orang yang terdiri dari para Punggawa Kerajaan berikut hulubalang dan Tukang Falak untuk menemukannya. Dari pencarian tersebut di suatu tempat beliau pernah tampak tetapi setelah dikitari ternyata hilang lagi, lalu muncullah kata “Ke-Ilang”. Kemudian diadakan lagi pencarian sampai akhirnya beliau ditemukan di rumpun bambu petung yang sampai sekarang orang menyebutnya Kebon Nyangget karena letaknya yang persis di atas tebing terjal.',
                    'Saat itu Raden Pulasari diminta pulang oleh para punggawa yang ditugaskan namun beliau bersikeras ingin tetap tinggal. Setelah matur pawikan atau pemberitahuan diperintahkanlah para utusan untuk membawa serta 33 orang prajurit dan ikut serta seorang bibinya untuk kembali lagi ke wilayah utara dimana Raden Pulasari ditemukan dengan tujuan agar dapat membentuk pemukiman berikut Pemerintahan sendiri.',
                    'Dalam perjalanan sejarahnya Raden Pulasari adalah Raja Kilang dengan menguasai wilayah dari Selatan membujur ke Utara (Bumbang-Orong taker Perian Taer-aer dan hutannya) dan sebagai pusat pemerintahannya di Peresak Kilang (Kilang Selatan). Pada masa pemerintahannya beliau terkenal sebagai sosok yang arif dan bijaksana.',
                ]),
                'vision' => 'Terwujudnya Desa Kilang yang Mandiri, Sejahtera, dan Berbudaya',
                'mission' => implode("\n", [
                    'Meningkatkan kualitas sumber daya manusia melalui pendidikan dan pelatihan',
                    'Mengembangkan potensi ekonomi lokal untuk meningkatkan kesejahteraan masyarakat',
                    'Mempertahankan dan melestarikan nilai-nilai budaya dan adat istiadat',
                    'Meningkatkan pelayanan publik yang transparan dan akuntabel',
                    'Membangun infrastruktur desa yang mendukung pembangunan berkelanjutan',
                ]),
                'area' => '190 Ha',
                'hamlets_count' => 9,
                'families_count' => null,
                'address' => 'Kantor Desa Kilang, Kecamatan Montong Gading, Kabupaten Lombok Timur, Nusa Tenggara Barat',
                'phone' => '0838-3167-1252',
                'email' => 'desakilang@gmail.com',
                'office_hours_weekday' => 'Senin – Kamis 08.00 – 16.00 WITA',
                'office_hours_weekend' => 'Jumat – Sabtu 08.00 – 11.00 WITA',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};
