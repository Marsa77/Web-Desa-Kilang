@extends('layouts.public')

@section('title', 'Galeri Desa')

@section('content')
    <x-public.hero eyebrow="Dokumentasi" icon="fa-images" title="Galeri Desa Kilang"
        subtitle="Dokumentasi kegiatan pemerintahan, pelayanan masyarakat, dan aktivitas warga Desa Kilang.">
        <a href="/berita" class="wp-btn wp-btn-yellow">
            <i class="fas fa-newspaper"></i> Berita Desa
        </a>
        <a href="/transparansi"
            class="wp-btn border border-white/20 bg-white/5 text-white backdrop-blur hover:bg-white hover:text-[#043873]">
            <i class="fas fa-balance-scale"></i> Transparansi
        </a>
    </x-public.hero>

    <section class="mx-auto max-w-6xl px-5 py-14 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="wp-eyebrow"><i class="fas fa-camera"></i> Album Desa</span>
                <h2 class="wp-title-sm mt-3">Dokumentasi Kegiatan</h2>
                <p class="mt-2 text-sm text-[#556987]">Klik foto untuk melihat ukuran penuh.</p>
            </div>
            <span class="wp-chip w-fit">{{ $galleries->count() }} foto</span>
        </div>

        @if ($galleries->count())
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <a href="{{ asset($gallery->image) }}" target="_blank" rel="noopener"
                        class="wp-card wp-card-hover group overflow-hidden text-decoration-none">
                        <div class="relative h-56 overflow-hidden bg-[#eaf3fe]">
                            <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title ?? 'Galeri Desa Kilang' }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <span
                                class="absolute inset-0 flex items-center justify-center bg-[#043873]/0 transition-colors duration-300 group-hover:bg-[#043873]/45">
                                <span
                                    class="flex h-11 w-11 scale-75 items-center justify-center rounded-full bg-white text-[#043873] opacity-0 transition-all duration-300 group-hover:scale-100 group-hover:opacity-100">
                                    <i class="fas fa-expand text-sm"></i>
                                </span>
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3 px-5 py-4">
                            <p class="text-sm font-semibold text-[#043873]">
                                {{ $gallery->title ?: 'Dokumentasi Desa Kilang' }}
                            </p>
                            <i class="fas fa-arrow-up-right-from-square text-[10px] text-[#9fb3c8]"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="wp-card p-12 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#eaf3fe] text-xl text-[#2f80ed]">
                    <i class="fas fa-images"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-[#043873]">Belum ada foto di galeri</p>
                <p class="mt-1 text-sm text-[#556987]">Dokumentasi kegiatan desa akan tampil di sini setelah diunggah.</p>
            </div>
        @endif
    </section>
@endsection
