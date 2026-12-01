@extends('layouts.public')

@section('title', 'Profil Desa')

@php
    $villageName = $profile?->village_name ?: 'Desa Kilang';
    $history = $profile?->historyParagraphs() ?? [];
    $missions = $profile?->missionLines() ?? [];
    $show = fn($value, $suffix = '') => filled($value) ? $value . $suffix : '—';
@endphp

@section('content')
    <x-public.hero eyebrow="Informasi Umum" icon="fa-home" title="Profil {{ $villageName }}"
        subtitle="Sejarah, visi dan misi, kondisi geografis, demografi, serta potensi yang dimiliki {{ $villageName }}{{ $profile?->district ? ', Kecamatan ' . $profile->district : '' }}.">
        <a href="/pemerintah-desa" class="wp-btn wp-btn-yellow">
            <i class="fas fa-users"></i> Struktur Pemerintahan
        </a>
        <a href="/transparansi"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-balance-scale"></i> Transparansi Desa
        </a>
    </x-public.hero>

    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <span class="wp-eyebrow"><i class="fas fa-book-open"></i> Sejarah</span>
                <h2 class="wp-title-sm mt-3">Sejarah {{ $villageName }}</h2>

                <div class="wp-prose mt-4">
                    @forelse ($history as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @empty
                        <p class="text-sm text-[#556987]">Sejarah desa belum diisi. Administrator dapat melengkapinya melalui menu Profil Desa.</p>
                    @endforelse
                </div>
            </div>

            <aside class="space-y-4">
                <div class="wp-card p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8aa0b8]">Sekilas Desa</p>
                    <dl class="mt-4 space-y-4">
                        <div class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-3">
                            <dt class="text-xs font-medium text-[#556987]">Luas Wilayah</dt>
                            <dd class="text-sm font-bold text-[#043873]">{{ $show($profile?->area) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-3">
                            <dt class="text-xs font-medium text-[#556987]">Jumlah Dusun</dt>
                            <dd class="text-sm font-bold text-[#043873]">{{ $show($profile?->hamlets_count) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-b border-[#eef4fb] pb-3">
                            <dt class="text-xs font-medium text-[#556987]">Kecamatan</dt>
                            <dd class="text-sm font-bold text-[#043873]">{{ $show($profile?->district) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs font-medium text-[#556987]">Kabupaten</dt>
                            <dd class="text-sm font-bold text-[#043873]">{{ $show($profile?->regency) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl bg-[#043873] p-6 text-white">
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#ffe492]">Peta Wilayah</p>
                    <p class="mt-2 text-sm leading-relaxed text-[#c9dcf6]">
                        Lihat batas dan letak administratif {{ $villageName }} pada peta di bagian bawah halaman.
                    </p>
                    <a href="#peta" class="mt-4 inline-flex items-center gap-2 text-xs font-semibold text-[#ffe492] hover:text-white">
                        Buka peta <i class="fas fa-arrow-down text-[10px]"></i>
                    </a>
                </div>
            </aside>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="border-y border-[#e8eef7] bg-[#f7fafd] py-14">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="wp-eyebrow"><i class="fas fa-compass"></i> Arah Pembangunan</span>
                <h2 class="wp-title-sm mt-3">Visi dan Misi Desa</h2>
                <p class="mt-2 text-sm text-[#556987]">Arah pembangunan {{ $villageName }} yang menjadi pedoman seluruh
                    program pemerintahan desa.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-5">
                <div class="rounded-2xl bg-[#043873] p-7 text-white lg:col-span-2">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#ffe492]">Visi</p>
                    <p class="mt-4 text-xl font-bold leading-snug">
                        @if (filled($profile?->vision))
                            &ldquo;{{ $profile->vision }}&rdquo;
                        @else
                            Visi desa belum diisi.
                        @endif
                    </p>
                    <div class="mt-6 flex items-center gap-2 text-xs text-[#9fc3ee]">
                        <i class="fas fa-quote-left"></i> Visi {{ $villageName }}
                    </div>
                </div>

                <div class="wp-card p-7 lg:col-span-3">
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8aa0b8]">Misi</p>
                    @if (count($missions))
                        <ol class="mt-4 space-y-3">
                            @foreach ($missions as $misi)
                                <li class="flex items-start gap-3 text-sm leading-relaxed text-[#475569]">
                                    <span
                                        class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#eaf3fe] text-[11px] font-bold text-[#2f80ed]">{{ $loop->iteration }}</span>
                                    {{ $misi }}
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="mt-4 text-sm text-[#556987]">Misi desa belum diisi.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Geografis & Demografis --}}
    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="wp-eyebrow"><i class="fas fa-map"></i> Wilayah</span>
            <h2 class="wp-title-sm mt-3">Geografis dan Demografis</h2>
            <p class="mt-2 text-sm text-[#556987]">Data umum wilayah dan batas administratif {{ $villageName }}.</p>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
        ['Luas Wilayah', $show($stats['area'])],
        ['Jumlah Penduduk', $show($stats['total'] ? number_format($stats['total'], 0, ',', '.') : null, ' Jiwa')],
        ['Jumlah KK', $show($stats['families'] ? number_format($stats['families'], 0, ',', '.') : null, ' KK')],
        ['Kepadatan', $show($stats['density'] ? number_format($stats['density'], 0, ',', '.') : null, ' jiwa/km²')],
    ] as [$label, $value])
                <div class="wp-card p-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">{{ $label }}</p>
                    <p class="mt-2 text-xl font-extrabold text-[#043873]">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="wp-card overflow-hidden">
                <div class="border-b border-[#eef4fb] px-6 py-4">
                    <h3 class="text-sm font-bold text-[#043873]"><i class="fas fa-arrows-alt-h mr-2 text-[#4f9cf9]"></i>Batas Wilayah</h3>
                </div>
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-[#eef4fb]">
                        @foreach ([
        'Batas Utara' => 'Desa Montong Betok / Lendang Belo',
        'Batas Selatan' => 'Desa Sukadana / Desa Rarang',
        'Batas Timur' => 'Desa Montong Betok / Desa Sukadana',
        'Batas Barat' => 'Desa Jenggik / Desa Lando',
    ] as $arah => $batas)
                            <tr>
                                <th class="w-2/5 px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#8aa0b8]">{{ $arah }}</th>
                                <td class="px-6 py-3 font-medium text-[#043873]">{{ $batas }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="wp-card overflow-hidden">
                <div class="border-b border-[#eef4fb] px-6 py-4">
                    <h3 class="text-sm font-bold text-[#043873]"><i class="fas fa-users mr-2 text-[#4f9cf9]"></i>Data Kependudukan</h3>
                </div>
                <table class="w-full text-sm">
                    <tbody class="divide-y divide-[#eef4fb]">
                        @foreach ([
        'Jumlah Penduduk' => $show($stats['total'] ? number_format($stats['total'], 0, ',', '.') : null, ' Jiwa'),
        'Laki-laki' => $show($stats['male'] ? number_format($stats['male'], 0, ',', '.') : null, ' Jiwa'),
        'Perempuan' => $show($stats['female'] ? number_format($stats['female'], 0, ',', '.') : null, ' Jiwa'),
        'Jumlah Kepala Keluarga' => $show($stats['families'] ? number_format($stats['families'], 0, ',', '.') : null, ' KK'),
        'Kepadatan Penduduk' => $show($stats['density'] ? number_format($stats['density'], 0, ',', '.') : null, ' jiwa/km²'),
        'Jumlah Dusun' => $show($stats['hamlets'], ' Dusun'),
    ] as $label => $value)
                            <tr>
                                <th class="w-2/5 px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-[#8aa0b8]">{{ $label }}</th>
                                <td class="px-6 py-3 font-medium text-[#043873]">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Potensi --}}
    <section class="border-y border-[#e8eef7] bg-[#f7fafd] py-14">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="wp-eyebrow"><i class="fas fa-seedling"></i> Potensi</span>
                <h2 class="wp-title-sm mt-3">Potensi {{ $villageName }}</h2>
                <p class="mt-2 text-sm text-[#556987]">Sektor unggulan yang menjadi penggerak perekonomian dan
                    kesejahteraan masyarakat desa.</p>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
        ['fa-seedling', 'Pertanian', 'Komoditas utama padi, jagung, dan berbagai jenis sayuran.'],
        ['fa-cow', 'Peternakan', 'Ternak sapi, kambing, dan unggas sebagai sumber penghasilan tambahan.'],
        ['fa-utensils', 'UMKM', 'Kerajinan tangan dan produk makanan khas daerah yang terus berkembang.'],
        ['fa-mountain', 'Pariwisata', 'Potensi wisata alam dan budaya untuk meningkatkan perekonomian desa.'],
    ] as [$icon, $title, $desc])
                    <div class="wp-card wp-card-hover p-6">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                            <i class="fas {{ $icon }}"></i>
                        </span>
                        <h3 class="mt-4 text-sm font-bold text-[#043873]">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#556987]">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Peta --}}
    <section id="peta" class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <span class="wp-eyebrow"><i class="fas fa-location-dot"></i> Lokasi</span>
            <h2 class="wp-title-sm mt-3">Peta Wilayah Desa</h2>
            <p class="mt-2 text-sm text-[#556987]">Lokasi Kantor {{ $villageName }}{{ $profile?->district ? ', Kecamatan ' . $profile->district : '' }}{{ $profile?->regency ? ', Kabupaten ' . $profile->regency : '' }}.</p>
        </div>

        <div class="wp-card mt-6 overflow-hidden">
            <iframe src="{{ $profile?->mapEmbedUrl() ?? 'https://www.google.com/maps?q=Desa+Kilang&output=embed' }}"
                width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" title="Peta {{ $villageName }}"></iframe>
        </div>
    </section>

    {{-- Kontak --}}
    <section class="border-t border-[#e8eef7] bg-[#f7fafd] py-14">
        <div class="mx-auto max-w-6xl px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
        ['fa-map-marker-alt', 'Alamat', $profile?->fullAddress() ?: '—'],
        ['fa-phone', 'Telepon', $profile?->phone ?: '—'],
        ['fa-envelope', 'Email', $profile?->email ?: '—'],
        ['fa-clock', 'Jam Operasional', trim(implode(' · ', array_filter([$profile?->office_hours_weekday, $profile?->office_hours_weekend]))) ?: '—'],
    ] as [$icon, $label, $value])
                    <div class="wp-card p-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#eaf3fe] text-[#2f80ed]">
                            <i class="fas {{ $icon }}"></i>
                        </span>
                        <p class="mt-4 text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">{{ $label }}</p>
                        <p class="mt-1.5 text-sm font-medium leading-relaxed text-[#043873]">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
