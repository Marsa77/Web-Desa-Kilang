@extends('layouts.public')

@section('title', 'Kontak & Jam Pelayanan')

@php
    $villageName = $profile?->village_name ?: 'Desa Kilang';
    $phoneDigits = preg_replace('/\D+/', '', (string) $profile?->phone);
    $whatsapp = $profile?->whatsappNumber();
@endphp

@section('content')
    <x-public.hero eyebrow="Bantuan" icon="fa-address-book" title="Kontak & Jam Pelayanan"
        subtitle="Hubungi atau kunjungi Kantor {{ $villageName }} pada hari dan jam pelayanan yang telah ditentukan.">
        @if ($whatsapp)
            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" class="wp-btn wp-btn-yellow">
                <i class="fab fa-whatsapp"></i> Chat WhatsApp
            </a>
        @endif
        @if ($phoneDigits)
            <a href="tel:{{ $phoneDigits }}"
                class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
                <i class="fas fa-phone"></i> Telepon Kantor
            </a>
        @endif
    </x-public.hero>

    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            {{-- Kontak Desa --}}
            <div class="wp-card p-7 lg:col-span-2">
                <span class="wp-eyebrow"><i class="fas fa-building"></i> Kantor Desa</span>
                <h2 class="wp-title-sm mt-3">Informasi Kontak</h2>
                <p class="mt-2 text-sm text-[#556987]">
                    Sampaikan pertanyaan, permohonan layanan, atau aduan melalui kanal resmi berikut.
                </p>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-[#eef4fb] bg-[#f7fafd] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">Alamat</p>
                        <p class="mt-1.5 flex items-start gap-2 text-sm font-medium leading-relaxed text-[#043873]">
                            <i class="fas fa-map-marker-alt mt-0.5 text-[#2f80ed]"></i>
                            {{ $profile?->fullAddress() ?: '—' }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-[#eef4fb] bg-[#f7fafd] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">Telepon</p>
                        @if ($phoneDigits)
                            <a href="tel:{{ $phoneDigits }}"
                                class="mt-1.5 flex items-start gap-2 text-sm font-medium text-[#043873] hover:text-[#2f80ed]">
                                <i class="fas fa-phone mt-0.5 text-[#2f80ed]"></i> {{ $profile->phone }}
                            </a>
                        @else
                            <p class="mt-1.5 text-sm font-medium text-[#043873]">—</p>
                        @endif
                    </div>
                    <div class="rounded-xl border border-[#eef4fb] bg-[#f7fafd] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">Email</p>
                        @if (filled($profile?->email))
                            <a href="mailto:{{ $profile->email }}"
                                class="mt-1.5 flex items-start gap-2 break-all text-sm font-medium text-[#043873] hover:text-[#2f80ed]">
                                <i class="fas fa-envelope mt-0.5 text-[#2f80ed]"></i> {{ $profile->email }}
                            </a>
                        @else
                            <p class="mt-1.5 text-sm font-medium text-[#043873]">—</p>
                        @endif
                    </div>
                    <div class="rounded-xl border border-[#eef4fb] bg-[#f7fafd] p-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8aa0b8]">WhatsApp</p>
                        @if ($whatsapp)
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                                class="mt-1.5 flex items-start gap-2 text-sm font-medium text-[#043873] hover:text-[#2f80ed]">
                                <i class="fab fa-whatsapp mt-0.5 text-[#2f80ed]"></i> {{ $profile->phone }}
                            </a>
                        @else
                            <p class="mt-1.5 text-sm font-medium text-[#043873]">—</p>
                        @endif
                    </div>
                </div>

                <div class="mt-6 rounded-xl border border-[#bfdbfe] bg-[#eaf3fe] p-4 text-sm text-[#043873]">
                    <p class="flex items-start gap-2.5">
                        <i class="fas fa-info-circle mt-0.5 text-[#2f80ed]"></i>
                        <span>Untuk permohonan informasi publik (PPID), lihat panduan pada halaman
                            <a href="/transparansi#permohonan" class="font-semibold text-[#2f80ed] underline">Transparansi &amp; PPID</a>.</span>
                    </p>
                </div>
            </div>

            {{-- Jam Operasional --}}
            <div class="rounded-2xl bg-[#043873] p-7 text-white">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#cfe3fb]">
                    <i class="fas fa-clock text-[#ffe492]"></i> Jam Layanan
                </span>
                <h2 class="mt-4 text-lg font-extrabold">Jam Operasional</h2>

                <ul class="mt-6 space-y-4">
                    <li class="border-b border-white/10 pb-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#ffe492]">Hari Kerja</p>
                        <p class="mt-1 text-lg font-extrabold">{{ $profile?->office_hours_weekday ?: '—' }}</p>
                    </li>
                    <li class="border-b border-white/10 pb-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#ffe492]">Akhir Pekan</p>
                        <p class="mt-1 text-lg font-extrabold">{{ $profile?->office_hours_weekend ?: '—' }}</p>
                    </li>
                    <li>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#fca5a5]">Minggu</p>
                        <p class="mt-1 text-xl font-extrabold">Libur</p>
                        <p class="text-xs text-[#9fc3ee]">Pelayanan tutup</p>
                    </li>
                </ul>

                <p class="mt-6 text-xs leading-relaxed text-[#9fc3ee]">
                    Pelayanan desa tidak dipungut biaya. Bawa dokumen persyaratan yang lengkap agar proses lebih cepat.
                </p>
            </div>
        </div>

        {{-- Lokasi --}}
        <div class="mt-10">
            <span class="wp-eyebrow"><i class="fas fa-location-dot"></i> Lokasi</span>
            <h2 class="wp-title-sm mt-3">Peta Kantor Desa</h2>
            <div class="wp-card mt-5 overflow-hidden">
                <iframe src="{{ $profile?->mapEmbedUrl() ?? 'https://www.google.com/maps?q=Desa+Kilang&output=embed' }}"
                    width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" title="Peta Kantor {{ $villageName }}"></iframe>
            </div>
        </div>
    </section>
@endsection
