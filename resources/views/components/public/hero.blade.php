@props([
    'eyebrow' => 'Desa Kilang',
    'title',
    'subtitle' => null,
    'icon' => null,
])

<section class="relative overflow-hidden bg-[#043873] text-white">
    <div class="wp-hero-grid pointer-events-none absolute inset-0"></div>
    <div class="pointer-events-none absolute -right-24 -top-28 h-80 w-80 rounded-full bg-[#4f9cf9]/30 blur-3xl">
    </div>
    <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-[#ffe492]/10 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-5 pb-16 pt-9 sm:px-6 sm:pb-20 sm:pt-11 lg:px-8">
        <nav aria-label="Breadcrumb"
            class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9fc3ee]">
            <a href="/" class="transition-colors hover:text-white">Beranda</a>
            <i class="fas fa-chevron-right text-[7px] text-[#5c8cc4]"></i>
            <span class="text-[#ffe492]">{{ $title }}</span>
        </nav>

        <div class="mt-8 max-w-3xl">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[10px] font-bold uppercase tracking-[0.2em] text-[#cfe3fb] backdrop-blur">
                @if ($icon)
                    <i class="fas {{ $icon }} text-[#ffe492]"></i>
                @endif
                {{ $eyebrow }}
            </span>

            <h1 class="mt-5 text-3xl font-extrabold leading-[1.1] tracking-tight sm:text-4xl lg:text-[2.75rem]">
                {{ $title }}
            </h1>

            @if ($subtitle)
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-[#c9dcf6] sm:text-base">{{ $subtitle }}</p>
            @endif

            @if (! $slot->isEmpty())
                <div class="mt-7 flex flex-wrap items-center gap-3">{{ $slot }}</div>
            @endif
        </div>
    </div>

    <svg class="relative block h-8 w-full text-white sm:h-10" viewBox="0 0 1440 60" preserveAspectRatio="none"
        fill="currentColor" aria-hidden="true">
        <path d="M0,30 C220,62 420,2 720,18 C1020,34 1220,60 1440,26 L1440,60 L0,60 Z" />
    </svg>
</section>
