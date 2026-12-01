@extends('layouts.public')

@section('title', Str::limit($news->title, 60))
@section('description', Str::limit($news->summary ?? strip_tags($news->content), 150))

@section('content')
    <section class="relative overflow-hidden bg-[#043873] text-white">
        <div class="wp-hero-grid pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full bg-[#4f9cf9]/30 blur-3xl"></div>

        <div class="relative mx-auto max-w-4xl px-5 pb-16 pt-9 sm:px-6 sm:pb-20 sm:pt-11 lg:px-8">
            <nav aria-label="Breadcrumb"
                class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9fc3ee]">
                <a href="/" class="transition-colors hover:text-white">Beranda</a>
                <i class="fas fa-chevron-right text-[7px] text-[#5c8cc4]"></i>
                <a href="/berita" class="transition-colors hover:text-white">Berita</a>
                <i class="fas fa-chevron-right text-[7px] text-[#5c8cc4]"></i>
                <span class="text-[#ffe492]">Detail</span>
            </nav>

            <p class="mt-8 flex flex-wrap items-center gap-3 text-[10px] font-bold uppercase tracking-[0.18em] text-[#ffe492]">
                <span class="inline-flex items-center gap-1.5"><i class="fas fa-calendar-day"></i>
                    {{ $news->created_at ? $news->created_at->format('d M Y') : '' }}</span>
                <span class="text-[#5c8cc4]">•</span>
                <span class="inline-flex items-center gap-1.5"><i class="fas fa-clock"></i>
                    {{ $news->created_at ? $news->created_at->format('H:i') : '' }} WITA</span>
            </p>

            <h1 class="mt-4 text-2xl font-extrabold leading-[1.15] tracking-tight sm:text-4xl">
                {{ $news->title }}
            </h1>

            @if ($news->summary)
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-[#c9dcf6] sm:text-base">{{ $news->summary }}</p>
            @endif
        </div>

        <svg class="relative block h-8 w-full text-white sm:h-10" viewBox="0 0 1440 60" preserveAspectRatio="none"
            fill="currentColor" aria-hidden="true">
            <path d="M0,30 C220,62 420,2 720,18 C1020,34 1220,60 1440,26 L1440,60 L0,60 Z" />
        </svg>
    </section>

    <article class="mx-auto max-w-4xl px-5 py-12 sm:px-6 lg:px-8">
        @if ($news->image_path)
            <figure class="wp-card mb-8 overflow-hidden">
                <img src="{{ asset($news->image_path) }}" alt="{{ $news->title }}" class="max-h-[460px] w-full object-cover">
            </figure>
        @endif

        <div class="wp-prose">
            {!! nl2br(e($news->content)) !!}
        </div>

        <div class="mt-10 flex flex-col gap-4 border-t border-[#e8eef7] pt-6 sm:flex-row sm:items-center sm:justify-between">
            <a href="/berita" class="wp-btn wp-btn-outline w-fit">
                <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Berita
            </a>
            <p class="text-xs text-[#8aa0b8]">
                Dipublikasikan {{ $news->created_at ? $news->created_at->format('d/m/Y H:i') : '' }} WITA
            </p>
        </div>
    </article>
@endsection
