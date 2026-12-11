<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal internal Sistem Informasi Persuratan untuk mengelola surat masuk, surat keluar, dan disposisi.">
    <title>SIP — Sistem Informasi Persuratan</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[#FAF9F6] font-sans text-[#1F2922] antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="sip-enter w-full border-b border-[#E8E7E1]">
            <nav class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-5 sm:px-8 lg:px-10" aria-label="Navigasi utama">
                <a class="group flex items-center gap-3" href="{{ route('home') }}" aria-label="SIP — Beranda">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#233D2E] text-sm font-semibold tracking-wide text-[#FAF9F6] shadow-sm transition duration-300 group-hover:-rotate-3 group-hover:scale-105 group-hover:shadow-md">SIP</span>
                    <span class="text-sm font-medium tracking-tight sm:text-base">Sistem Informasi Persuratan</span>
                </a>

                <a
                    class="inline-flex min-h-10 items-center justify-center rounded-lg bg-[#233D2E] px-5 text-sm font-medium text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#1B3024] hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#233D2E] focus-visible:ring-offset-2 focus-visible:ring-offset-[#FAF9F6] active:translate-y-0"
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                >
                    {{ auth()->check() ? 'Dashboard' : 'Masuk' }}
                </a>
            </nav>
        </header>

        <main class="relative isolate flex flex-1 items-center justify-center overflow-hidden px-6 py-16 sm:px-8 sm:py-20">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="sip-drift absolute left-[12%] top-[18%] h-44 w-44 rounded-full bg-[#E7EEE4]/70 blur-3xl sm:h-56 sm:w-56"></div>
                <div class="sip-drift absolute bottom-[12%] right-[12%] h-48 w-48 rounded-full bg-[#F4EDDD]/70 blur-3xl sm:h-64 sm:w-64" style="animation-delay: -5s"></div>
                <div class="sip-float absolute left-[18%] top-[30%] hidden h-10 w-8 rotate-[-12deg] rounded-md border border-[#dfe8dc] bg-white/70 shadow-sm sm:block"></div>
                <div class="sip-float absolute bottom-[25%] right-[19%] hidden h-12 w-9 rotate-[10deg] rounded-md border border-[#e9e3d6] bg-white/70 shadow-sm sm:block" style="animation-delay: -2s"></div>
            </div>

            <section class="relative w-full max-w-3xl text-center">
                <p class="sip-enter sip-enter-delay-1 mb-6 inline-flex items-center gap-2 text-[0.7rem] font-semibold tracking-[0.2em] text-[#526B58] sm:text-xs">
                    <span class="sip-pulse h-1.5 w-1.5 rounded-full bg-[#55765d]" aria-hidden="true"></span>
                    PORTAL PERSURATAN INTERNAL
                </p>

                <h1 class="sip-enter sip-enter-delay-2 font-serif text-4xl leading-[1.12] tracking-[-0.035em] text-[#1F2922] sm:text-6xl sm:leading-[1.08]">
                    Kelola surat masuk, surat keluar, dan disposisi.
                </h1>

                <p class="sip-enter sip-enter-delay-3 mx-auto mt-6 max-w-xl text-base leading-7 text-[#68736B] sm:mt-7 sm:text-lg sm:leading-8">
                    Satu portal internal untuk mencatat surat dan memastikan setiap disposisi ditindaklanjuti.
                </p>

                <a
                    class="sip-enter sip-enter-delay-4 mt-8 inline-flex min-h-12 items-center justify-center gap-3 rounded-lg bg-[#233D2E] px-7 text-sm font-medium text-white shadow-sm transition duration-300 hover:-translate-y-0.5 hover:bg-[#1B3024] hover:shadow-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#233D2E] focus-visible:ring-offset-2 focus-visible:ring-offset-[#FAF9F6] active:translate-y-0"
                    href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                >
                    Masuk ke Sistem
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>

                <div class="sip-enter sip-enter-delay-4 mx-auto mt-10 grid max-w-2xl grid-cols-1 gap-3 text-left sm:grid-cols-3">
                    <div class="rounded-xl border border-[#e6e5d9] bg-white/75 p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#bdcdbb] hover:shadow-md">
                        <span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-[#e7eee4] text-[#426a4b]" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h8M8 17h5"/></svg>
                        </span>
                        <p class="text-sm font-semibold text-[#294a36]">Surat masuk</p>
                        <p class="mt-1 text-xs text-[#718074]">Tercatat rapi dan mudah dicari.</p>
                    </div>
                    <div class="rounded-xl border border-[#e6e5d9] bg-white/75 p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#bdcdbb] hover:shadow-md">
                        <span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-[#f4eddd] text-[#8a6c38]" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                        </span>
                        <p class="text-sm font-semibold text-[#294a36]">Surat keluar</p>
                        <p class="mt-1 text-xs text-[#718074]">Nomor dan tujuan tersimpan.</p>
                    </div>
                    <div class="rounded-xl border border-[#e6e5d9] bg-white/75 p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#bdcdbb] hover:shadow-md">
                        <span class="mb-3 flex h-9 w-9 items-center justify-center rounded-lg bg-[#e7eee4] text-[#426a4b]" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h13"/><path d="m12 6 6 6-6 6"/><path d="M20 5v14"/></svg>
                        </span>
                        <p class="text-sm font-semibold text-[#294a36]">Disposisi</p>
                        <p class="mt-1 text-xs text-[#718074]">Tindak lanjut terpantau.</p>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-[#E8E7E1] px-6 py-5 text-center text-xs text-[#7A837C] sm:px-8">
            &copy; {{ date('Y') }} Sistem Informasi Persuratan
        </footer>
    </div>
</body>
</html>
