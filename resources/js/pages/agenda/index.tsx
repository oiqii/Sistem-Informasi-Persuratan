import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/react';

type AgendaEntry = {
    id: number;
    jenis: 'surat_masuk' | 'surat_keluar';
    nomor_agenda: string;
    nomor_surat: string;
    tanggal_agenda: string;
    pihak: string;
    perihal: string;
};

type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

type AgendaPage = {
    data: AgendaEntry[];
    links: PaginationLink[];
};

type Props = {
    agenda: AgendaPage;
    filters: {
        q: string;
        tahun: string | number;
        bulan: string | number;
    };
};

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Agenda', href: '/agenda' }];

function formatDate(value: string) {
    const [year, month, day] = value.slice(0, 10).split('-');

    return `${day}-${month}-${year}`;
}

export default function AgendaIndex({ agenda, filters }: Props) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Buku Agenda Surat" />
            <main className="space-y-6 p-4">
                <h1 className="text-2xl font-semibold">Buku Agenda Surat</h1>

                <form action="/agenda" method="get" className="flex flex-wrap items-end gap-3">
                    <label className="grid gap-1 text-sm">
                        Kata kunci
                        <input
                            className="rounded-md border px-3 py-2"
                            type="search"
                            name="q"
                            defaultValue={filters.q}
                            placeholder="Nomor, pengirim, tujuan, atau perihal"
                        />
                    </label>
                    <label className="grid gap-1 text-sm">
                        Tahun
                        <input
                            className="w-28 rounded-md border px-3 py-2"
                            type="number"
                            name="tahun"
                            min="1900"
                            max="2100"
                            defaultValue={filters.tahun}
                        />
                    </label>
                    <label className="grid gap-1 text-sm">
                        Bulan
                        <select
                            className="rounded-md border px-3 py-2"
                            name="bulan"
                            defaultValue={filters.bulan}
                        >
                            <option value="">Semua bulan</option>
                            {Array.from({ length: 12 }, (_, index) => (
                                <option key={index + 1} value={index + 1}>
                                    {new Intl.DateTimeFormat('id-ID', { month: 'long' }).format(
                                        new Date(2020, index, 1),
                                    )}
                                </option>
                            ))}
                        </select>
                    </label>
                    <button className="rounded-md bg-primary px-4 py-2 text-primary-foreground" type="submit">
                        Cari
                    </button>
                    <a className="rounded-md border px-4 py-2" href="/agenda">
                        Reset
                    </a>
                </form>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-left text-sm">
                        <thead className="bg-muted">
                            <tr>
                                <th className="px-4 py-3">Jenis</th>
                                <th className="px-4 py-3">Nomor agenda</th>
                                <th className="px-4 py-3">Nomor surat</th>
                                <th className="px-4 py-3">Tanggal agenda</th>
                                <th className="px-4 py-3">Pengirim / tujuan</th>
                                <th className="px-4 py-3">Perihal</th>
                            </tr>
                        </thead>
                        <tbody>
                            {agenda.data.length === 0 ? (
                                <tr>
                                    <td className="px-4 py-6 text-center text-muted-foreground" colSpan={6}>
                                        Tidak ada surat untuk filter tersebut.
                                    </td>
                                </tr>
                            ) : (
                                agenda.data.map((entry) => (
                                    <tr className="border-t" key={`${entry.jenis}-${entry.id}`}>
                                        <td className="px-4 py-3">
                                            {entry.jenis === 'surat_masuk' ? 'Surat masuk' : 'Surat keluar'}
                                        </td>
                                        <td className="px-4 py-3">{entry.nomor_agenda}</td>
                                        <td className="px-4 py-3">{entry.nomor_surat}</td>
                                        <td className="px-4 py-3">{formatDate(entry.tanggal_agenda)}</td>
                                        <td className="px-4 py-3">{entry.pihak}</td>
                                        <td className="px-4 py-3">{entry.perihal}</td>
                                    </tr>
                                ))
                            )}
                        </tbody>
                    </table>
                </div>

                <nav aria-label="Pagination" className="flex flex-wrap gap-2">
                    {agenda.links.map((link, index) =>
                        link.url ? (
                            <Link
                                key={index}
                                href={link.url}
                                className={`rounded border px-3 py-1 text-sm ${link.active ? 'bg-primary text-primary-foreground' : ''}`}
                            >
                                {link.label}
                            </Link>
                        ) : (
                            <span key={index} className="rounded border px-3 py-1 text-sm opacity-50">
                                {link.label}
                            </span>
                        ),
                    )}
                </nav>
            </main>
        </AppLayout>
    );
}