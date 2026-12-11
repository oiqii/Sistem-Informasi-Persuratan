import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';

type Summary = {
    surat_masuk: {
        total: number;
        belum_didisposisi: number;
        sudah_didisposisi: number;
    };
    surat_keluar: {
        total: number;
    };
    disposisi: {
        total: number;
        pending: number;
        proses: number;
        selesai: number;
    };
};

type Props = {
    filters: {
        tanggal_awal: string;
        tanggal_akhir: string;
    };
    summary: Summary;
};

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Laporan', href: '/laporan' }];

export default function LaporanIndex({ filters, summary }: Props) {
    const printQuery = new URLSearchParams(filters).toString();

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Laporan Persuratan" />
            <main className="space-y-6 p-4">
                <div>
                    <h1 className="text-2xl font-semibold">Laporan Persuratan</h1>
                    <p className="text-sm text-muted-foreground">
                        Rekap dihitung berdasarkan tanggal diterima untuk surat masuk, tanggal surat untuk surat keluar,
                        dan tanggal dibuat untuk disposisi.
                    </p>
                </div>

                <form action="/laporan" method="get" className="flex flex-wrap items-end gap-3">
                    <label className="grid gap-1 text-sm">
                        Tanggal awal
                        <input
                            className="rounded-md border px-3 py-2"
                            type="date"
                            name="tanggal_awal"
                            defaultValue={filters.tanggal_awal}
                            required
                        />
                    </label>
                    <label className="grid gap-1 text-sm">
                        Tanggal akhir
                        <input
                            className="rounded-md border px-3 py-2"
                            type="date"
                            name="tanggal_akhir"
                            defaultValue={filters.tanggal_akhir}
                            required
                        />
                    </label>
                    <button className="rounded-md bg-primary px-4 py-2 text-primary-foreground" type="submit">
                        Tampilkan
                    </button>
                    <a
                        className="rounded-md border px-4 py-2"
                        href={`/laporan/cetak?${printQuery}`}
                        target="_blank"
                        rel="noreferrer"
                    >
                        Siap cetak
                    </a>
                </form>

                <section className="grid gap-4 md:grid-cols-3">
                    <article className="rounded-lg border p-5">
                        <h2 className="font-semibold">Surat masuk</h2>
                        <p className="mt-3 text-3xl font-bold">{summary.surat_masuk.total}</p>
                        <p className="mt-2 text-sm">Belum didisposisi: {summary.surat_masuk.belum_didisposisi}</p>
                        <p className="text-sm">Sudah didisposisi: {summary.surat_masuk.sudah_didisposisi}</p>
                    </article>
                    <article className="rounded-lg border p-5">
                        <h2 className="font-semibold">Surat keluar</h2>
                        <p className="mt-3 text-3xl font-bold">{summary.surat_keluar.total}</p>
                    </article>
                    <article className="rounded-lg border p-5">
                        <h2 className="font-semibold">Disposisi</h2>
                        <p className="mt-3 text-3xl font-bold">{summary.disposisi.total}</p>
                        <p className="mt-2 text-sm">Pending: {summary.disposisi.pending}</p>
                        <p className="text-sm">Proses: {summary.disposisi.proses}</p>
                        <p className="text-sm">Selesai: {summary.disposisi.selesai}</p>
                    </article>
                </section>
            </main>
        </AppLayout>
    );
}