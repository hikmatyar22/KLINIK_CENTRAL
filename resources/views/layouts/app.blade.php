<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'CentralDent') — Central Dental Care</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('logo-central-dental.jpg') }}?v=2">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream font-sans text-ink antialiased selection:bg-[#0E71D4] selection:text-white">
@php
    $role = request()->routeIs('dokter.*') ? 'dokter' : 'admin';
    $user = auth($role)->user() ?? auth()->user();
    $namaUser = $user?->nama_lengkap ?? $user?->username ?? 'Pengguna';
    $inisial = collect(explode(' ', preg_replace('/^drg\.\s*/i', '', $namaUser)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') ?: 'CD';
    $menu = $role === 'admin'
        ? [
            ['Dashboard', route('admin.dashboard'), 'admin.dashboard', 'dashboard'],
            ['Data Pasien', route('admin.pasien.index'), 'admin.pasien.*', 'users'],
            ['Kunjungan', route('admin.kunjungan.index'), 'admin.kunjungan.*', 'clipboard'],
            ['Data Keuangan', route('admin.keuangan.index'), 'admin.keuangan.*', 'wallet'],
            ['Jadwal Kontrol', route('admin.jadwal.index'), 'admin.jadwal.*', 'calendar'],
        ]
        : [
            ['Dashboard', route('dokter.dashboard'), 'dokter.dashboard', 'dashboard'],
            ['Data Pasien', route('dokter.pasien.index'), 'dokter.pasien.*', 'users'],
            ['Kunjungan', route('dokter.kunjungan.index'), 'dokter.kunjungan.*', 'clipboard'],
            ['Penjadwalan', route('dokter.jadwal.index'), 'dokter.jadwal.*', 'calendar'],
        ];
@endphp
<div class="md:flex md:min-h-screen">
    <div class="sticky top-0 z-30 flex items-center justify-between border-b border-white/20 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-4 py-3 text-white shadow-sm sm:px-6 md:hidden">
        <div class="flex items-center gap-2.5">
            <span class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#EFECEB] p-1 shadow-xs ring-2 ring-white/40">
                <img src="{{ asset('logo-central-dental.jpg') }}" alt="Logo Central Dental Care" class="h-full w-full object-contain">
            </span>
            <div>
                <div class="text-sm font-extrabold leading-tight text-white">CentralDent</div>
                <div class="text-[11px] font-semibold text-[#E6F2FC]">Central Dental Care</div>
            </div>
        </div>
        <button type="button" id="menu-toggle" class="inline-flex size-11 cursor-pointer items-center justify-center rounded-xl border border-white/25 bg-white/15 text-white shadow-2xs transition hover:bg-white/25"
                aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu">
            <x-icon name="menu" class="size-5 text-white" />
        </button>
    </div>

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-[#072852]/45 backdrop-blur-[2px] transition-opacity xl:hidden" aria-hidden="true"></div>

    <div class="hidden shrink-0 md:block md:w-[4.25rem] xl:hidden" aria-hidden="true"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-[#0E71D4]/30 bg-gradient-to-b from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] text-white shadow-2xl transition-[transform,width] duration-200 ease-out md:z-40 md:max-w-none md:translate-x-0 md:shadow-md xl:sticky xl:top-0 xl:z-auto xl:h-screen xl:w-64 xl:shrink-0">
        <div class="rail-header flex items-center justify-between border-b border-white/20 px-5 py-4 xl:py-5">
            <div class="flex min-w-0 items-center gap-3.5">
                <div class="flex size-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-[#EFECEB] p-1 shadow-sm ring-2 ring-white/40">
                    <img src="{{ asset('logo-central-dental.jpg') }}" alt="Logo Central Dental Care" class="h-full w-full object-contain">
                </div>
                <div class="rail-hide min-w-0">
                    <div class="truncate text-base font-extrabold leading-tight text-white">CentralDent</div>
                    <div class="truncate text-xs font-bold text-[#E6F2FC]">Central Dental Care</div>
                </div>
            </div>
            <button type="button" id="rail-toggle" class="rail-toggle-btn hidden size-9 shrink-0 cursor-pointer items-center justify-center rounded-xl border border-white/30 bg-white/15 text-white shadow-2xs transition hover:bg-white/25 md:inline-flex xl:hidden"
                    aria-controls="sidebar" aria-expanded="false" aria-label="Perluas sidebar" title="Perluas / Kecilkan Menu">
                <x-icon name="panel-left-open" class="rail-icon-open size-[18px]" />
                <x-icon name="panel-left-close" class="rail-icon-close hidden size-[18px]" />
            </button>
            <button type="button" id="menu-close" class="inline-flex size-9 shrink-0 cursor-pointer items-center justify-center rounded-lg border border-white/25 bg-white/15 text-white transition hover:bg-white/25 md:hidden" aria-label="Tutup menu">
                <x-icon name="x" class="size-4.5 stroke-[2.2]" />
            </button>
        </div>

        <div class="rail-section px-5 pt-4 pb-1.5">
            <div class="flex items-center gap-2.5">
                <span class="rail-hide shrink-0 text-[10.5px] font-bold uppercase tracking-[0.16em] text-[#E6F2FC]/90">
                    Menu {{ $role === 'dokter' ? 'Perawat Gigi' : 'Administrasi' }}
                </span>
                <span class="h-px flex-1 bg-gradient-to-r from-white/40 via-white/20 to-transparent" aria-hidden="true"></span>
            </div>
        </div>

        <nav class="rail-nav flex-1 space-y-2 overflow-y-auto px-3.5 py-2 xl:space-y-1.5" aria-label="Menu utama">
            @foreach ($menu as [$label, $url, $pattern, $icon])
                @php $aktif = request()->routeIs($pattern); @endphp
                <a href="{{ $url }}" title="{{ $label }}" @if ($aktif) aria-current="page" @endif
                   class="rail-link group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition-all duration-150 {{ $aktif ? 'bg-white font-extrabold text-[#0E71D4] shadow-md shadow-[#072852]/20' : 'font-medium text-white/90 hover:bg-white/15 hover:text-white' }}">
                    <span class="rail-icon-wrap flex size-8 shrink-0 items-center justify-center rounded-lg transition-colors {{ $aktif ? 'bg-[#E6F2FC] text-[#1274D8] ring-1 ring-[#9BCBEF]' : 'bg-white/15 text-white group-hover:bg-white/25' }}">
                        <x-icon :name="$icon" class="size-4" />
                    </span>
                    <span class="rail-hide truncate">{{ $label }}</span>
                </a>
            @endforeach
        </nav>

        <div class="rail-footer border-t border-white/20 bg-[#073B75]/35 px-4 py-3.5 backdrop-blur-xs">
            <div class="rail-footer-inner flex items-center justify-between gap-2">
                <div class="flex min-w-0 items-center gap-2.5" title="{{ $namaUser }} ({{ $role === 'dokter' ? 'Perawat Gigi' : 'Admin Klinik' }})">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-white/20 text-xs font-extrabold text-white ring-1 ring-white/35">
                        {{ $inisial }}
                    </div>
                    <div class="rail-hide min-w-0">
                        <div class="truncate text-sm font-bold text-white">{{ $namaUser }}</div>
                        <div class="text-xs font-medium text-[#E6F2FC]">{{ $role === 'dokter' ? 'Perawat Gigi' : 'Admin Klinik' }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rail-logout-btn inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-white/80 bg-white px-2.5 py-1.5 text-xs font-bold text-[#DC2626] shadow-xs transition hover:border-[#DC2626] hover:bg-[#DC2626] hover:text-white" title="Keluar dari Sistem" aria-label="Keluar dari Sistem">
                        <x-icon name="logout" class="size-3.5" />
                        <span class="rail-hide">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <main class="flex min-w-0 flex-1 flex-col">
        <header class="border-b border-line bg-surface px-4 py-3 shadow-2xs md:px-5 lg:px-6 xl:px-8 xl:py-4">
            <div class="flex w-full flex-col gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-3">
                <div class="min-w-0 flex-1">
                    <h1 class="text-lg font-extrabold tracking-tight text-ink sm:text-xl xl:text-2xl">@yield('title')</h1>
                    @hasSection('subtitle')<p class="mt-0.5 text-xs text-muted xl:text-sm">@yield('subtitle')</p>@endif
                </div>
                <div class="flex w-fit shrink-0 items-center gap-2 rounded-xl border border-[#9BCBEF] bg-[#E6F2FC] px-3 py-1.5 text-xs font-bold text-[#0A5AA8] xl:px-3.5 xl:py-2">
                    <x-icon name="calendar" class="size-4 text-[#1274D8]" />
                    <span>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </header>

        <div class="w-full flex-1 px-4 py-4 md:px-5 md:py-5 lg:px-6 xl:px-8 xl:py-5">
            @yield('content')
        </div>
    </main>
</div>

@php
    $initPopup = null;
    $skipErrorPopup = trim($__env->yieldContent('skip_error_popup')) === '1';
    if ($errors->any() && ! $skipErrorPopup) {
        $initPopup = [
            'type' => 'error',
            'badge' => 'Validasi Formulir',
            'title' => 'Mohon Periksa Kembali Isian Anda',
            'message' => 'Terdapat beberapa data yang belum lengkap atau belum sesuai format:',
            'items' => array_values(array_unique($errors->all())),
            'btnText' => 'Mengerti & Perbaiki Data',
            'autohide' => 0,
        ];
    } elseif (session('error')) {
        $initPopup = [
            'type' => 'error',
            'badge' => 'Tindakan Ditolak',
            'title' => 'Tindakan Tidak Dapat Dilakukan',
            'message' => session('error'),
            'items' => [],
            'btnText' => 'Mengerti, Tutup Pesan',
            'autohide' => 0,
        ];
    } elseif (session('success')) {
        $msgSuccess = (string) session('success');
        $initPopup = [
            'type' => 'success',
            'badge' => 'Proses Berhasil',
            'title' => str_starts_with($msgSuccess, 'Selamat datang') ? 'Berhasil Masuk' : 'Data Berhasil Disimpan',
            'message' => $msgSuccess,
            'items' => [],
            'btnText' => '',
            'autohide' => 2200,
        ];
    }
@endphp

<dialog id="popup-modal" class="popup-dialog m-auto w-[calc(100%-1.5rem)] max-w-md overflow-hidden rounded-2xl border border-[#C4DFF5] bg-white p-0 text-[#0A2240] shadow-2xl focus:outline-none backdrop:bg-[#0A2240]/55 backdrop:backdrop-blur-[2px] sm:w-[calc(100%-2.5rem)]">
    <div id="popup-modal-body"></div>
</dialog>

<script>
(() => {
    const btn = document.getElementById('menu-toggle');
    const closeBtn = document.getElementById('menu-close');
    const railToggle = document.getElementById('rail-toggle');
    const nav = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');

    if (nav) {
        const setDrawer = (open) => {
            nav.classList.toggle('-translate-x-full', !open);
            nav.classList.toggle('translate-x-0', open);
            if (backdrop) backdrop.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);
            if (btn) {
                btn.setAttribute('aria-expanded', String(open));
                btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
            }
        };

        const setRailExpanded = (expanded) => {
            nav.classList.toggle('is-rail-expanded', expanded);
            if (backdrop) backdrop.classList.toggle('hidden', !expanded);
            if (railToggle) {
                railToggle.setAttribute('aria-expanded', String(expanded));
                railToggle.setAttribute('aria-label', expanded ? 'Kecilkan sidebar' : 'Perluas sidebar');
            }
        };

        if (btn) {
            btn.addEventListener('click', () => {
                const isOpen = nav.classList.contains('translate-x-0');
                setDrawer(!isOpen);
            });
        }
        if (railToggle) {
            railToggle.addEventListener('click', () => {
                const isExpanded = nav.classList.contains('is-rail-expanded');
                setRailExpanded(!isExpanded);
            });
        }
        if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                if (nav.classList.contains('is-rail-expanded')) setRailExpanded(false);
                if (nav.classList.contains('translate-x-0')) setDrawer(false);
            });
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (nav.classList.contains('is-rail-expanded')) setRailExpanded(false);
                if (nav.classList.contains('translate-x-0')) setDrawer(false);
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768 && nav.classList.contains('translate-x-0')) setDrawer(false);
            if ((window.innerWidth < 768 || window.innerWidth >= 1280) && nav.classList.contains('is-rail-expanded')) setRailExpanded(false);
        });
    }

    const dlg = document.getElementById('popup-modal');
    const bodyEl = document.getElementById('popup-modal-body');
    let hideTimer = null;
    let focusTargetAfterClose = null;

    const closePopup = () => {
        clearTimeout(hideTimer);
        if (dlg && dlg.open) dlg.close();
        if (focusTargetAfterClose) {
            const target = focusTargetAfterClose;
            focusTargetAfterClose = null;
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (typeof target.focus === 'function') target.focus({ preventScroll: true });
        }
    };

    if (dlg) {
        dlg.addEventListener('click', e => {
            if (e.target === dlg || dlg.dataset.type === 'success') closePopup();
        });
    }

    const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    window.showPopup = ({
        type = 'error',
        badge = '',
        title = 'Perhatian',
        message = '',
        items = [],
        btnText = '',
        autohide = 0,
        focusEl = null,
    } = {}) => {
        if (!dlg || !bodyEl) return;
        clearTimeout(hideTimer);
        focusTargetAfterClose = focusEl || null;
        dlg.dataset.type = type;

        const isSuccess = type === 'success';
        const effectiveAutohide = isSuccess && !autohide ? 2200 : autohide;
        const iconWrapCls = isSuccess
            ? 'bg-white/15 text-white ring-1 ring-white/30'
            : 'bg-white text-[#DC2626] shadow-xs ring-2 ring-white/40';
        const badgeLabel = badge || (isSuccess ? 'Proses Berhasil' : (items.length ? 'Validasi Formulir' : 'Perhatian Sistem'));
        const actionLabel = btnText || (items.length ? 'Mengerti & Perbaiki Data' : 'Mengerti, Tutup Pesan');
        const iconPath = isSuccess
            ? 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'
            : 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z';

        let detailHtml = '';
        if (items.length > 0) {
            detailHtml = `
                <div class="px-6 py-5">
                    ${message ? `<p class="mb-3 text-xs leading-relaxed font-medium text-[#4B6884]">${esc(message)}</p>` : ''}
                    <div class="rounded-xl border border-[#C4DFF5] bg-[#F2F8FD] p-3.5 text-left">
                        <div class="mb-2.5 flex items-center justify-between border-b border-[#C4DFF5] pb-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#0A5AA8]">Rincian yang Perlu Diperbaiki</span>
                            <span class="rounded-md border border-[#9BCBEF] bg-[#E6F2FC] px-2 py-0.5 text-[11px] font-extrabold text-[#1274D8]">${items.length} Poin</span>
                        </div>
                        <ul class="max-h-52 space-y-2 overflow-y-auto pr-1">
                            ${items.map((item, idx) => `
                                <li class="flex items-start gap-2.5 text-xs leading-relaxed font-semibold text-[#0D3562]">
                                    <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-[#E6F2FC] text-[11px] font-extrabold text-[#1274D8] ring-1 ring-[#9BCBEF]">${idx + 1}</span>
                                    <span>${esc(item)}</span>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                </div>
            `;
        } else if (message) {
            detailHtml = `
                <div class="px-6 py-5">
                    <div class="rounded-xl border border-[#C4DFF5] bg-[#F2F8FD] px-4 py-3.5 text-center text-sm leading-relaxed font-semibold text-[#0D3562]">
                        ${esc(message)}
                    </div>
                </div>
            `;
        }

        bodyEl.innerHTML = `
            <div class="flex items-center justify-between gap-3 bg-gradient-to-r from-[#0E71D4] via-[#1274D8] to-[#0BA4C5] px-6 py-4 text-white">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-xl ${iconWrapCls}">
                        <svg class="size-6 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="${isSuccess ? '1.9' : '2.2'}" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="${iconPath}"/>
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-white ring-1 ring-white/30">
                            ${esc(badgeLabel)}
                        </span>
                        <h3 class="mt-1 text-base font-extrabold tracking-wide text-white">${esc(title)}</h3>
                    </div>
                </div>
                ${!isSuccess ? `
                    <button type="button" tabindex="-1" data-popup-close class="flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-lg bg-white/15 text-white transition hover:bg-white/25 focus:outline-none" aria-label="Tutup">
                        <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                ` : ''}
            </div>
            ${detailHtml}
            ${!isSuccess ? `
                <div class="border-t border-[#D6E8F8] bg-[#F2F8FD]/70 px-6 py-4">
                    <button type="button" autofocus data-popup-action class="btn btn-primary w-full py-2.5 text-sm font-bold shadow-xs">
                        ${esc(actionLabel)}
                    </button>
                </div>
            ` : ''}
            ${effectiveAutohide > 0 ? `<div class="h-1 w-full bg-[#CEE6F9]"><div class="popup-progress h-full bg-gradient-to-r from-[#0BA4C5] to-[#1274D8]"></div></div>` : ''}
        `;

        bodyEl.querySelectorAll('[data-popup-close], [data-popup-action]').forEach(b => {
            b.addEventListener('click', closePopup);
        });

        if (dlg.open) dlg.close();
        dlg.showModal();

        if (effectiveAutohide > 0) {
            hideTimer = setTimeout(closePopup, effectiveAutohide);
        }
    };

    const initialData = @json($initPopup);
    if (initialData) {
        setTimeout(() => window.showPopup(initialData), 20);
    }

    document.querySelectorAll('form:not([data-inline-errors])').forEach(form => {
        let invalidTimer = null;
        const invalidItems = [];
        let firstInvalidEl = null;

        form.addEventListener('invalid', e => {
            e.preventDefault();
            const el = e.target;
            el.classList.add('input-error');
            if (!firstInvalidEl) firstInvalidEl = el;

            const id = el.id;
            const labelEl = (id && form.querySelector(`label[for="${CSS.escape(id)}"]`)) || el.closest('div')?.querySelector('.label');
            const label = (labelEl?.textContent || el.getAttribute('placeholder') || el.name || 'Kolom ini').replace(/\s+/g, ' ').trim();

            let msg = `Kolom "${label}" wajib diisi.`;
            if (el.validity.typeMismatch || el.validity.badInput) {
                msg = `Format isian pada kolom "${label}" tidak valid.`;
            } else if (el.validity.rangeUnderflow) {
                msg = `Nilai "${label}" tidak boleh kurang dari ${el.min}.`;
            } else if (el.validity.rangeOverflow) {
                msg = `Nilai "${label}" tidak boleh lebih dari ${el.max}.`;
            }

            if (!invalidItems.includes(msg)) invalidItems.push(msg);

            clearTimeout(invalidTimer);
            invalidTimer = setTimeout(() => {
                window.showPopup({
                    type: 'error',
                    badge: 'Isian Belum Lengkap',
                    title: 'Formulir Belum Dapat Disimpan',
                    message: 'Mohon lengkapi atau perbaiki kolom berikut terlebih dahulu:',
                    items: [...invalidItems],
                    btnText: 'Mengerti & Lengkapi Sekarang',
                    focusEl: firstInvalidEl,
                });
                invalidItems.length = 0;
                firstInvalidEl = null;
            }, 40);
        }, true);

        form.addEventListener('input', e => {
            if (e.target?.classList?.contains('input-error') && e.target.checkValidity()) {
                e.target.classList.remove('input-error');
            }
        });
    });

    document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(form => {
        form.addEventListener('submit', e => {
            if (e.defaultPrevented) return;
            if (form.dataset.submitting === '1') {
                e.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
        });
    });

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-submitting="1"]').forEach(form => {
            delete form.dataset.submitting;
        });
    });

    const exportDropdowns = Array.from(document.querySelectorAll('[data-export-dropdown]'));
    const closeAllExportDropdowns = (except = null) => {
        exportDropdowns.forEach(dd => {
            if (dd === except) return;
            const menu = dd.querySelector('[data-export-menu]');
            const toggle = dd.querySelector('[data-export-toggle]');
            const chevron = dd.querySelector('[data-export-chevron]');
            if (menu) menu.classList.add('hidden');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
            if (chevron) chevron.classList.remove('rotate-180');
        });
    };

    exportDropdowns.forEach(dd => {
        const toggle = dd.querySelector('[data-export-toggle]');
        const menu = dd.querySelector('[data-export-menu]');
        const chevron = dd.querySelector('[data-export-chevron]');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', e => {
            e.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            closeAllExportDropdowns(dd);
            menu.classList.toggle('hidden', !isHidden);
            toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', isHidden);
            if (isHidden) {
                menu.classList.remove('left-0', 'right-0');
                const rect = toggle.getBoundingClientRect();
                const menuW = menu.offsetWidth || 240;
                const sidebarEl = document.getElementById('sidebar');
                const sidebarRight = (window.innerWidth >= 768 && sidebarEl) ? sidebarEl.getBoundingClientRect().right : 0;
                const safeLeft = Math.max(12, sidebarRight + 12);
                if (rect.right - menuW < safeLeft && rect.left + menuW <= window.innerWidth - 12) {
                    menu.classList.add('left-0');
                } else {
                    menu.classList.add('right-0');
                }
            }
        });

        menu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => closeAllExportDropdowns());
        });
    });

    if (exportDropdowns.length > 0) {
        document.addEventListener('click', () => closeAllExportDropdowns());
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeAllExportDropdowns();
        });
    }
})();
</script>
</body>
</html>
