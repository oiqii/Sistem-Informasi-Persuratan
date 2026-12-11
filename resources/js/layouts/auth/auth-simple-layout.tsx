import { ArrowLeft, Check, FileText, Inbox, Leaf, Send } from 'lucide-react';

interface AuthLayoutProps {
    children: React.ReactNode;
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    return (
        <div className="sip-auth-shell relative min-h-svh overflow-hidden bg-[#f6f2e8] text-[#18382b]">
            <div
                aria-hidden="true"
                className="sip-drift pointer-events-none absolute -top-48 -left-48 size-[34rem] rounded-full bg-[#dce7d7]/70 blur-3xl"
            />
            <div
                aria-hidden="true"
                className="sip-drift pointer-events-none absolute -right-48 -bottom-48 size-[32rem] rounded-full bg-[#f4eddd]/65 blur-3xl"
                style={{ animationDelay: '-6s' }}
            />
            <header className="sip-enter sip-enter-delay-1 relative z-10 mx-auto flex w-full max-w-7xl items-center justify-between px-5 py-5 sm:px-8 lg:px-10">
                <a href={route('home')} className="group flex items-center gap-3 no-underline">
                    <span className="flex size-11 items-center justify-center rounded-2xl bg-[#214a37] text-[#f6f2e8] shadow-lg shadow-[#214a37]/15 transition duration-300 group-hover:scale-105 group-hover:-rotate-3">
                        <Leaf size={21} strokeWidth={1.8} />
                    </span>
                    <span>
                        <span className="block text-sm font-bold tracking-wide text-[#18382b]">SIP</span>
                        <span className="block text-xs text-[#647467]">Sistem Informasi Persuratan</span>
                    </span>
                </a>
                <a
                    href={route('home')}
                    className="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-medium text-[#55705c] transition duration-200 hover:-translate-y-0.5 hover:bg-[#e9e5d9] hover:text-[#18382b] sm:px-4"
                >
                    <ArrowLeft size={16} />
                    <span className="hidden sm:inline">Kembali ke beranda</span>
                    <span className="sm:hidden">Beranda</span>
                </a>
            </header>

            <main className="relative z-10 mx-auto grid w-full max-w-7xl items-center gap-8 px-5 pt-4 pb-10 sm:px-8 sm:pb-14 lg:min-h-[calc(100svh-5rem)] lg:grid-cols-[1.05fr_0.95fr] lg:gap-14 lg:px-10 lg:py-10">
                <section className="sip-enter sip-enter-delay-1 relative hidden min-h-[590px] flex-col justify-between overflow-hidden rounded-[2rem] bg-[#214a37] p-10 text-[#fffdf7] shadow-[0_28px_80px_-35px_rgba(24,56,43,0.42)] lg:flex xl:p-12">
                    <div aria-hidden="true" className="sip-float absolute -top-24 -right-24 size-80 rounded-full border border-white/10" />
                    <div aria-hidden="true" className="sip-drift absolute -bottom-36 -left-24 size-96 rounded-full bg-[#9eae83]/15" />
                    <div className="relative">
                        <div className="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-2 text-xs font-medium tracking-wide text-[#e4eadc]">
                            <span className="size-2 rounded-full bg-[#c4d2a9]" />
                            ADMINISTRASI SURAT TERPADU
                        </div>
                        <h2 className="mt-8 max-w-lg text-4xl leading-tight font-semibold tracking-[-0.035em] xl:text-5xl">
                            Urusan surat, kini lebih tertata.
                        </h2>
                        <p className="mt-5 max-w-md text-base leading-7 text-[#d0ddcf]">
                            Satu tempat untuk mencatat surat, meneruskan disposisi, dan memantau tindak lanjut.
                        </p>
                    </div>

                    <div className="relative rounded-3xl border border-white/15 bg-[#fffdf7] p-5 text-[#18382b] shadow-2xl shadow-black/10 transition duration-300 hover:-translate-y-1">
                        <div className="flex items-center justify-between border-b border-[#e9e8dd] pb-4">
                            <div className="flex items-center gap-3">
                                <span className="flex size-10 items-center justify-center rounded-xl bg-[#e7eee4] text-[#315940]">
                                    <FileText size={19} />
                                </span>
                                <div>
                                    <p className="text-sm font-semibold">Alur persuratan</p>
                                    <p className="text-xs text-[#829083]">Ringkas dan mudah ditelusuri</p>
                                </div>
                            </div>
                            <span className="rounded-full bg-[#edf2e8] px-3 py-1 text-[11px] font-medium text-[#55765d]">Terpantau</span>
                        </div>
                        <div className="grid grid-cols-2 gap-3 py-4">
                            <div className="rounded-2xl bg-[#f2f4ec] p-4 transition duration-300 hover:-translate-y-1">
                                <Inbox size={18} className="text-[#53785a]" />
                                <p className="mt-3 text-xs text-[#758174]">Surat masuk</p>
                                <p className="mt-1 text-sm font-semibold">Tercatat rapi</p>
                            </div>
                            <div className="rounded-2xl bg-[#f5f0e4] p-4 transition duration-300 hover:-translate-y-1">
                                <Send size={18} className="text-[#9a7541]" />
                                <p className="mt-3 text-xs text-[#887d68]">Tindak lanjut</p>
                                <p className="mt-1 text-sm font-semibold">Status terpantau</p>
                            </div>
                        </div>
                        <div className="flex items-center gap-3 rounded-xl bg-[#f7f6ef] p-3">
                            <span className="flex size-8 items-center justify-center rounded-full bg-[#e1ebdd] text-[#426a4b]">
                                <Check size={15} />
                            </span>
                            <p className="text-xs font-medium text-[#42624d]">Agenda dan dokumen tersimpan dalam satu sistem.</p>
                        </div>
                    </div>
                </section>

                <section className="sip-enter sip-enter-delay-2 mx-auto w-full max-w-[28rem] rounded-[1.75rem] border border-[#e3e3d8] bg-[#fffdf7]/95 p-6 shadow-[0_24px_70px_-38px_rgba(24,56,43,0.32)] backdrop-blur transition duration-300 hover:shadow-[0_28px_76px_-38px_rgba(24,56,43,0.38)] sm:p-9">
                    <div className="mb-8 flex flex-col items-center gap-4 text-center">
                        <span className="flex size-12 items-center justify-center rounded-2xl bg-[#e7eee4] text-[#315940]">
                            <Leaf size={23} strokeWidth={1.8} />
                        </span>
                        <div className="space-y-2">
                            <h1 className="text-2xl font-semibold tracking-tight text-[#18382b]">{title}</h1>
                            <p className="text-sm leading-6 text-[#718074]">{description}</p>
                        </div>
                    </div>
                    {children}
                </section>
            </main>
        </div>
    );
}
