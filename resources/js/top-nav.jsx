import React, { useState } from 'react';
import { createRoot } from 'react-dom/client';

const TABS = [
    { label: 'Beranda', href: '/', match: '/' },
    { label: 'Profil', href: '/profil-desa', match: '/profil-desa' },
    { label: 'Pemerintahan', href: '/pemerintah-desa', match: '/pemerintah-desa' },
    { label: 'Layanan', href: '/layanan-desa', match: '/layanan-desa' },
    { label: 'Transparansi', href: '/transparansi', match: '/transparansi' },
    { label: 'Berita', href: '/berita', match: '/berita' },
    { label: 'Galeri', href: '/galeri-desa', match: '/galeri-desa' },
    { label: 'Kontak', href: '/kontak-operasional', match: '/kontak-operasional' },
];

function isActive(tab, pathname) {
    if (!tab.match) {
        return false;
    }

    if (tab.match === '/') {
        return pathname === '/';
    }

    return pathname === tab.match || pathname.startsWith(`${tab.match}/`);
}

function TabLink({ tab, pathname }) {
    const active = isActive(tab, pathname);

    return (
        <a
            href={tab.href}
            aria-current={active ? 'page' : undefined}
            className={[
                'relative inline-flex h-full shrink-0 items-center border-l border-[#e8eef7] px-4',
                'text-[11px] font-semibold uppercase tracking-[0.12em] whitespace-nowrap transition-colors duration-150',
                active
                    ? 'bg-[#043873] text-white'
                    : 'text-[#4a5d75] hover:bg-[#eaf3fe] hover:text-[#043873]',
            ].join(' ')}
        >
            {tab.label}
            {active ? (
                <span aria-hidden="true" className="absolute inset-x-0 bottom-0 h-0.5 bg-[#4f9cf9]" />
            ) : null}
        </a>
    );
}

function TopNav({ pathname, logoSrc }) {
    const [open, setOpen] = useState(false);

    const closeMenu = () => setOpen(false);
    const loginHref = '/login';

    return (
        <header className="sticky top-0 z-50 w-full border-b border-[#e8eef7] bg-white/95 backdrop-blur">
            <div className="h-0.5 w-full bg-[#4f9cf9]" />

            <div className="flex h-14 w-full items-stretch">
                <a href="/" className="flex shrink-0 items-center gap-3 px-4 text-decoration-none sm:px-5">
                    <img
                        src={logoSrc}
                        alt="Logo Kabupaten Lombok Timur"
                        className="h-8 w-8 rounded-full object-contain sm:h-9 sm:w-9"
                    />
                    <span className="leading-tight">
                        <span className="block text-[12px] font-extrabold tracking-[0.08em] text-[#043873] sm:text-[13px]">
                            DESA KILANG
                        </span>
                        <span className="block text-[9px] font-semibold uppercase tracking-[0.14em] text-[#7c93ad] sm:text-[10px]">
                            Lombok Timur
                        </span>
                    </span>
                </a>

                <nav
                    aria-label="Navigasi utama"
                    className="hidden flex-1 items-stretch justify-end overflow-x-auto lg:flex"
                >
                    {TABS.map((tab) => (
                        <TabLink key={tab.href} tab={tab} pathname={pathname} />
                    ))}

                    <a
                        href={loginHref}
                        className="inline-flex h-full shrink-0 items-center gap-2 border-l border-[#e8eef7] bg-[#4f9cf9] px-5 text-[11px] font-bold uppercase tracking-[0.14em] text-white transition-colors duration-150 hover:bg-[#2f80ed]"
                    >
                        <i className="fas fa-sign-in-alt text-[10px]" aria-hidden="true" />
                        Login
                    </a>
                </nav>

                <button
                    type="button"
                    onClick={() => setOpen((value) => !value)}
                    aria-expanded={open}
                    aria-controls="top-nav-mobile"
                    className="ml-auto inline-flex h-full items-center gap-2 border-l border-[#e8eef7] px-5 text-[11px] font-bold uppercase tracking-[0.14em] text-[#043873] transition-colors hover:bg-[#eaf3fe] lg:hidden"
                >
                    <span>{open ? 'Tutup' : 'Menu'}</span>
                    <svg
                        className="h-4 w-4"
                        viewBox="0 0 20 20"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="1.8"
                        aria-hidden="true"
                    >
                        {open ? (
                            <path strokeLinecap="round" d="M5 5l10 10M15 5L5 15" />
                        ) : (
                            <path strokeLinecap="round" d="M3 6h14M3 10h14M3 14h14" />
                        )}
                    </svg>
                </button>
            </div>

            {open ? (
                <nav
                    id="top-nav-mobile"
                    aria-label="Navigasi mobile"
                    className="w-full border-t border-[#e8eef7] bg-white lg:hidden"
                >
                    {TABS.map((tab) => {
                        const active = isActive(tab, pathname);

                        return (
                            <a
                                key={tab.href}
                                href={tab.href}
                                onClick={closeMenu}
                                aria-current={active ? 'page' : undefined}
                                className={[
                                    'block border-b border-[#eef4fb] px-5 py-3 text-xs font-semibold uppercase tracking-[0.12em] transition-colors',
                                    active
                                        ? 'bg-[#043873] text-white'
                                        : 'text-[#4a5d75] hover:bg-[#eaf3fe] hover:text-[#043873]',
                                ].join(' ')}
                            >
                                {tab.label}
                            </a>
                        );
                    })}

                    <a
                        href={loginHref}
                        onClick={closeMenu}
                        className="block bg-[#4f9cf9] px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-white hover:bg-[#2f80ed]"
                    >
                        Login
                    </a>
                </nav>
            ) : null}
        </header>
    );
}

const rootElement = document.getElementById('top-nav-root');

if (rootElement) {
    createRoot(rootElement).render(
        <TopNav
            pathname={rootElement.dataset.pathname || '/'}
            logoSrc={rootElement.dataset.logo}
        />,
    );
}
